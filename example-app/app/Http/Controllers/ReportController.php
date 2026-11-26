<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Service;
use App\Models\SmsLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        $todayStr = $today->toDateString();

        // 1 single aggregated query for Order stats
        $metrics = Order::selectRaw("
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as orders_today_count,
            COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress_count,
            COUNT(CASE WHEN status = 'ready' THEN 1 END) as ready_count,
            COUNT(CASE WHEN status = 'claimed' AND DATE(updated_at) = ? THEN 1 END) as claimed_today_count,
            COALESCE(SUM(CASE WHEN DATE(created_at) = ? AND status != 'cancelled' THEN total ELSE 0 END), 0) as sales_today,
            COALESCE(SUM(CASE WHEN status != 'cancelled' THEN (total - amount_paid) ELSE 0 END), 0) as unpaid_balance
        ", [$todayStr, $todayStr, $todayStr])->first();

        $ordersTodayCount = (int)($metrics->orders_today_count ?? 0);
        $inProgressCount = (int)($metrics->in_progress_count ?? 0);
        $readyCount = (int)($metrics->ready_count ?? 0);
        $claimedTodayCount = (int)($metrics->claimed_today_count ?? 0);
        $salesToday = (float)($metrics->sales_today ?? 0);
        $totalUnpaidBalance = max(0, (float)($metrics->unpaid_balance ?? 0));

        $paymentsToday = (float) Payment::whereDate('paid_at', $today)->sum('amount');
        $smsFailuresCount = (int) SmsLog::where('status', 'failed')->count();

        // Priority queue: ready for pickup
        $readyOrders = Order::with('customer')
            ->where('status', 'ready')
            ->orderBy('due_at')
            ->limit(5)
            ->get();

        // Recent orders
        $recentOrders = Order::with(['customer', 'creator'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'ordersTodayCount',
            'inProgressCount',
            'readyCount',
            'claimedTodayCount',
            'salesToday',
            'paymentsToday',
            'totalUnpaidBalance',
            'smsFailuresCount',
            'readyOrders',
            'recentOrders'
        ));
    }

    public function dailySales(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $selectedDate = Carbon::parse($date);

        $orders = Order::with(['customer', 'payments'])
            ->whereDate('created_at', $selectedDate)
            ->latest()
            ->get();

        $grossSales = $orders->where('status', '!=', 'cancelled')->sum('total');
        $paymentsCollected = Payment::whereDate('paid_at', $selectedDate)->sum('amount');
        $unpaidBalance = $orders->where('status', '!=', 'cancelled')->sum(fn($o) => $o->balance);
        $cancelledCount = $orders->where('status', 'cancelled')->count();

        if ($request->boolean('export_csv')) {
            return $this->exportDailySalesCsv($orders, $selectedDate);
        }

        return view('reports.daily', compact('orders', 'date', 'grossSales', 'paymentsCollected', 'unpaidBalance', 'cancelledCount'));
    }

    public function monthlySales(Request $request)
    {
        $year = (int)$request->input('year', date('Y'));
        $month = (int)$request->input('month', date('n'));
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->get();

        $payments = Payment::whereBetween('paid_at', [$startDate, $endDate])->get();

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $avgOrderValue = $totalOrders > 0 ? round($totalSales / $totalOrders, 2) : 0;
        $totalPayments = $payments->sum('amount');

        // Daily breakdown
        $daysInMonth = $startDate->daysInMonth;
        $dailyData = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $currentDay = Carbon::create($year, $month, $d)->toDateString();
            $dayOrders = $orders->filter(fn($o) => $o->created_at->toDateString() === $currentDay);
            $dayPayments = $payments->filter(fn($p) => $p->paid_at->toDateString() === $currentDay);

            $dailyData[] = [
                'day' => $d,
                'date' => $currentDay,
                'orders_count' => $dayOrders->count(),
                'sales' => $dayOrders->sum('total'),
                'payments' => $dayPayments->sum('amount'),
            ];
        }

        if ($request->boolean('export_csv')) {
            return $this->exportMonthlySalesCsv($dailyData, $year, $month);
        }

        return view('reports.monthly', compact('dailyData', 'year', 'month', 'totalSales', 'totalOrders', 'avgOrderValue', 'totalPayments'));
    }

    public function serviceMix(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $items = OrderItem::whereHas('order', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])
              ->where('status', '!=', 'cancelled');
        })->get();

        $grouped = $items->groupBy('description')->map(function ($group, $name) {
            return [
                'service' => $name,
                'count' => $group->count(),
                'total_qty' => $group->sum('qty'),
                'total_revenue' => $group->sum('amount'),
            ];
        })->sortByDesc('total_revenue');

        $totalRevenue = $grouped->sum('total_revenue');

        return view('reports.service-mix', compact('grouped', 'startDate', 'endDate', 'totalRevenue'));
    }

    public function unpaidOrders()
    {
        $orders = Order::with(['customer', 'payments'])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->filter(fn($o) => $o->balance > 0)
            ->sortByDesc('created_at');

        $totalUnpaid = $orders->sum(fn($o) => $o->balance);

        return view('reports.unpaid', compact('orders', 'totalUnpaid'));
    }

    public function smsUsage(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $logs = SmsLog::whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])->get();

        $sentCount = $logs->where('status', 'sent')->count();
        $failedCount = $logs->where('status', 'failed')->count();
        $pendingCount = $logs->where('status', 'pending')->count();
        $estimatedCost = round($sentCount * 0.60, 2); // ₱0.60 standard rate per SMS

        return view('reports.sms-usage', compact('logs', 'startDate', 'endDate', 'sentCount', 'failedCount', 'pendingCount', 'estimatedCost'));
    }

    protected function exportDailySalesCsv($orders, Carbon $date): StreamedResponse
    {
        $fileName = "daily-sales-{$date->toDateString()}.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        return response()->stream(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order No', 'Customer', 'Phone', 'Status', 'Weight (kg)', 'Total (PHP)', 'Paid (PHP)', 'Balance (PHP)', 'Created At']);
            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->order_no,
                    $o->customer->name ?? 'N/A',
                    $o->customer->phone ?? 'N/A',
                    $o->status_label,
                    $o->total_weight,
                    $o->total,
                    $o->amount_paid,
                    $o->balance,
                    $o->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    protected function exportMonthlySalesCsv(array $dailyData, int $year, int $month): StreamedResponse
    {
        $fileName = "monthly-sales-{$year}-{$month}.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        return response()->stream(function () use ($dailyData) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Day', 'Orders Count', 'Sales (PHP)', 'Payments Collected (PHP)']);
            foreach ($dailyData as $row) {
                fputcsv($handle, [
                    $row['date'],
                    $row['day'],
                    $row['orders_count'],
                    $row['sales'],
                    $row['payments'],
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}

