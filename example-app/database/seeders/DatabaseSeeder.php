<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Services\PricingEngine;
use App\Services\SmsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Owner and Staff
        $owner = User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            [
                'name' => 'Laundry Owner',
                'role' => 'owner',
                'phone' => '+639171112222',
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@laundry.test'],
            [
                'name' => 'Maria Santos (Staff)',
                'role' => 'staff',
                'phone' => '+639183334444',
                'password' => Hash::make('password'),
                'active' => true,
            ]
        );

        // 2. Seed Services from Section 7.1
        $servicesData = [
            [
                'name' => 'Full Service (Wash-Dry-Fold)',
                'pricing_type' => 'base_plus_excess',
                'base_price' => 200.00,
                'min_qty' => 7.00,
                'excess_rate' => 30.00,
                'rate' => 0.00,
                'unit_label' => 'kg',
                'includes_supplies' => true,
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Bulky Items (Comforter, Blankets)',
                'pricing_type' => 'per_kg_with_min',
                'base_price' => 0.00,
                'min_qty' => 3.00,
                'excess_rate' => 0.00,
                'rate' => 60.00,
                'unit_label' => 'kg',
                'includes_supplies' => false,
                'active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Wash Only',
                'pricing_type' => 'fixed_per_load',
                'base_price' => 70.00,
                'min_qty' => 0.00,
                'excess_rate' => 0.00,
                'rate' => 70.00,
                'unit_label' => 'load',
                'includes_supplies' => false,
                'active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Dry Only',
                'pricing_type' => 'fixed_per_load',
                'base_price' => 70.00,
                'min_qty' => 0.00,
                'excess_rate' => 0.00,
                'rate' => 70.00,
                'unit_label' => 'load',
                'includes_supplies' => false,
                'active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Iron / Press Only',
                'pricing_type' => 'per_piece',
                'base_price' => 25.00,
                'min_qty' => 0.00,
                'excess_rate' => 0.00,
                'rate' => 25.00,
                'unit_label' => 'piece',
                'includes_supplies' => false,
                'active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Dry Clean',
                'pricing_type' => 'per_piece',
                'base_price' => 120.00,
                'min_qty' => 0.00,
                'excess_rate' => 0.00,
                'rate' => 120.00,
                'unit_label' => 'piece',
                'includes_supplies' => false,
                'active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Extra Soap / Fabcon Sachet',
                'pricing_type' => 'fixed_addon',
                'base_price' => 15.00,
                'min_qty' => 0.00,
                'excess_rate' => 0.00,
                'rate' => 15.00,
                'unit_label' => 'item',
                'includes_supplies' => true,
                'active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Bleach (Color-Safe / Regular)',
                'pricing_type' => 'fixed_addon',
                'base_price' => 15.00,
                'min_qty' => 0.00,
                'excess_rate' => 0.00,
                'rate' => 15.00,
                'unit_label' => 'item',
                'includes_supplies' => true,
                'active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($servicesData as $s) {
            Service::updateOrCreate(['name' => $s['name']], $s);
        }

        // 3. Seed Default Settings
        Setting::set('shop_name', 'SparkleClean Laundry Shop');
        Setting::set('shop_address', '123 Rizal Avenue, Poblacion, City');
        Setting::set('shop_phone', '+63 917 123 4567');
        Setting::set('receipt_footer', 'Thank you for choosing SparkleClean Laundry! Please keep this stub and bring it when claiming your laundry.');
        Setting::set('sms_provider', 'simulator');
        Setting::set('sms_triggers', [
            'received' => true,
            'in_progress' => false,
            'ready' => true,
            'claimed' => false,
            'cancelled' => false,
        ]);

        // 4. Seed Sample Customers
        $c1 = Customer::updateOrCreate(
            ['phone' => '+639171234567'],
            [
                'name' => 'Juan Dela Cruz',
                'address' => 'Blk 5 Lot 12 Sunshine Subd, Poblacion',
                'sms_consent' => true,
                'consent_at' => now(),
                'notes' => 'Prefers extra fabric conditioner.',
            ]
        );

        $c2 = Customer::updateOrCreate(
            ['phone' => '+639189876543'],
            [
                'name' => 'Maria Clara',
                'address' => 'Unit 301 St. Jude Condominium',
                'sms_consent' => true,
                'consent_at' => now(),
                'notes' => 'White clothes separately washed.',
            ]
        );

        $c3 = Customer::updateOrCreate(
            ['phone' => '+639205551234'],
            [
                'name' => 'Antonio Luna',
                'address' => '45 Heroes Street, Barangay Central',
                'sms_consent' => true,
                'consent_at' => now(),
                'notes' => 'Dry clean barong and formal shirts.',
            ]
        );

        // 5. Seed Sample Orders with Worked Example from Section 7.3
        $fullService = Service::where('name', 'like', '%Full Service%')->first();
        $bulkyService = Service::where('name', 'like', '%Bulky%')->first();

        $pricingEngine = new PricingEngine();
        $smsService = new SmsService();

        // Sample Order 1: Worked example from Section 7.3: 8.5kg Full Service + 4.2kg Bulky + 20% Express
        $calc1 = $pricingEngine->computeOrder([
            ['service' => $fullService, 'qty' => 8.5],
            ['service' => $bulkyService, 'qty' => 4.2],
        ], expressFee: 20, expressType: 'percent');

        $order1 = Order::create([
            'order_no' => 'LDR-' . date('Y') . '-000001',
            'customer_id' => $c1->id,
            'created_by' => $staff->id,
            'status' => 'ready',
            'total_weight' => $calc1['total_weight'],
            'subtotal' => $calc1['subtotal'],
            'express_fee' => $calc1['express_fee'],
            'discount' => $calc1['discount'],
            'total' => $calc1['total'],
            'amount_paid' => 300.00, // Partial payment
            'due_at' => now()->addHours(6),
            'notes' => 'Careful with color bleed.',
            'tracking_token' => 'sample-track-token-1111',
            'created_at' => now()->subDay(),
        ]);

        foreach ($calc1['items'] as $it) {
            $order1->items()->create($it);
        }

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'received',
            'changed_by' => $staff->id,
            'changed_at' => now()->subDay(),
            'note' => 'Order intake completed.',
        ]);
        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'in_progress',
            'changed_by' => $staff->id,
            'changed_at' => now()->subHours(12),
            'note' => 'Washing and folding in progress.',
        ]);
        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'ready',
            'changed_by' => $staff->id,
            'changed_at' => now()->subHours(2),
            'note' => 'Order is ready for pickup in rack A2.',
        ]);

        Payment::create([
            'order_id' => $order1->id,
            'amount' => 300.00,
            'method' => 'cash',
            'received_by' => $staff->id,
            'paid_at' => now()->subDay(),
            'notes' => 'Initial downpayment.',
        ]);

        $smsService->sendForOrder($order1, 'received');
        $smsService->sendForOrder($order1, 'ready');

        // Sample Order 2: In Progress Order
        $calc2 = $pricingEngine->computeOrder([
            ['service' => $fullService, 'qty' => 6.0], // Under 7kg base: ₱200
        ]);

        $order2 = Order::create([
            'order_no' => 'LDR-' . date('Y') . '-000002',
            'customer_id' => $c2->id,
            'created_by' => $staff->id,
            'status' => 'in_progress',
            'total_weight' => $calc2['total_weight'],
            'subtotal' => $calc2['subtotal'],
            'express_fee' => 0,
            'discount' => 0,
            'total' => $calc2['total'],
            'amount_paid' => $calc2['total'], // Fully paid
            'due_at' => now()->addDay(),
            'notes' => 'Separate whites.',
            'tracking_token' => 'sample-track-token-2222',
            'created_at' => now()->subHours(4),
        ]);

        foreach ($calc2['items'] as $it) {
            $order2->items()->create($it);
        }

        OrderStatusHistory::create([
            'order_id' => $order2->id,
            'status' => 'received',
            'changed_by' => $staff->id,
            'changed_at' => now()->subHours(4),
            'note' => 'Order received.',
        ]);
        OrderStatusHistory::create([
            'order_id' => $order2->id,
            'status' => 'in_progress',
            'changed_by' => $staff->id,
            'changed_at' => now()->subHours(1),
            'note' => 'Wash cycle initiated.',
        ]);

        Payment::create([
            'order_id' => $order2->id,
            'amount' => $calc2['total'],
            'method' => 'gcash',
            'reference_no' => 'GC-9823487123',
            'received_by' => $staff->id,
            'paid_at' => now()->subHours(4),
            'notes' => 'Full payment via GCash.',
        ]);

        $smsService->sendForOrder($order2, 'received');
    }
}
