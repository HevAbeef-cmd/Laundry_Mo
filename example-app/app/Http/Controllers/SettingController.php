<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private function maskSecret(?string $value): string
    {
        if (empty($value)) {
            return '';
        }

        $len = strlen($value);
        if ($len <= 4) {
            return str_repeat('•', $len);
        }

        return str_repeat('•', min(12, $len - 4)) . substr($value, -4);
    }

    public function index()
    {
        $apiKey = (string) Setting::get('sms_api_key', '');
        $deviceId = (string) Setting::get('sms_device_id', '');

        $settings = [
            'shop_name' => Setting::get('shop_name', 'SparkleClean Laundry Shop'),
            'shop_address' => Setting::get('shop_address', '123 Rizal Avenue, Poblacion, City'),
            'shop_phone' => Setting::get('shop_phone', '+63 917 123 4567'),
            'receipt_footer' => Setting::get('receipt_footer', 'Thank you for choosing our laundry shop! Please bring this claim stub when picking up your garments.'),
            'sms_provider' => Setting::get('sms_provider', 'simulator'),
            'has_sms_api_key' => $apiKey !== '',
            'sms_api_key_masked' => $this->maskSecret($apiKey),
            'sms_sender_name' => Setting::get('sms_sender_name', 'SEMAPHORE'),
            'has_sms_device_id' => $deviceId !== '',
            'sms_device_id_masked' => $this->maskSecret($deviceId),
            'sms_triggers' => Setting::get('sms_triggers', [
                'received' => true,
                'in_progress' => false,
                'ready' => true,
                'claimed' => false,
                'cancelled' => false,
            ]),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'shop_address' => ['required', 'string', 'max:500'],
            'shop_phone' => ['required', 'string', 'max:50'],
            'receipt_footer' => ['nullable', 'string', 'max:1000'],
            'sms_provider' => ['required', 'string', 'in:simulator,semaphore,textbee'],
            'sms_api_key' => ['nullable', 'string', 'max:255'],
            'sms_sender_name' => ['nullable', 'string', 'max:50'],
            'sms_device_id' => ['nullable', 'string', 'max:100'],
            'sms_triggers' => ['nullable', 'array'],
        ]);

        Setting::set('shop_name', $validated['shop_name']);
        Setting::set('shop_address', $validated['shop_address']);
        Setting::set('shop_phone', $validated['shop_phone']);
        Setting::set('receipt_footer', $validated['receipt_footer'] ?? '');
        Setting::set('sms_provider', $validated['sms_provider']);
        if ($request->boolean('clear_sms_api_key')) {
            Setting::set('sms_api_key', '');
        } elseif (!empty($validated['sms_api_key'])) {
            Setting::set('sms_api_key', $validated['sms_api_key']);
        }
        Setting::set('sms_sender_name', $validated['sms_sender_name'] ?? '');
        if ($request->boolean('clear_sms_device_id')) {
            Setting::set('sms_device_id', '');
        } elseif (!empty($validated['sms_device_id'])) {
            Setting::set('sms_device_id', $validated['sms_device_id']);
        }

        $triggers = [
            'received' => $request->has('sms_triggers.received'),
            'in_progress' => $request->has('sms_triggers.in_progress'),
            'ready' => $request->has('sms_triggers.ready'),
            'claimed' => $request->has('sms_triggers.claimed'),
            'cancelled' => $request->has('sms_triggers.cancelled'),
        ];
        Setting::set('sms_triggers', $triggers);

        ActivityLog::log('Updated shop settings');

        return back()->with('success', 'Shop settings successfully saved.');
    }

    public function testSms(Request $request, \App\Services\SmsService $smsService)
    {
        $validated = $request->validate([
            'test_phone' => ['required', 'string'],
            'test_message' => ['nullable', 'string', 'max:160'],
        ]);

        $phone = \App\Models\Customer::normalizePhone($validated['test_phone']);
        $shopName = Setting::get('shop_name', 'SparkleClean Laundry Shop');
        $message = !empty($validated['test_message'])
            ? $validated['test_message']
            : "Test SMS notification from {$shopName}. Your SMS Gateway configuration is working!";

        $log = $smsService->dispatch(null, null, $phone, 'test', $message);

        if ($log->status === 'sent') {
            return back()->with('success', "Test SMS successfully dispatched to {$phone}! (Provider: {$log->provider}, Ref: {$log->provider_ref})");
        } else {
            return back()->with('error', "SMS dispatch failed: " . ($log->error ?? 'Unknown gateway error'));
        }
    }

    public function activityLogs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(25);
        return view('settings.activity-logs', compact('logs'));
    }

    public function purge(Request $request)
    {
        $request->validate([
            'purge_type' => ['required', 'string', 'in:orders,customers,logs,all'],
            'confirmation' => ['required', 'string', 'in:DELETE,CONFIRM'],
        ]);

        $type = $request->input('purge_type');

        \Illuminate\Support\Facades\DB::transaction(function () use ($type) {
            switch ($type) {
                case 'orders':
                    \App\Models\Payment::truncate();
                    \App\Models\OrderItem::truncate();
                    \App\Models\OrderStatusHistory::truncate();
                    \App\Models\Order::truncate();
                    break;
                case 'customers':
                    \App\Models\Payment::truncate();
                    \App\Models\OrderItem::truncate();
                    \App\Models\OrderStatusHistory::truncate();
                    \App\Models\Order::truncate();
                    \App\Models\Customer::truncate();
                    break;
                case 'logs':
                    \App\Models\SmsLog::truncate();
                    \App\Models\ActivityLog::truncate();
                    break;
                case 'all':
                    \App\Models\Payment::truncate();
                    \App\Models\OrderItem::truncate();
                    \App\Models\OrderStatusHistory::truncate();
                    \App\Models\SmsLog::truncate();
                    \App\Models\Order::truncate();
                    \App\Models\Customer::truncate();
                    \App\Models\ActivityLog::truncate();
                    break;
            }
        });

        ActivityLog::log("Executed data purge: {$type}");

        return back()->with('success', "Selected records ({$type}) have been completely wiped.");
    }
}

