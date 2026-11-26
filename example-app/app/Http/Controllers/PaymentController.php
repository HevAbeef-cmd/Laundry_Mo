<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', Rule::in(['cash', 'gcash', 'maya', 'bank_transfer', 'other'])],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $amount = round((float)$request->input('amount'), 2);
        $currentBalance = $order->balance;

        if ($amount > $currentBalance) {
            return back()->withInput()->withErrors([
                'amount' => "Payment amount (P" . number_format($amount, 2) . ") exceeds the remaining balance of P" . number_format($currentBalance, 2) . "."
            ]);
        }

        DB::transaction(function () use ($order, $amount, $request) {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $amount,
                'method' => $request->input('method'),
                'reference_no' => $request->input('reference_no'),
                'received_by' => auth()->id(),
                'paid_at' => now(),
                'notes' => $request->input('notes'),
            ]);

            $order->increment('amount_paid', $amount);
        });

        ActivityLog::log("Received payment of P" . number_format($amount, 2), 'orders', $order->id, [
            'amount' => $amount,
            'method' => $request->input('method'),
            'new_balance' => $order->fresh()->balance,
        ]);

        return back()->with('success', "Payment of P" . number_format($amount, 2) . " successfully recorded.");
    }
}

