<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Setting;
use App\Models\SmsLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class SmsService
{
    /**
     * Send or queue SMS for an order event.
     */
    public function sendForOrder(Order $order, string $templateKey): ?SmsLog
    {
        $customer = $order->customer;
        if (!$customer || !$customer->sms_consent) {
            return null;
        }

        // Check if triggers are enabled in settings
        $triggers = Setting::get('sms_triggers', [
            'received' => true,
            'in_progress' => false,
            'ready' => true,
            'claimed' => false,
            'cancelled' => false,
        ]);

        if (isset($triggers[$templateKey]) && !$triggers[$templateKey]) {
            return null;
        }

        // Prevent duplicate sending for the same order and template
        $alreadySent = SmsLog::where('order_id', $order->id)
            ->where('template_key', $templateKey)
            ->where('status', 'sent')
            ->exists();

        if ($alreadySent) {
            return null;
        }

        $message = $this->renderMessage($order, $templateKey);
        return $this->dispatch($order->id, $customer->id, $customer->phone, $templateKey, $message);
    }

    /**
     * Dispatch SMS message via configured provider.
     */
    public function dispatch(?int $orderId, ?int $customerId, string $phone, string $templateKey, string $message): SmsLog
    {
        $provider = Setting::get('sms_provider') ?: config('services.sms.provider', 'simulator');
        $rateKey = 'sms-phone:' . preg_replace('/[^0-9]/', '', $phone);

        if (RateLimiter::tooManyAttempts($rateKey, 2)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return SmsLog::create([
                'order_id' => $orderId,
                'customer_id' => $customerId,
                'phone' => $phone,
                'template_key' => $templateKey,
                'message' => $message,
                'status' => 'failed',
                'provider' => $provider,
                'attempts' => 1,
                'last_attempt_at' => now(),
                'error' => "Rate limit exceeded for this number. Please wait {$seconds}s before sending another SMS.",
            ]);
        }

        RateLimiter::hit($rateKey, 60);

        $log = SmsLog::create([
            'order_id' => $orderId,
            'customer_id' => $customerId,
            'phone' => $phone,
            'template_key' => $templateKey,
            'message' => $message,
            'status' => 'pending',
            'provider' => $provider,
            'attempts' => 1,
            'last_attempt_at' => now(),
        ]);

        try {
            if ($provider === 'semaphore') {
                $this->sendViaSemaphore($log, $phone, $message);
            } elseif ($provider === 'textbee') {
                $this->sendViaTextBee($log, $phone, $message);
            } else {
                // Default simulator driver
                $this->sendViaSimulator($log);
            }
        } catch (\Throwable $e) {
            Log::error('SMS Dispatch Error: '.$e->getMessage(), ['log_id' => $log->id]);
            $log->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);
        }

        return $log;
    }

    /**
     * Resend an existing SMS log.
     */
    public function resend(SmsLog $log): bool
    {
        $provider = Setting::get('sms_provider') ?: config('services.sms.provider', 'simulator');
        $rateKey = 'sms-phone:' . preg_replace('/[^0-9]/', '', $log->phone);

        if (RateLimiter::tooManyAttempts($rateKey, 2)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $log->update([
                'status' => 'failed',
                'last_attempt_at' => now(),
                'error' => "Rate limit exceeded for this number. Please wait {$seconds}s before resending.",
            ]);
            return false;
        }

        RateLimiter::hit($rateKey, 60);

        $log->update([
            'attempts' => $log->attempts + 1,
            'last_attempt_at' => now(),
            'provider' => $provider,
            'status' => 'pending',
            'error' => null,
        ]);

        try {
            if ($provider === 'semaphore') {
                $this->sendViaSemaphore($log, $log->phone, $log->message);
            } elseif ($provider === 'textbee') {
                $this->sendViaTextBee($log, $log->phone, $log->message);
            } else {
                $this->sendViaSimulator($log);
            }
            return true;
        } catch (\Throwable $e) {
            Log::error('SMS Resend Error: '.$e->getMessage(), ['log_id' => $log->id]);
            $log->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    protected function sendViaSimulator(SmsLog $log): void
    {
        // Simulated success for demo/defense/testing
        $ref = 'SIM-' . strtoupper(bin2hex(random_bytes(4)));
        $log->update([
            'status' => 'sent',
            'provider_ref' => $ref,
            'sent_at' => now(),
            'error' => null,
        ]);
    }

    protected function sendViaSemaphore(SmsLog $log, string $phone, string $message): void
    {
        $apiKey = Setting::get('sms_api_key') ?: config('services.semaphore.key');
        $senderName = Setting::get('sms_sender_name') ?: config('services.semaphore.sender_name');

        if (!$apiKey) {
            throw new \Exception('Semaphore API Key is not configured. Please enter your Semaphore API key in Settings > SMS Gateway Configuration.');
        }

        // Semaphore requires 10 or 11 digit numbers: 09XXXXXXXXX or 639XXXXXXXXX (no + symbol)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleanPhone, '639') && strlen($cleanPhone) === 12) {
            $formattedPhone = '09' . substr($cleanPhone, 3);
        } elseif (str_starts_with($cleanPhone, '09') && strlen($cleanPhone) === 11) {
            $formattedPhone = $cleanPhone;
        } elseif (str_starts_with($cleanPhone, '9') && strlen($cleanPhone) === 10) {
            $formattedPhone = '0' . $cleanPhone;
        } else {
            $formattedPhone = $cleanPhone;
        }

        $params = [
            'apikey' => trim($apiKey),
            'number' => $formattedPhone,
            'message' => $message,
        ];

        // Semaphore only accepts sendername if custom approved name exists on the account
        if (!empty($senderName) && strtoupper(trim($senderName)) !== 'SEMAPHORE') {
            $params['sendername'] = trim($senderName);
        }

        $response = Http::timeout(10)
            ->withOptions(['force_ip_resolve' => 'v4'])
            ->retry(2, 500, fn ($e) => $e instanceof ConnectionException, throw: false)
            ->post('https://api.semaphore.co/api/v4/messages', $params);

        if ($response->successful()) {
            $data = $response->json();
            $ref = is_array($data) && isset($data[0]['message_id']) ? (string)$data[0]['message_id'] : 'SEM-'.time();
            $log->update([
                'status' => 'sent',
                'provider_ref' => $ref,
                'sent_at' => now(),
                'error' => null,
            ]);
        } else {
            $body = $response->body();
            $decoded = $response->json();
            $errDetails = is_array($decoded) && isset($decoded['message']) ? $decoded['message'] : $body;
            throw new \Exception('Semaphore Error (HTTP ' . $response->status() . '): ' . $errDetails);
        }
    }

    protected function sendViaTextBee(SmsLog $log, string $phone, string $message): void
    {
        $apiKey = Setting::get('sms_api_key') ?: config('services.textbee.key');
        $deviceId = Setting::get('sms_device_id') ?: config('services.textbee.device_id');

        if (!$apiKey || !$deviceId) {
            throw new \Exception('TextBee API Key or Device ID is not configured in Settings.');
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleanPhone, '09')) {
            $formattedPhone = '+63' . substr($cleanPhone, 1);
        } elseif (str_starts_with($cleanPhone, '63')) {
            $formattedPhone = '+' . $cleanPhone;
        } else {
            $formattedPhone = '+' . $cleanPhone;
        }

        $response = Http::timeout(10)
            ->withOptions(['force_ip_resolve' => 'v4'])
            ->retry(2, 500, fn ($e) => $e instanceof ConnectionException, throw: false)
            ->withHeaders([
                'x-api-key' => trim($apiKey),
            ])->post('https://api.textbee.dev/api/v1/gateway/devices/' . trim($deviceId) . '/send-sms', [
                'recipients' => [$formattedPhone],
                'message' => $message,
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $batchId = is_array($data) && isset($data['data']['smsBatchId'])
                ? $data['data']['smsBatchId']
                : (is_array($data) && isset($data['smsBatchId']) ? $data['smsBatchId'] : 'TB-' . time());

            $log->update([
                'status' => 'sent',
                'provider_ref' => $batchId,
                'sent_at' => now(),
                'error' => null,
            ]);
        } else {
            $body = $response->body();
            $decoded = $response->json();
            $errDetails = is_array($decoded) && isset($decoded['message']) ? $decoded['message'] : $body;
            throw new \Exception('TextBee Error (HTTP ' . $response->status() . '): ' . $errDetails);
        }
    }

    /**
     * Render SMS text based on Appendix A templates.
     */
    public function renderMessage(Order $order, string $templateKey): string
    {
        $shopName = Setting::get('shop_name', 'SparkleClean Laundry');
        $shopPhone = Setting::get('shop_phone', '0917-000-0000');
        $customerName = strtok($order->customer->name ?? 'Customer', ' '); // First name for brevity
        $trackUrl = url('/track/' . $order->tracking_token);

        $templates = [
            'received' => "Hi {name}, {shop} received order #{order_no}. {weight}kg, total P{total}. Pickup: {date}. Track: {link}",
            'in_progress' => "Hi {name}, order #{order_no} is now in progress. We will text you when it is ready. - {shop}",
            'ready' => "Hi {name}, order #{order_no} is ready for pickup. Balance: P{balance}. Please bring your stub. - {shop}",
            'claimed' => "Thank you, {name}! Order #{order_no} has been claimed. We hope to see you again. - {shop}",
            'cancelled' => "Hi {name}, order #{order_no} has been cancelled. Please contact {shop} at {phone} for questions.",
        ];

        $raw = Setting::get("sms_template_{$templateKey}", $templates[$templateKey] ?? $templates['received']);

        $replace = [
            '{name}' => $customerName,
            '{shop}' => $shopName,
            '{order_no}' => $order->order_no,
            '{weight}' => number_format((float)$order->total_weight, 1),
            '{total}' => number_format((float)$order->total, 2),
            '{balance}' => number_format((float)$order->balance, 2),
            '{date}' => $order->due_at ? $order->due_at->format('M d, g:i A') : 'TBA',
            '{link}' => $trackUrl,
            '{phone}' => $shopPhone,
        ];

        $rendered = str_replace(array_keys($replace), array_values($replace), $raw);
        // Replace unicode currency symbol with P
        $rendered = str_replace('₱', 'P', $rendered);

        // Keep concise (under 160 characters if possible)
        return mb_substr($rendered, 0, 160);
    }
}

