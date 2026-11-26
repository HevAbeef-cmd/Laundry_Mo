<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>Order #{{ $order->order_no }} Status - {{ $shop['name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            color-scheme: light dark;
            --bg-canvas: light-dark(#fafafa, #09090b);
            --bg-surface: light-dark(#ffffff, #111114);
            --bg-surface-elevated: light-dark(#f4f4f5, #1c1c21);
            --text-main: light-dark(#09090b, #fafafa);
            --text-muted: light-dark(#52525b, #a1a1aa);
            --border-color: light-dark(#e4e4e7, #27272a);
            --border-strong: light-dark(#a1a1aa, #52525b);
            --brand-primary: light-dark(#09090b, #fafafa);
            --brand-primary-text: light-dark(#ffffff, #09090b);
            --accent-hint: light-dark(#0284c7, #38bdf8);
        }
        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar, main, footer {
            position: relative;
            z-index: 1;
        }
        .tracker-nav, .tracker-footer {
            background-color: var(--bg-surface) !important;
            border-color: var(--border-color) !important;
        }
        .navbar-brand {
            color: var(--text-main) !important;
        }
        .card {
            background-color: var(--bg-surface);
            border-color: var(--border-color);
            color: var(--text-main);
        }
        .text-muted {
            color: var(--text-muted) !important;
        }
        .text-primary {
            color: var(--text-main) !important;
        }
        .bg-light-subtle {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-main) !important;
        }
        .border, .border-top, .border-bottom {
            border-color: var(--border-color) !important;
        }
        .table {
            color: var(--text-main);
            border-color: var(--border-color);
        }
        .table > :not(caption) > * > * {
            background-color: transparent;
            color: var(--text-main);
            border-bottom-color: var(--border-color);
        }
        .table-light, thead.table-light th, tfoot.table-light td {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-main) !important;
        }
        .btn-outline-secondary {
            border-color: var(--border-strong);
            color: var(--text-main);
        }
        .btn-outline-secondary:hover {
            background-color: var(--bg-surface-elevated);
            border-color: var(--text-main);
            color: var(--text-main);
        }
        .step-progress {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 20px 0;
        }
        .step-progress::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            height: 4px;
            background-color: var(--border-color);
            z-index: 1;
        }
        .step-item {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        .step-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: var(--bg-surface);
            border: 3px solid var(--border-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--text-muted);
            margin-bottom: 6px;
        }
        .step-item.active .step-circle {
            border-color: var(--brand-primary);
            background-color: var(--brand-primary);
            color: var(--brand-primary-text);
            box-shadow: 0 0 0 3px color-mix(in oklab, var(--accent-hint) 25%, transparent);
        }
        .step-item.completed .step-circle {
            border-color: #16a34a;
            background-color: #16a34a;
            color: #fff;
        }
        .step-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-wrap: balance;
        }
        .step-item.active .step-title {
            color: var(--text-main);
            font-weight: 700;
        }
        h3, h5, h6 {
            text-wrap: balance;
        }
        p {
            text-wrap: pretty;
        }
    </style>
</head>
<body>

@include('partials.washer-rain')

<nav class="navbar tracker-nav border-bottom py-3 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fs-3 d-flex align-items-center" style="font-weight: 900; letter-spacing: -0.03em;" href="{{ route('track.index') }}">
            <span>{{ $shop['name'] }}</span>
        </a>
        <a href="{{ route('track.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-search me-1"></i> Lookup Another
        </a>
    </div>
</nav>

<main class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Order Header Card -->
            <article class="card shadow-sm border mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4">
                        <div>
                            <span class="text-muted small text-uppercase fw-semibold">Tracking Laundry Order</span>
                            <h3 class="fw-bold mb-0">#{{ $order->order_no }}</h3>
                        </div>
                        <div class="text-md-end mt-2 mt-md-0">
                            <span class="badge {{ $order->status_badge_class }} fs-6 px-3 py-2">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </div>

                    <!-- Progress Step Bar -->
                    @php
                        $statuses = ['received', 'in_progress', 'ready', 'claimed'];
                        $currentIdx = array_search($order->status, $statuses);
                        if ($order->status === 'cancelled') {
                            $currentIdx = -1;
                        }
                    @endphp

                    @if($order->status !== 'cancelled')
                        <div class="step-progress mb-4">
                            <div class="step-item {{ $currentIdx >= 0 ? ($currentIdx == 0 ? 'active' : 'completed') : '' }}">
                                <div class="step-circle">
                                    <i class="bi {{ $currentIdx > 0 ? 'bi-check-lg' : 'bi-cart' }}"></i>
                                </div>
                                <div class="step-title">Received</div>
                            </div>
                            <div class="step-item {{ $currentIdx >= 1 ? ($currentIdx == 1 ? 'active' : 'completed') : '' }}">
                                <div class="step-circle">
                                    <i class="bi {{ $currentIdx > 1 ? 'bi-check-lg' : 'bi-arrow-repeat' }}"></i>
                                </div>
                                <div class="step-title">In Progress</div>
                            </div>
                            <div class="step-item {{ $currentIdx >= 2 ? ($currentIdx == 2 ? 'active' : 'completed') : '' }}">
                                <div class="step-circle">
                                    <i class="bi {{ $currentIdx > 2 ? 'bi-check-lg' : 'bi-box-seam' }}"></i>
                                </div>
                                <div class="step-title">Ready for Pickup</div>
                            </div>
                            <div class="step-item {{ $currentIdx >= 3 ? 'completed active' : '' }}">
                                <div class="step-circle">
                                    <i class="bi bi-check2-all"></i>
                                </div>
                                <div class="step-title">Claimed</div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger text-center p-3 my-3">
                            <i class="bi bi-x-octagon-fill fs-3 d-block mb-1"></i>
                            <strong>This order has been cancelled.</strong>
                            <div class="small">Please contact the shop if you have questions.</div>
                        </div>
                    @endif

                    @if($order->status === 'ready')
                        <div class="alert alert-warning border-warning shadow-sm text-center py-3">
                            <i class="bi bi-bell-fill fs-4 text-warning d-block mb-1"></i>
                            <h5 class="fw-bold mb-1">Your laundry is ready for pickup!</h5>
                            <p class="mb-0 small">Please bring your claim stub and present it to our cashier.</p>
                        </div>
                    @endif

                    <!-- Summary Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light-subtle rounded border">
                                <div class="text-muted small">Customer Name</div>
                                <div class="fw-bold fs-6">{{ $maskedName }}</div>
                                <small class="text-muted"><i class="bi bi-shield-lock me-1"></i>Name masked for privacy</small>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light-subtle rounded border">
                                <div class="text-muted small">Estimated Pickup Date</div>
                                <div class="fw-bold fs-6 text-primary">
                                    {{ $order->due_at ? $order->due_at->format('M d, Y - h:i A') : 'Upon notification' }}
                                </div>
                                <small class="text-muted">Target turnaround schedule</small>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <h6 class="fw-bold mb-2">Order Items & Weight</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm border align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Item / Service</th>
                                    <th class="text-center">Weight / Qty</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->description }}</td>
                                        <td class="text-center">{{ number_format($item->qty, 1) }}</td>
                                        <td class="text-end">₱{{ number_format($item->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-semibold">Grand Total:</td>
                                    <td class="text-end fw-bold">₱{{ number_format($order->total, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end text-muted">Amount Paid:</td>
                                    <td class="text-end text-success fw-semibold">₱{{ number_format($order->amount_paid, 2) }}</td>
                                </tr>
                                <tr class="fs-6">
                                    <td colspan="2" class="text-end fw-bold">Remaining Balance Due:</td>
                                    <td class="text-end fw-bold {{ $order->balance > 0 ? 'text-danger' : 'text-success' }}">
                                        ₱{{ number_format($order->balance, 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Shop Contact Info -->
                    <div class="p-3 bg-light-subtle border rounded">
                        <h6 class="fw-bold mb-1 text-primary"><i class="bi bi-shop me-1"></i> {{ $shop['name'] }}</h6>
                        <div class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i> {{ $shop['address'] }}</div>
                        <div class="text-muted small"><i class="bi bi-telephone me-1"></i> Contact: {{ $shop['phone'] }}</div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</main>

<footer class="tracker-footer border-top py-3 text-center text-muted small mt-auto">
    <div class="container">
        &copy; {{ date('Y') }} {{ $shop['name'] }} — Live Order Tracker
    </div>
</footer>

</body>
</html>
