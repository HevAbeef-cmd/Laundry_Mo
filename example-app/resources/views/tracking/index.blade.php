<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>Track Your Laundry Order - {{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</title>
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
            --brand-primary-hover: light-dark(#27272a, #e4e4e7);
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
        .tracker-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
        }
        .text-muted {
            color: var(--text-muted) !important;
        }
        .text-primary {
            color: var(--text-main) !important;
        }
        .bg-primary-subtle {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-main) !important;
        }
        .border-top, .border-bottom {
            border-color: var(--border-color) !important;
        }
        .form-control, .input-group-text {
            background-color: var(--bg-surface);
            color: var(--text-main);
            border-color: var(--border-strong);
        }
        .input-group-text {
            background-color: var(--bg-surface-elevated);
            color: var(--text-muted);
        }
        .form-control:focus {
            background-color: var(--bg-surface);
            color: var(--text-main);
            border-color: var(--accent-hint);
            box-shadow: 0 0 0 3px color-mix(in oklab, var(--accent-hint) 20%, transparent);
        }
        .btn-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--brand-primary-text);
        }
        .btn-primary:hover, .btn-primary:focus-visible {
            background-color: var(--brand-primary-hover);
            border-color: var(--brand-primary-hover);
            color: var(--brand-primary-text);
        }
        .btn-outline-primary {
            border-color: var(--border-strong);
            color: var(--text-main);
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus-visible {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--brand-primary-text);
        }
        input, select {
            font-size: max(1rem, 1em);
            min-height: 48px;
        }
        h4 {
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
            <span>{{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</span>
        </a>
    </div>
</nav>

<main class="container my-auto py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <article class="card tracker-card p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex p-3 mb-3">
                        <i class="bi bi-search fs-2"></i>
                    </div>
                    <h4 class="fw-bold">Track Your Laundry Order</h4>
                    <p class="text-muted small">Enter your Claim Stub Order Number and the last 4 digits of your registered mobile number.</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger py-2 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    </div>
                @endif

                <search>
                    <form action="{{ route('track.lookup') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="order_no" class="form-label fw-semibold">Order Number (from Claim Stub)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-receipt"></i></span>
                                <input type="text" class="form-control font-monospace" id="order_no" name="order_no"
                                    placeholder="e.g. LDR-2026-000001" value="{{ old('order_no') }}" autocomplete="off" enterkeyhint="next" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="phone_last4" class="form-label fw-semibold">Last 4 Digits of Your Phone</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" class="form-control font-monospace"
                                    id="phone_last4" name="phone_last4" placeholder="e.g. 4567" value="{{ old('phone_last4') }}" enterkeyhint="go" required>
                            </div>
                            <small class="text-muted">Used for privacy verification (prevents unauthorized tracking).</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" style="min-height: 48px;">
                            <i class="bi bi-search me-1"></i> Check Order Status
                        </button>
                    </form>
                </search>

                <div class="mt-4 pt-3 border-top text-center text-muted small">
                    <p class="mb-1"><i class="bi bi-shield-check text-success me-1"></i> RA 10173 Data Privacy Compliant</p>
                    <span>Personal information is masked for your protection.</span>
                </div>
            </article>
        </div>
    </div>
</main>

<footer class="tracker-footer border-top py-3 text-center text-muted small mt-auto">
    <div class="container">
        &copy; {{ date('Y') }} {{ \App\Models\Setting::get('shop_name', 'Laundry man') }} — Customer Order Portal
    </div>
</footer>

</body>
</html>
