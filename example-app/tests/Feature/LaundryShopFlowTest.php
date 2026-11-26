<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\SmsLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LaundryShopFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::create([
            'name' => 'Test Owner',
            'email' => 'owner@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'active' => true,
        ]);

        $this->staff = User::create([
            'name' => 'Test Staff',
            'email' => 'staff@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'active' => true,
        ]);
    }

    public function test_tc_auth_01_valid_login(): void
    {
        $response = $this->post('/login', [
            'email' => 'owner@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->owner);
    }

    public function test_tc_auth_02_invalid_login(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'owner@test.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_tc_auth_03_staff_blocked_from_owner_routes(): void
    {
        $this->actingAs($this->staff);

        // Staff trying to open owner settings
        $response = $this->get('/settings');
        $response->assertStatus(403);

        // Staff trying to open staff accounts management
        $response = $this->get('/staff');
        $response->assertStatus(403);
    }

    public function test_tc_cust_01_create_customer_with_ph_normalization(): void
    {
        $this->actingAs($this->staff);

        $response = $this->post('/customers', [
            'name' => 'Pedro Penduko',
            'phone' => '0917-888-9999',
            'address' => 'Barangay 1',
            'sms_consent' => 1,
        ]);

        $this->assertDatabaseHas('customers', [
            'name' => 'Pedro Penduko',
            'phone' => '+639178889999',
            'sms_consent' => true,
        ]);
    }

    public function test_customer_live_search_case_insensitive_and_local_phone(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create([
            'name' => 'John Harry',
            'phone' => '+639765153129',
            'address' => 'Burgos Street',
        ]);

        // Search by lowercase name "john"
        $resName = $this->getJson('/customers/search?query=john');
        $resName->assertOk();
        $resName->assertJsonCount(1);
        $resName->assertJsonFragment(['name' => 'John Harry']);

        // Search by local format phone "0976"
        $resPhone = $this->getJson('/customers/search?query=0976');
        $resPhone->assertOk();
        $resPhone->assertJsonCount(1);
        $resPhone->assertJsonFragment(['phone' => '+639765153129']);

        // Search by single character "j"
        $resSingle = $this->getJson('/customers/search?query=j');
        $resSingle->assertOk();
        $resSingle->assertJsonCount(1);

        // Search by address "burgos"
        $resAddress = $this->getJson('/customers/search?query=burgos');
        $resAddress->assertOk();
        $resAddress->assertJsonCount(1);
    }

    public function test_tc_cust_02_duplicate_customer_phone_warning(): void
    {
        $this->actingAs($this->staff);

        Customer::create([
            'name' => 'Existing Person',
            'phone' => '+639178889999',
            'sms_consent' => true,
        ]);

        $response = $this->from('/customers/create')->post('/customers', [
            'name' => 'Another Person',
            'phone' => '09178889999',
        ]);

        $response->assertRedirect('/customers/create');
        $response->assertSessionHas('warning');
    }

    public function test_tc_ord_01_order_creation_and_sms(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create([
            'name' => 'Juan Dela Cruz',
            'phone' => '+639171234567',
            'sms_consent' => true,
        ]);

        $service = Service::create([
            'name' => 'Full Service (Wash-Dry-Fold)',
            'pricing_type' => 'base_plus_excess',
            'base_price' => 200.00,
            'min_qty' => 7.00,
            'excess_rate' => 30.00,
            'rate' => 0.00,
            'unit_label' => 'kg',
            'active' => true,
        ]);

        // Order 8.5 kg with 100.00 initial payment
        $response = $this->post('/orders', [
            'customer_id' => $customer->id,
            'items' => [
                [
                    'service_id' => $service->id,
                    'qty' => 8.5,
                ]
            ],
            'express_type' => 'none',
            'discount_type' => 'none',
            'initial_payment' => 100.00,
            'payment_method' => 'cash',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals(245.00, (float)$order->total);
        $this->assertEquals(100.00, (float)$order->amount_paid);
        $this->assertEquals(145.00, $order->balance);
        $this->assertEquals('received', $order->status);

        // Verify receipt redirection
        $response->assertRedirect(route('orders.receipt', $order));

        // Follow receipt redirection and verify QR code and receipt renders HTTP 200
        $receiptResponse = $this->get(route('orders.receipt', $order));
        $receiptResponse->assertOk();
        $receiptResponse->assertSee('data:image/svg+xml;base64,');
        $receiptResponse->assertSee($order->order_no);

        // Verify SMS log was created for 'received' trigger
        $this->assertDatabaseHas('sms_logs', [
            'order_id' => $order->id,
            'template_key' => 'received',
            'status' => 'sent',
        ]);
    }

    public function test_order_creation_allows_zero_qty_for_unselected_services(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create([
            'name' => 'Zero Qty Test Customer',
            'phone' => '+639179998888',
        ]);

        $service1 = Service::create([
            'name' => 'Wash & Fold',
            'pricing_type' => 'fixed_per_load',
            'base_price' => 70.00,
            'rate' => 70.00,
            'unit_label' => 'load',
            'active' => true,
        ]);

        $service2 = Service::create([
            'name' => 'Dry Cleaning',
            'pricing_type' => 'per_piece',
            'base_price' => 120.00,
            'rate' => 120.00,
            'unit_label' => 'pc',
            'active' => true,
        ]);

        // Submit order where service1 has qty 2, and service2 has qty 0
        $response = $this->post('/orders', [
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service1->id, 'qty' => 2],
                ['service_id' => $service2->id, 'qty' => 0],
            ],
            'express_type' => 'none',
            'discount_type' => 'none',
            'initial_payment' => 0,
        ]);

        $response->assertSessionHasNoErrors();
        $order = Order::where('customer_id', $customer->id)->first();
        $this->assertNotNull($order);
        $this->assertCount(1, $order->items);
        $this->assertEquals(140.00, (float)$order->total);
    }

    public function test_order_creation_without_discount_does_not_require_discount_reason(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create([
            'name' => 'No Discount Test Customer',
            'phone' => '+639171112222',
        ]);

        $service = Service::create([
            'name' => 'Wash & Fold Standard',
            'pricing_type' => 'fixed_per_load',
            'base_price' => 70.00,
            'rate' => 70.00,
            'unit_label' => 'load',
            'active' => true,
        ]);

        // Submit order with discount_type = 'none' and discount_value = 20 (default leftover in hidden input)
        $response = $this->post('/orders', [
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'qty' => 1],
            ],
            'express_type' => 'none',
            'express_value' => '0',
            'discount_type' => 'none',
            'discount_value' => '20',
            'discount_reason' => '',
            'initial_payment' => 0,
        ]);

        $response->assertSessionHasNoErrors();
        $order = Order::where('customer_id', $customer->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(0, (float)$order->discount);
        $this->assertNull($order->discount_reason);
    }

    public function test_tc_stat_01_valid_status_transition(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create(['name' => 'Test', 'phone' => '+639170001111']);
        $order = Order::create([
            'order_no' => 'LDR-2026-000099',
            'customer_id' => $customer->id,
            'created_by' => $this->staff->id,
            'status' => 'received',
            'total' => 200.00,
            'amount_paid' => 0.00,
            'tracking_token' => 'test-token-stat',
        ]);

        // Received -> In Progress
        $this->patch("/orders/{$order->id}/status", [
            'status' => 'in_progress',
            'note' => 'Wash started',
        ]);

        $this->assertEquals('in_progress', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'status' => 'in_progress',
        ]);

        // In Progress -> Ready
        $this->patch("/orders/{$order->id}/status", [
            'status' => 'ready',
            'note' => 'Ready on rack',
        ]);

        $this->assertEquals('ready', $order->fresh()->status);
    }

    public function test_tc_pay_01_and_tc_pay_03_payment_and_overpayment_protection(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create(['name' => 'Test', 'phone' => '+639170002222']);
        $order = Order::create([
            'order_no' => 'LDR-2026-000098',
            'customer_id' => $customer->id,
            'created_by' => $this->staff->id,
            'status' => 'ready',
            'total' => 200.00,
            'amount_paid' => 50.00, // balance is 150.00
            'tracking_token' => 'test-token-pay',
        ]);

        // Overpayment attempt of 200.00 (when balance is 150) must fail
        $response = $this->from("/orders/{$order->id}")->post("/orders/{$order->id}/payments", [
            'amount' => 200.00,
            'method' => 'cash',
        ]);

        $response->assertSessionHasErrors('amount');
        $this->assertEquals(50.00, (float)$order->fresh()->amount_paid);

        // Valid payment of 150.00 clears balance
        $response = $this->post("/orders/{$order->id}/payments", [
            'amount' => 150.00,
            'method' => 'cash',
            'notes' => 'Settled in full',
        ]);

        $this->assertEquals(200.00, (float)$order->fresh()->amount_paid);
        $this->assertEquals(0.00, $order->fresh()->balance);
        $this->assertTrue($order->fresh()->is_fully_paid);
    }

    public function test_tc_track_01_public_tracking_access(): void
    {
        $customer = Customer::create(['name' => 'Maria Clara', 'phone' => '+639181234567']);
        $order = Order::create([
            'order_no' => 'LDR-2026-000097',
            'customer_id' => $customer->id,
            'status' => 'ready',
            'total' => 245.00,
            'amount_paid' => 100.00,
            'tracking_token' => 'public-secure-token-1234',
        ]);

        // 1. Direct token access without login
        $response = $this->get('/track/public-secure-token-1234');
        $response->assertStatus(200);
        $response->assertSee('LDR-2026-000097');
        $response->assertSee('Ready for Pickup');
        // Check customer name is masked: Maria Clara -> M***a C***a
        $response->assertDontSee('Maria Clara');

        // 2. Lookup via Order Number + Last 4 digits (4567)
        $response = $this->post('/track', [
            'order_no' => 'LDR-2026-000097',
            'phone_last4' => '4567',
        ]);

        $response->assertRedirect('/track/public-secure-token-1234');

        // 3. Lookup with wrong 4 digits must fail
        $response = $this->from('/track')->post('/track', [
            'order_no' => 'LDR-2026-000097',
            'phone_last4' => '9999',
        ]);

        $response->assertRedirect('/track');
        $response->assertSessionHas('error');
    }

    public function test_delete_order(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create(['name' => 'Delete Test', 'phone' => '+639170003333']);
        $order = Order::create([
            'order_no' => 'LDR-2026-000095',
            'customer_id' => $customer->id,
            'status' => 'received',
            'total' => 200.00,
            'amount_paid' => 0.00,
            'tracking_token' => 'token-del-1',
        ]);

        $response = $this->delete("/orders/{$order->id}");
        $response->assertRedirect('/orders');
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_delete_customer(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create(['name' => 'Cust To Delete', 'phone' => '+639170004444']);

        $response = $this->delete("/customers/{$customer->id}");
        $response->assertRedirect('/customers');
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_purge_records_feature(): void
    {
        $this->actingAs($this->owner);

        $customer = Customer::create(['name' => 'Purge Cust', 'phone' => '+639170005555']);
        $order = Order::create([
            'order_no' => 'LDR-2026-000094',
            'customer_id' => $customer->id,
            'status' => 'received',
            'total' => 150.00,
            'amount_paid' => 0.00,
            'tracking_token' => 'token-purge-1',
        ]);

        $response = $this->post('/settings/purge', [
            'purge_type' => 'all',
            'confirmation' => 'DELETE',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals(0, Order::count());
        $this->assertEquals(0, Customer::count());
        // Verify owner account still exists
        $this->assertDatabaseHas('users', ['id' => $this->owner->id]);
    }

    public function test_sms_gateway_test_dispatch(): void
    {
        $this->actingAs($this->owner);

        $response = $this->post('/settings/sms-test', [
            'test_phone' => '09171234567',
            'test_message' => 'Automated test SMS dispatch',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('sms_logs', [
            'phone' => '+639171234567',
            'template_key' => 'test',
            'status' => 'sent',
        ]);
    }

    public function test_manual_order_status_sms_send(): void
    {
        $this->actingAs($this->staff);

        $customer = Customer::create([
            'name' => 'SMS Test Cust',
            'phone' => '+639178887777',
            'sms_consent' => true,
        ]);

        $order = Order::create([
            'order_no' => 'LDR-2026-000099',
            'customer_id' => $customer->id,
            'status' => 'ready',
            'total' => 200.00,
            'amount_paid' => 100.00,
            'tracking_token' => 'token-sms-99',
        ]);

        $response = $this->post("/orders/{$order->id}/sms");
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('sms_logs', [
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'template_key' => 'ready',
            'status' => 'sent',
        ]);
    }
}

