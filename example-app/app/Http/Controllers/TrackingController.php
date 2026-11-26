<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'order_no' => ['required', 'string'],
            'phone_last4' => ['required', 'digits:4'],
        ]);

        $ip = $request->ip();
        $key = 'track-lookup:'.$ip;

        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withInput()->with('error', "Too many lookup attempts. Please wait {$seconds} seconds before trying again.");
        }

        RateLimiter::hit($key, 60);

        $orderNo = trim($request->input('order_no'));
        $last4 = trim($request->input('phone_last4'));

        $order = Order::with('customer')
            ->where('order_no', $orderNo)
            ->first();

        if (!$order || !$order->customer) {
            return back()->withInput()->with('error', 'Order not found. Please double-check your Order Number.');
        }

        // Verify last 4 digits of customer phone
        $phoneDigits = preg_replace('/[^0-9]/', '', $order->customer->phone);
        if (substr($phoneDigits, -4) !== $last4) {
            return back()->withInput()->with('error', 'Order number or phone verification digits do not match.');
        }

        RateLimiter::clear($key);

        return redirect()->route('track.show', $order->tracking_token);
    }

    public function show(string $token)
    {
        $order = Order::with(['items', 'customer', 'statusHistory'])
            ->where('tracking_token', $token)
            ->firstOrFail();

        // Privacy masking for public page
        $customerName = $order->customer->name ?? 'Customer';
        $maskedName = $this->maskName($customerName);

        $shop = [
            'name' => Setting::get('shop_name', 'SparkleClean Laundry Shop'),
            'address' => Setting::get('shop_address', '123 Rizal Avenue, Poblacion, City'),
            'phone' => Setting::get('shop_phone', '+63 917 123 4567'),
        ];

        return view('tracking.show', compact('order', 'maskedName', 'shop'));
    }

    protected function maskName(string $name): string
    {
        $parts = explode(' ', trim($name));
        $masked = [];
        foreach ($parts as $part) {
            $len = mb_strlen($part);
            if ($len <= 2) {
                $masked[] = mb_substr($part, 0, 1) . '*';
            } else {
                $masked[] = mb_substr($part, 0, 1) . str_repeat('*', max(1, $len - 2)) . mb_substr($part, -1);
            }
        }
        return implode(' ', $masked);
    }
}

