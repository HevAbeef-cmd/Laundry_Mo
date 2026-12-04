@extends('layouts.app')

@section('title', 'Sign In')

@push('styles')
<style>
    .login-shell {
        min-height: calc(100vh - 90px);
        position: relative;
        z-index: 1;
    }

    .login-card {
        border: 1px solid var(--border-subtle);
        border-radius: 1.15rem;
        overflow: hidden;
        background-color: var(--bg-surface);
        box-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.16), 0 4px 16px -4px rgba(0, 0, 0, 0.08);
        backdrop-filter: blur(8px);
    }

    .login-brand-panel {
        background-color: var(--brand-primary);
        color: var(--brand-primary-text);
        position: relative;
        overflow: hidden;
    }

    .login-brand-panel h1,
    .login-brand-panel .h2 {
        color: var(--brand-primary-text) !important;
    }

    .login-washer-photo {
        position: absolute;
        right: -28px;
        bottom: -22px;
        width: 230px;
        height: auto;
        opacity: 0.42;
        pointer-events: none;
        user-select: none;
        filter: drop-shadow(0 0 26px rgba(255, 255, 255, 0.15));
        transition: transform 0.4s ease, opacity 0.3s ease;
    }

    .login-card:hover .login-washer-photo {
        opacity: 0.55;
        transform: scale(1.03);
    }

    @media (max-width: 767.98px) {
        .login-shell {
            min-height: auto;
        }
        .login-washer-photo {
            width: 115px;
            right: -12px;
            bottom: -14px;
            opacity: 0.3;
        }
    }

    .login-brand-icon {
        width: 52px;
        height: 52px;
        border-radius: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(128, 128, 128, 0.35);
        background: rgba(128, 128, 128, 0.14);
    }

    .login-feature-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .login-feature-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        border-radius: 0.55rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(128, 128, 128, 0.18);
        border: 1px solid rgba(128, 128, 128, 0.28);
    }

    .login-form-panel .input-group-text {
        background-color: var(--bg-surface-elevated);
        border-color: var(--border-subtle);
        color: var(--text-muted);
    }

    .login-form-panel .form-control {
        border-color: var(--border-subtle);
        padding-top: 0.62rem;
        padding-bottom: 0.62rem;
    }

    .login-form-panel .form-control:focus {
        border-color: var(--text-main);
        box-shadow: 0 0 0 0.2rem rgba(128, 128, 128, 0.18);
    }
</style>
@endpush

@section('content')
@include('partials.washer-rain')

<div class="row justify-content-center align-items-center login-shell py-4">
    <div class="col-12 col-md-10 col-lg-9 col-xl-8">
        <article class="card login-card">
            <div class="row g-0">
                <!-- Left Brand Showcase Panel -->
                <div class="col-md-5 login-brand-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <img src="{{ asset('images/washing-machine.png') }}" alt="" class="login-washer-photo" aria-hidden="true">
                    <div class="position-relative" style="z-index: 1;">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="login-brand-icon">
                                <i class="bi bi-droplet-half fs-4"></i>
                            </div>
                            <span class="small text-uppercase fw-semibold opacity-75" style="letter-spacing: 0.08em;">Operations Portal</span>
                        </div>

                        <h1 class="h2 mb-2" style="font-weight: 900; letter-spacing: -0.03em;">
                            {{ \App\Models\Setting::get('shop_name', 'Laundry man') }}
                        </h1>
                        <p class="small opacity-75 mb-4" style="line-height: 1.55;">
                            Streamlined laundry intake, automated weight-based pricing, QR claim stubs, and real-time SMS updates.
                        </p>

                        <div class="d-none d-md-flex flex-column gap-3 mt-4">
                            <div class="login-feature-item">
                                <span class="login-feature-icon"><i class="bi bi-calculator"></i></span>
                                <div>
                                    <div class="fw-semibold small">Automatic Price Engine</div>
                                    <div class="small opacity-75" style="font-size: 0.78rem;">Weight, excess kg, surcharges &amp; discounts computed instantly.</div>
                                </div>
                            </div>
                            <div class="login-feature-item">
                                <span class="login-feature-icon"><i class="bi bi-qr-code-scan"></i></span>
                                <div>
                                    <div class="fw-semibold small">QR Claim Stub &amp; Tracker</div>
                                    <div class="small opacity-75" style="font-size: 0.78rem;">Customers scan receipts to check live wash status anytime.</div>
                                </div>
                            </div>
                            <div class="login-feature-item">
                                <span class="login-feature-icon"><i class="bi bi-chat-dots"></i></span>
                                <div>
                                    <div class="fw-semibold small">Automated SMS Alerts</div>
                                    <div class="small opacity-75" style="font-size: 0.78rem;">Instant notifications when orders are received or ready.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-none d-md-block position-relative" style="z-index: 1;">
                        <div class="small opacity-75" style="font-size: 0.78rem;">
                            <i class="bi bi-shield-lock me-1"></i> Authorized Shop Owner &amp; Staff Access Only
                        </div>
                    </div>
                </div>

                <!-- Right Sign-In Form Panel -->
                <div class="col-md-7 login-form-panel p-4 p-lg-5 bg-surface">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h2 class="h4 fw-bold mb-1">Welcome back</h2>
                            <p class="text-muted small mb-0">Sign in to manage orders, customers, and daily sales.</p>
                        </div>
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary border-0"
                                id="loginThemeToggle"
                                title="Switch Light / Dark Theme"
                                aria-label="Switch Light or Dark Theme">
                            <i class="bi bi-sun-fill" id="themeIcon"></i>
                        </button>
                    </div>

                    <!-- Sign-in form (forms/autofill-sign-in-form.md) -->
                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email address"
                                       required
                                       autocomplete="username"
                                       autocorrect="off"
                                       autocapitalize="none"
                                       spellcheck="false"
                                       enterkeyhint="next"
                                       autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold mb-0">Password <span class="text-danger">*</span></label>
                                <button type="button"
                                        id="togglePasswordBtn"
                                        class="btn btn-sm btn-link text-decoration-none p-0 text-muted"
                                        aria-pressed="false"
                                        aria-label="Show password in plain text">
                                    <i class="bi bi-eye me-1" id="togglePasswordIcon"></i> <span id="togglePasswordText">Show</span>
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Enter your password"
                                       required
                                       autocomplete="current-password"
                                       enterkeyhint="done">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check mb-0">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">Remember my session</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top text-center">
                        <p class="text-muted small mb-2">Customer checking a laundry order?</p>
                        <a href="{{ route('track.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-qr-code-scan me-1"></i> Open Public Order Tracker
                        </a>
                        <div class="mt-3">
                            <a href="{{ route('privacy') }}" class="small text-muted text-decoration-underline">
                                <i class="bi bi-shield-check me-1"></i>Privacy Policy (RA 10173)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Password unmasking toggle (forms/autofill-sign-in-form.md)
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');
        const toggleText = document.getElementById('togglePasswordText');

        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', function() {
                const isShowing = passInput.type === 'text';
                passInput.type = isShowing ? 'password' : 'text';
                this.setAttribute('aria-pressed', (!isShowing).toString());
                toggleIcon.className = isShowing ? 'bi bi-eye me-1' : 'bi bi-eye-slash me-1';
                toggleText.textContent = isShowing ? 'Show' : 'Hide';
            });
        }

        const themeBtn = document.getElementById('loginThemeToggle');
        if (themeBtn && typeof setAppTheme === 'function') {
            themeBtn.addEventListener('click', function() {
                const current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                setAppTheme(current === 'dark' ? 'light' : 'dark');
            });
        }
    });
</script>
@endpush
