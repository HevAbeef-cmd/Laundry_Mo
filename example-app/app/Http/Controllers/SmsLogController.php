<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SmsLog;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SmsLogController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $search = $request->input('search');

        $query = SmsLog::with(['order', 'customer'])->latest();

        if ($status !== 'all' && in_array($status, ['pending', 'sent', 'failed'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $lower = mb_strtolower(trim($search));
            $digits = preg_replace('/[^0-9]/', '', $search);
            $query->where(function ($q) use ($lower, $digits) {
                $q->whereRaw('LOWER(message) LIKE ?', ["%{$lower}%"])
                  ->orWhereHas('order', function ($oq) use ($lower) {
                      $oq->whereRaw('LOWER(order_no) LIKE ?', ["%{$lower}%"]);
                  });
                if (!empty($digits)) {
                    $phoneSearch = str_starts_with($digits, '09') ? substr($digits, 1) : $digits;
                    $q->orWhere('phone', 'like', "%{$phoneSearch}%");
                } else {
                    $q->orWhereRaw('LOWER(phone) LIKE ?', ["%{$lower}%"]);
                }
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        $rawCounts = SmsLog::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status')->toArray();
        $counts = [
            'all' => array_sum($rawCounts),
            'sent' => (int)($rawCounts['sent'] ?? 0),
            'failed' => (int)($rawCounts['failed'] ?? 0),
            'pending' => (int)($rawCounts['pending'] ?? 0),
        ];

        return view('sms.index', compact('logs', 'status', 'search', 'counts'));
    }

    public function resend(SmsLog $smsLog, SmsService $smsService)
    {
        $success = $smsService->resend($smsLog);

        ActivityLog::log('Resent SMS', 'sms_logs', $smsLog->id, ['phone' => $smsLog->phone, 'success' => $success]);

        if ($success) {
            return back()->with('success', 'SMS resent successfully.');
        } else {
            return back()->with('error', 'Failed to resend SMS: ' . ($smsLog->fresh()->error ?? 'Unknown error.'));
        }
    }

    public function destroy(SmsLog $smsLog)
    {
        $smsLog->delete();
        return back()->with('success', 'SMS log entry deleted successfully.');
    }

    public function clearAll()
    {
        SmsLog::truncate();
        ActivityLog::log('Cleared all SMS logs');
        return back()->with('success', 'All SMS logs have been cleared.');
    }
}

