<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SmsGatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_textbee_uses_config_fallback_when_db_settings_are_empty(): void
    {
        Setting::set('sms_provider', 'textbee');
        Setting::set('sms_api_key', '');
        Setting::set('sms_device_id', '');

        config()->set('services.textbee.key', 'txb_fallback_key');
        config()->set('services.textbee.device_id', 'device_fallback_123');

        Http::fake([
            'https://api.textbee.dev/api/v1/gateway/devices/device_fallback_123/send-sms' => Http::response([
                'data' => ['smsBatchId' => 'batch-001'],
            ], 201),
        ]);

        $log = app(SmsService::class)->dispatch(null, null, '09171234567', 'test', 'Hello world');

        $this->assertSame('sent', $log->status);
        $this->assertSame('batch-001', $log->provider_ref);

        Http::assertSent(function ($request) {
            return $request->hasHeader('x-api-key', 'txb_fallback_key')
                && $request['recipients'] === ['+639171234567']
                && $request['message'] === 'Hello world';
        });
    }

    public function test_textbee_retries_on_transient_connection_exception(): void
    {
        Setting::set('sms_provider', 'textbee');
        Setting::set('sms_api_key', 'txb_key');
        Setting::set('sms_device_id', 'dev_123');

        $attempts = 0;
        Http::fake(function () use (&$attempts) {
            $attempts++;
            if ($attempts === 1) {
                throw new ConnectionException('cURL error 6: Could not resolve host: api.textbee.dev');
            }

            return Http::response([
                'data' => ['smsBatchId' => 'batch-retry-ok'],
            ], 200);
        });

        $log = app(SmsService::class)->dispatch(null, null, '09171234567', 'test', 'Retry test');

        $this->assertSame(2, $attempts);
        $this->assertSame('sent', $log->status);
        $this->assertSame('batch-retry-ok', $log->provider_ref);
    }

    public function test_textbee_http_error_records_failed_log(): void
    {
        Setting::set('sms_provider', 'textbee');
        Setting::set('sms_api_key', 'txb_key');
        Setting::set('sms_device_id', 'dev_123');

        Http::fake([
            '*' => Http::response(['message' => 'Device is offline'], 400),
        ]);

        $log = app(SmsService::class)->dispatch(null, null, '09171234567', 'test', 'Error test');

        $this->assertSame('failed', $log->status);
        $this->assertStringContainsString('TextBee Error (HTTP 400): Device is offline', $log->error);
    }
}
