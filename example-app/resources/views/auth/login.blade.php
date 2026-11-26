@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
@include('partials.washer-rain')

<div class="row justify-content-center align-items-center position-relative" style="min-height: 75vh; z-index: 1;">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <h1 class="display-5 mb-1" style="font-weight: 900; letter-spacing: -0.03em;">{{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</h1>
            <p class="text-muted small">Laundry Shop Management & Order Tracking Portal</p>
        </div>

        <article class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 text-center">Staff & Owner Sign In</h5>

                <!-- Sign-in form (forms/autofill-sign-in-form.md) -->
                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', 'admin@laundry.test') }}"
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
                            <label for="password" class="form-label mb-0">Password <span class="text-danger">*</span></label>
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
                                   value="password"
                                   required
                                   autocomplete="current-password"
                                   enterkeyhint="done">
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">Remember my session</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top text-center">
                    <p class="text-muted small mb-2">Customer tracking a laundry order?</p>
                    <a href="{{ route('track.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-search me-1"></i> Public Order Tracker
                    </a>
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
    });
</script>
@endpush
