<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $order->order_no }} - {{ $shop['name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Screen preview styling */
        body {
            background-color: #f1f5f9;
            font-family: 'Courier New', Courier, monospace;
            padding: 20px 0;
            color: #111;
        }
        .receipt-container {
            width: 320px;
            margin: 0 auto;
            background: #fff;
            padding: 16px 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.35;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 12px;
        }
        .receipt-header h4 {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .dashed-line {
            border-top: 1px dashed #444;
            margin: 8px 0;
        }
        .receipt-table {
            width: 100%;
            margin-bottom: 8px;
        }
        .receipt-table td, .receipt-table th {
            padding: 2px 0;
            font-size: 12px;
        }
        .qr-section {
            text-align: center;
            margin: 12px 0 8px 0;
        }
        .qr-section img {
            width: 130px;
            height: 130px;
        }
        .receipt-footer {
            text-align: center;
            font-size: 11px;
            margin-top: 8px;
        }

        /* 58mm Thermal Printer @media print specifications */
        @media print {
            body {
                background: none;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
            .receipt-container {
                width: 100% !important;
                max-width: 58mm !important;
                padding: 2mm 1mm !important;
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                font-size: 11px !important;
            }
            .qr-section img {
                width: 110px !important;
                height: 110px !important;
            }
            @page {
                size: 58mm auto;
                margin: 0mm;
            }
        }
    </style>
</head>
<body>

<div class="text-center mb-3 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-sm px-3 shadow-sm me-2">
        <i class="bi bi-printer-fill me-1"></i> Print Receipt (58mm)
    </button>
    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm px-3">
        <i class="bi bi-arrow-left me-1"></i> Back to Order
    </a>
</div>

<div class="receipt-container">
    <div class="receipt-header">
        <h4>{{ $shop['name'] }}</h4>
        <div>{{ $shop['address'] }}</div>
        <div>Tel/Mobile: {{ $shop['phone'] }}</div>
        <div class="dashed-line"></div>
        <div class="fw-bold">LAUNDRY CLAIM STUB</div>
        <div>Order #: <strong>{{ $order->order_no }}</strong></div>
        <div>Date: {{ $order->created_at->format('M d, Y h:i A') }}</div>
        <div>Customer: <strong>{{ $order->customer->name }}</strong></div>
        <div>Phone: {{ $order->customer->phone }}</div>
    </div>

    <div class="dashed-line"></div>

    <table class="receipt-table">
        <thead>
            <tr>
                <th style="width: 55%;">Item / Service</th>
                <th class="text-center" style="width: 20%;">Qty</th>
                <th class="text-end" style="width: 25%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        {{ $item->description }}
                        @if($item->excess_qty > 0)
                            <div style="font-size: 10px; color: #555;">(Excess: {{ $item->excess_qty }}kg @ P{{ number_format($item->excess_rate, 2) }})</div>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($item->qty, 1) }}</td>
                    <td class="text-end">P{{ number_format($item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="dashed-line"></div>

    <table class="receipt-table">
        <tr>
            <td>Subtotal:</td>
            <td class="text-end">P{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        @if($order->express_fee > 0)
        <tr>
            <td>Express Fee:</td>
            <td class="text-end">P{{ number_format($order->express_fee, 2) }}</td>
        </tr>
        @endif
        @if($order->discount > 0)
        <tr>
            <td>Discount ({{ $order->discount_reason ?? 'Special' }}):</td>
            <td class="text-end">-P{{ number_format($order->discount, 2) }}</td>
        </tr>
        @endif
        <tr class="fw-bold" style="font-size: 14px;">
            <td>TOTAL CHARGE:</td>
            <td class="text-end">P{{ number_format($order->total, 2) }}</td>
        </tr>
        <tr>
            <td>Amount Paid:</td>
            <td class="text-end">P{{ number_format($order->amount_paid, 2) }}</td>
        </tr>
        <tr class="fw-bold" style="font-size: 13px;">
            <td>BALANCE DUE:</td>
            <td class="text-end">P{{ number_format($order->balance, 2) }}</td>
        </tr>
    </table>

    <div class="dashed-line"></div>

    <div class="text-center my-2">
        <div class="fw-bold">
            {{ ($order->fulfillment_type ?? 'pickup') === 'delivery' ? 'ESTIMATED DELIVERY:' : 'ESTIMATED PICKUP:' }}
        </div>
        <div style="font-size: 13px;">{{ $order->due_at ? $order->due_at->format('D, M d, Y - h:i A') : 'Upon notice' }}</div>
        @if(($order->fulfillment_type ?? 'pickup') === 'delivery' && $order->delivery_address)
            <div style="font-size: 11px; margin-top: 2px;">Deliver to: {{ $order->delivery_address }}</div>
        @endif
    </div>

    <div class="qr-section">
        <img src="{{ $qrSvgDataUri }}" alt="Tracking QR Code">
        <div style="font-size: 10px; margin-top: 4px;">Scan to Track Order Online</div>
        <div style="font-size: 9px; color: #666; word-break: break-all;">{{ $trackUrl }}</div>
    </div>

    <div class="dashed-line"></div>

    <div class="receipt-footer">
        <div>{{ $shop['footer'] }}</div>
        <div class="mt-2 text-muted" style="font-size: 9px;">* This internal stub serves as claim receipt and is not a BIR official receipt *</div>
    </div>
</div>

<script>
    // Auto-trigger print dialog if opened with ?print=1
    if (window.location.search.includes('print=1')) {
        window.addEventListener('load', () => window.print());
    }
</script>

</body>
</html>

