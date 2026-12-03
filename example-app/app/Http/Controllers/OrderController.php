<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use App\Services\PricingEngine;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $search = $request->input('search');
        $period = $request->input('period', 'all');

        $query = Order::with('customer')
            ->latest();

        if ($status !== 'all' && in_array($status, ['received', 'in_progress', 'ready', 'claimed', 'cancelled'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $lower = mb_strtolower(trim($search));
            $digits = preg_replace('/[^0-9]/', '', $search);
            $query->where(function ($q) use ($lower, $digits) {
                $q->whereRaw('LOWER(order_no) LIKE ?', ["%{$lower}%"])
                  ->orWhereHas('customer', function ($cq) use ($lower, $digits) {
                      $cq->whereRaw('LOWER(name) LIKE ?', ["%{$lower}%"]);
                      if (!empty($digits)) {
                          $phoneSearch = str_starts_with($digits, '09') ? substr($digits, 1) : $digits;
                          $cq->orWhere('phone', 'like', "%{$phoneSearch}%");
                      }
                  });
            });
        }

        if ($period === 'daily') {
            $query->whereDate('created_at', today());
        } elseif ($period === 'weekly') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'monthly') {
            $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
        }

        $orders = $query->paginate(10)->withQueryString();

        $rawCounts = Order::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status')->toArray();
        $statusCounts = [
            'all' => array_sum($rawCounts),
            'received' => (int)($rawCounts['received'] ?? 0),
            'in_progress' => (int)($rawCounts['in_progress'] ?? 0),
            'ready' => (int)($rawCounts['ready'] ?? 0),
            'claimed' => (int)($rawCounts['claimed'] ?? 0),
            'cancelled' => (int)($rawCounts['cancelled'] ?? 0),
        ];

        return view('orders.index', compact('orders', 'status', 'search', 'period', 'statusCounts'));
    }

    public function create(Request $request)
    {
        $customerId = $request->input('customer_id');
        $selectedCustomer = $customerId ? Customer::find($customerId) : null;
        $servicesData = \Illuminate\Support\Facades\Cache::remember('active_services_catalog_v2', 3600, fn() => Service::active()->get()->toArray());
        $services = Service::hydrate($servicesData);

        return view('orders.create', compact('services', 'selectedCustomer'));
    }

    public function store(Request $request, PricingEngine $pricingEngine, SmsService $smsService)
    {
        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', 'exists:services,id'],
            'items.*.qty' => ['nullable', 'numeric', 'min:0'],
            'express_type' => ['nullable', Rule::in(['none', 'percent', 'fixed'])],
            'express_value' => ['nullable', 'numeric', 'min:0'],
            'discount_type' => ['nullable', Rule::in(['none', 'percent', 'fixed'])],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'discount_reason' => ['nullable', 'string', 'max:255'],
            'initial_payment' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', Rule::in(['cash', 'gcash', 'maya', 'bank_transfer', 'other'])],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'fulfillment_type' => ['nullable', Rule::in(['pickup', 'delivery'])],
            'delivery_address' => ['nullable', 'string', 'max:500'],
            'due_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $expressType = $request->input('express_type', 'none');
        $expressValue = ($expressType !== 'none' && $expressType !== null) ? (float)$request->input('express_value', 0) : 0;
        $discountType = $request->input('discount_type', 'none');
        $discountValue = ($discountType !== 'none' && $discountType !== null) ? (float)$request->input('discount_value', 0) : 0;

        if ($discountType !== 'none' && $discountValue > 0 && !$request->filled('discount_reason')) {
            return back()->withInput()->withErrors(['discount_reason' => 'A discount reason is required whenever a discount is applied.']);
        }

        // Fetch services for computation
        $rawItems = [];
        foreach ($request->input('items', []) as $raw) {
            $service = Service::find($raw['service_id'] ?? null);
            $qty = isset($raw['qty']) && $raw['qty'] !== null && $raw['qty'] !== '' ? (float)$raw['qty'] : 0;
            if ($service && $qty > 0) {
                $rawItems[] = [
                    'service' => $service,
                    'qty' => $qty,
                ];
            }
        }

        if (empty($rawItems)) {
            return back()->withInput()->withErrors(['items' => 'Please add at least one service with a quantity greater than 0.']);
        }

        $calculation = $pricingEngine->computeOrder(
            rawItems: $rawItems,
            expressFee: $expressValue,
            expressType: $expressType === 'none' ? 'fixed' : $expressType,
            discount: $discountValue,
            discountType: $discountType === 'none' ? 'fixed' : $discountType
        );

        $initialPayment = min((float)$calculation['total'], max(0, (float)$request->input('initial_payment', 0)));

        $order = DB::transaction(function () use ($request, $calculation, $initialPayment, $discountType) {
            $dueAt = $request->input('due_at') ? \Carbon\Carbon::parse($request->input('due_at')) : now();
            $fulfillmentType = $request->input('fulfillment_type', 'pickup');

            $order = Order::create([
                'order_no' => Order::generateOrderNo(),
                'customer_id' => $request->input('customer_id'),
                'created_by' => auth()->id(),
                'status' => 'received',
                'fulfillment_type' => $fulfillmentType,
                'delivery_address' => $fulfillmentType === 'delivery' ? $request->input('delivery_address') : null,
                'total_weight' => $calculation['total_weight'],
                'subtotal' => $calculation['subtotal'],
                'express_fee' => $calculation['express_fee'],
                'discount' => $calculation['discount'],
                'discount_reason' => ($discountType !== 'none' && $calculation['discount'] > 0) ? $request->input('discount_reason') : null,
                'total' => $calculation['total'],
                'amount_paid' => $initialPayment,
                'due_at' => $dueAt,
                'notes' => $request->input('notes'),
                'tracking_token' => Str::random(32),
            ]);

            // Save line items with price snapshot
            foreach ($calculation['items'] as $item) {
                $order->items()->create([
                    'service_id' => $item['service_id'],
                    'description' => $item['description'],
                    'pricing_type' => $item['pricing_type'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'excess_qty' => $item['excess_qty'],
                    'excess_rate' => $item['excess_rate'],
                    'amount' => $item['amount'],
                ]);
            }

            // Log status history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'received',
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'note' => 'Order intake completed.',
            ]);

            // If initial downpayment was made, record payment
            if ($initialPayment > 0) {
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $initialPayment,
                    'method' => $request->input('payment_method', 'cash'),
                    'reference_no' => $request->input('payment_reference'),
                    'received_by' => auth()->id(),
                    'paid_at' => now(),
                    'notes' => 'Initial payment at order intake.',
                ]);
            }

            return $order;
        });

        ActivityLog::log('Created order', 'orders', $order->id, ['order_no' => $order->order_no, 'total' => $order->total]);

        // Send 'received' SMS
        $smsService->sendForOrder($order, 'received');

        return redirect()->route('orders.receipt', $order)
            ->with('success', "Order #{$order->order_no} created successfully.");
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'creator', 'items.service', 'payments.receiver', 'statusHistory.changer', 'smsLogs']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, SmsService $smsService)
    {
        $request->validate([
            'status' => ['required', Rule::in(['received', 'in_progress', 'ready', 'claimed', 'cancelled'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $newStatus = $request->input('status');
        $oldStatus = $order->status;

        if ($oldStatus === $newStatus) {
            return back()->with('info', "Order is already in '{$order->status_label}' status.");
        }

        // Terminal states check
        if (in_array($oldStatus, ['claimed', 'cancelled']) && !auth()->user()->isOwner()) {
            return back()->with('error', "Only the shop owner can modify orders in '{$oldStatus}' status.");
        }

        // Valid transitions check
        $validTransitions = [
            'received' => ['in_progress', 'ready', 'cancelled'],
            'in_progress' => ['ready', 'cancelled'],
            'ready' => ['claimed', 'cancelled'],
            'claimed' => ['ready'], // only owner re-opening
            'cancelled' => ['received'], // only owner re-opening
        ];

        if (!auth()->user()->isOwner() && isset($validTransitions[$oldStatus]) && !in_array($newStatus, $validTransitions[$oldStatus])) {
            return back()->with('error', "Invalid status transition from '{$oldStatus}' to '{$newStatus}'.");
        }

        if ($newStatus === 'cancelled' && empty($request->input('note'))) {
            return back()->withErrors(['note' => 'A reason/note is required when cancelling an order.']);
        }

        DB::transaction(function () use ($order, $newStatus, $request) {
            $order->status = $newStatus;
            $order->save();

            $note = $request->input('note') ?? "Status updated to " . ucfirst(str_replace('_', ' ', $newStatus));
            if ($newStatus === 'cancelled' && $order->amount_paid > 0) {
                $note .= " [WARNING: Order had P" . number_format($order->amount_paid, 2) . " payment recorded.]";
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'note' => $note,
            ]);
        });

        ActivityLog::log("Updated order status to {$newStatus}", 'orders', $order->id, ['from' => $oldStatus, 'to' => $newStatus]);

        // Send SMS for configured transitions
        $smsService->sendForOrder($order, $newStatus);

        return back()->with('success', "Order status successfully updated to '{$order->status_label}'.");
    }

    public function cancel(Request $request, Order $order, SmsService $smsService)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if (in_array($order->status, ['claimed', 'cancelled']) && !auth()->user()->isOwner()) {
            return back()->with('error', 'Cannot cancel an order that is already claimed or cancelled.');
        }

        DB::transaction(function () use ($order, $request) {
            $order->status = 'cancelled';
            $order->save();

            $note = "Cancellation reason: " . $request->input('reason');
            if ($order->amount_paid > 0) {
                $note .= " (Order has recorded payment of P" . number_format($order->amount_paid, 2) . ")";
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'cancelled',
                'changed_by' => auth()->id(),
                'changed_at' => now(),
                'note' => $note,
            ]);
        });

        ActivityLog::log('Cancelled order', 'orders', $order->id, ['reason' => $request->input('reason')]);

        $smsService->sendForOrder($order, 'cancelled');

        return back()->with('success', "Order #{$order->order_no} has been cancelled.");
    }

    public function destroy(Order $order)
    {
        $orderNo = $order->order_no;

        DB::transaction(function () use ($order) {
            $order->delete();
        });

        ActivityLog::log("Deleted order #{$orderNo}", 'orders', null, ['order_no' => $orderNo]);

        if (request()->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => "Order #{$orderNo} deleted."]);
        }

        return redirect()->route('orders.index')->with('success', "Order #{$orderNo} and all associated records have been permanently deleted.");
    }

    public function sendSms(Order $order, SmsService $smsService)
    {
        $customer = $order->customer;
        if (!$customer) {
            return back()->with('error', 'No customer attached to this order.');
        }

        if (!$customer->sms_consent) {
            return back()->with('error', "Customer '{$customer->name}' has opted out of SMS notifications.");
        }

        $message = $smsService->renderMessage($order, $order->status);
        $log = $smsService->dispatch($order->id, $customer->id, $customer->phone, $order->status, $message);

        if ($log->status === 'sent') {
            return back()->with('success', "SMS notification sent to {$customer->phone}! (Provider: {$log->provider}, Ref: {$log->provider_ref})");
        } else {
            return back()->with('error', "SMS dispatch failed: " . ($log->error ?? 'Unknown gateway error'));
        }
    }
}

