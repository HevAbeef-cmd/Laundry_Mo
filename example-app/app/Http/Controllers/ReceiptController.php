<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Setting;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show(Order $order, QrCodeService $qrService)
    {
        $order->load(['customer', 'creator', 'items.service', 'payments']);

        $trackUrl = url('/track/' . $order->tracking_token);
        $qrSvgDataUri = \Illuminate\Support\Facades\Cache::rememberForever(
            'qr_token_' . $order->tracking_token,
            fn() => $qrService->generateDataUri($trackUrl)
        );

        $shop = [
            'name' => Setting::get('shop_name', 'SparkleClean Laundry Shop'),
            'address' => Setting::get('shop_address', '123 Rizal Avenue, Poblacion, City'),
            'phone' => Setting::get('shop_phone', '+63 917 123 4567'),
            'footer' => Setting::get('receipt_footer', 'Thank you for trusting us with your laundry! Please bring this claim stub when picking up your garments.'),
        ];

        ActivityLog::log('Printed receipt', 'orders', $order->id, ['order_no' => $order->order_no]);

        return view('orders.receipt', compact('order', 'qrSvgDataUri', 'trackUrl', 'shop'));
    }
}

