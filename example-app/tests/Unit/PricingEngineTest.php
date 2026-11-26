<?php

namespace Tests\Unit;

use App\Models\Service;
use App\Services\PricingEngine;
use PHPUnit\Framework\TestCase;

class PricingEngineTest extends TestCase
{
    private PricingEngine $engine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->engine = new PricingEngine();
    }

    public function test_full_service_base_plus_excess_above_min_weight(): void
    {
        // 8.5 kg Full Service (₱200 base for 7 kg + ₱30/kg excess)
        // 200 + (1.5 * 30) = 245.00
        $service = [
            'id' => 1,
            'name' => 'Full Service',
            'pricing_type' => 'base_plus_excess',
            'base_price' => 200.00,
            'min_qty' => 7.00,
            'excess_rate' => 30.00,
            'rate' => 0.00,
        ];

        $line = $this->engine->computeLineItem($service, 8.5);

        $this->assertEquals(245.00, $line['amount']);
        $this->assertEquals(1.50, $line['excess_qty']);
        $this->assertEquals(30.00, $line['excess_rate']);
    }

    public function test_full_service_below_min_weight_charges_exact_base(): void
    {
        // 4.5 kg Full Service (< 7.0 kg) must charge base ₱200.00
        $service = [
            'id' => 1,
            'name' => 'Full Service',
            'pricing_type' => 'base_plus_excess',
            'base_price' => 200.00,
            'min_qty' => 7.00,
            'excess_rate' => 30.00,
            'rate' => 0.00,
        ];

        $line = $this->engine->computeLineItem($service, 4.5);

        $this->assertEquals(200.00, $line['amount']);
        $this->assertEquals(0.00, $line['excess_qty']);
    }

    public function test_full_service_exact_min_weight_charges_base(): void
    {
        $service = [
            'id' => 1,
            'name' => 'Full Service',
            'pricing_type' => 'base_plus_excess',
            'base_price' => 200.00,
            'min_qty' => 7.00,
            'excess_rate' => 30.00,
            'rate' => 0.00,
        ];

        $line = $this->engine->computeLineItem($service, 7.0);

        $this->assertEquals(200.00, $line['amount']);
        $this->assertEquals(0.00, $line['excess_qty']);
    }

    public function test_bulky_items_below_min_weight_charges_minimum(): void
    {
        // 2.0 kg Bulky items at ₱60/kg with 3.0 kg min => 3.0 * 60 = ₱180.00
        $service = [
            'id' => 2,
            'name' => 'Bulky Items',
            'pricing_type' => 'per_kg_with_min',
            'base_price' => 0.00,
            'min_qty' => 3.00,
            'excess_rate' => 0.00,
            'rate' => 60.00,
        ];

        $line = $this->engine->computeLineItem($service, 2.0);

        $this->assertEquals(180.00, $line['amount']);
    }

    public function test_bulky_items_above_min_weight(): void
    {
        // 4.2 kg Bulky items at ₱60/kg = 252.00
        $service = [
            'id' => 2,
            'name' => 'Bulky Items',
            'pricing_type' => 'per_kg_with_min',
            'base_price' => 0.00,
            'min_qty' => 3.00,
            'excess_rate' => 0.00,
            'rate' => 60.00,
        ];

        $line = $this->engine->computeLineItem($service, 4.2);

        $this->assertEquals(252.00, $line['amount']);
    }

    public function test_section_7_3_worked_example(): void
    {
        // 8.5 kg Full Service (245.00) + 4.2 kg Bulky (252.00) = Subtotal 497.00
        // Express +20% (99.40) => Total = 596.40
        $fullService = [
            'id' => 1,
            'name' => 'Full Service',
            'pricing_type' => 'base_plus_excess',
            'base_price' => 200.00,
            'min_qty' => 7.00,
            'excess_rate' => 30.00,
            'rate' => 0.00,
        ];

        $bulkyService = [
            'id' => 2,
            'name' => 'Bulky Items',
            'pricing_type' => 'per_kg_with_min',
            'base_price' => 0.00,
            'min_qty' => 3.00,
            'excess_rate' => 0.00,
            'rate' => 60.00,
        ];

        $order = $this->engine->computeOrder([
            ['service' => $fullService, 'qty' => 8.5],
            ['service' => $bulkyService, 'qty' => 4.2],
        ], expressFee: 20, expressType: 'percent');

        $this->assertEquals(497.00, $order['subtotal']);
        $this->assertEquals(99.40, $order['express_fee']);
        $this->assertEquals(596.40, $order['total']);
        $this->assertEquals(12.70, $order['total_weight']);
    }

    public function test_discount_application(): void
    {
        // Subtotal 500 with 20% discount => discount = 100, total = 400
        $service = [
            'id' => 3,
            'name' => 'Dry Clean',
            'pricing_type' => 'per_piece',
            'base_price' => 100.00,
            'min_qty' => 0.00,
            'excess_rate' => 0.00,
            'rate' => 100.00,
        ];

        $order = $this->engine->computeOrder([
            ['service' => $service, 'qty' => 5],
        ], discount: 20, discountType: 'percent');

        $this->assertEquals(500.00, $order['subtotal']);
        $this->assertEquals(100.00, $order['discount']);
        $this->assertEquals(400.00, $order['total']);
    }
}

