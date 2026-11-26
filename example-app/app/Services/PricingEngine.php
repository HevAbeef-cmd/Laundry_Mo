<?php

namespace App\Services;

use App\Models\Service;

class PricingEngine
{
    /**
     * Compute single line item according to the plan rules.
     *
     * @param Service|array $service Service model or snapshot array
     * @param float $qty Actual weight or piece/load count
     * @return array
     */
    public function computeLineItem(Service|array $service, float $qty): array
    {
        $pricingType = is_array($service) ? $service['pricing_type'] : $service->pricing_type;
        $basePrice = (float) (is_array($service) ? ($service['base_price'] ?? 0) : $service->base_price);
        $minQty = (float) (is_array($service) ? ($service['min_qty'] ?? 0) : $service->min_qty);
        $excessRate = (float) (is_array($service) ? ($service['excess_rate'] ?? 0) : $service->excess_rate);
        $rate = (float) (is_array($service) ? ($service['rate'] ?? 0) : $service->rate);

        $excessQty = 0.00;
        $unitPrice = $rate > 0 ? $rate : $basePrice;
        $amount = 0.00;

        switch ($pricingType) {
            case 'base_plus_excess':
                // E.g., Full Service: Base ₱200 up to 7kg, ₱30/kg excess
                $unitPrice = $basePrice;
                if ($qty <= $minQty) {
                    $amount = $basePrice;
                    $excessQty = 0.00;
                } else {
                    $excessQty = round($qty - $minQty, 2);
                    $amount = $basePrice + ($excessQty * $excessRate);
                }
                break;

            case 'per_kg_with_min':
                // E.g., Bulky items: ₱60/kg, minimum 3kg
                $unitPrice = $rate;
                $billableQty = max($qty, $minQty);
                $amount = $billableQty * $rate;
                break;

            case 'per_piece':
            case 'fixed_per_load':
            case 'fixed_addon':
            default:
                // E.g., Ironing (₱25/pc), Wash load (₱70), Soap (₱15)
                $unitPrice = $rate > 0 ? $rate : $basePrice;
                $amount = $qty * $unitPrice;
                break;
        }

        return [
            'service_id' => is_array($service) ? ($service['id'] ?? null) : $service->id,
            'description' => is_array($service) ? $service['name'] : $service->name,
            'pricing_type' => $pricingType,
            'qty' => $qty,
            'unit_price' => round($unitPrice, 2),
            'excess_qty' => round($excessQty, 2),
            'excess_rate' => round($excessRate, 2),
            'amount' => round($amount, 2),
        ];
    }

    /**
     * Compute entire order total including items, express fee, and discount.
     */
    public function computeOrder(
        array $rawItems,
        float $expressFee = 0.00,
        string $expressType = 'fixed',
        float $discount = 0.00,
        string $discountType = 'fixed'
    ): array {
        $computedItems = [];
        $subtotal = 0.00;
        $totalWeight = 0.00;

        foreach ($rawItems as $item) {
            $service = $item['service'];
            $qty = (float) ($item['qty'] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            $line = $this->computeLineItem($service, $qty);
            $computedItems[] = $line;
            $subtotal += $line['amount'];

            // Track weight if applicable
            $pricingType = $line['pricing_type'];
            if (in_array($pricingType, ['base_plus_excess', 'per_kg_with_min'])) {
                $totalWeight += $qty;
            }
        }

        // Compute express fee
        $finalExpress = 0.00;
        if ($expressFee > 0) {
            if ($expressType === 'percent') {
                $finalExpress = round($subtotal * ($expressFee / 100), 2);
            } else {
                $finalExpress = round($expressFee, 2);
            }
        }

        // Compute discount
        $finalDiscount = 0.00;
        if ($discount > 0) {
            if ($discountType === 'percent') {
                $finalDiscount = round($subtotal * ($discount / 100), 2);
            } else {
                $finalDiscount = min($subtotal + $finalExpress, round($discount, 2));
            }
        }

        // Total rounded to nearest peso for cashier convenience (exact 2 decimals stored)
        $rawTotal = max(0, ($subtotal + $finalExpress) - $finalDiscount);
        $roundedTotal = round($rawTotal, 2);

        return [
            'items' => $computedItems,
            'total_weight' => round($totalWeight, 2),
            'subtotal' => round($subtotal, 2),
            'express_fee' => $finalExpress,
            'discount' => $finalDiscount,
            'total' => $roundedTotal,
        ];
    }
}

