@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-shield-check me-2 text-primary"></i>Privacy Policy</h2>
                <p class="text-muted mb-0">Data Privacy Act of 2012 (Republic Act No. 10173) Compliance Notice</p>
            </div>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>

        <article class="card shadow-sm">
            <div class="card-body p-4 p-md-5">
                <p class="text-muted small mb-4">
                    Effective Date: {{ date('F Y') }} &bull;
                    <strong>{{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</strong>
                </p>

                <h5 class="fw-bold mb-2">1. Information We Collect</h5>
                <p class="text-muted mb-3">
                    When you avail of our laundry services, we collect only the information necessary to process your orders and communicate status updates:
                </p>
                <ul class="text-muted mb-4">
                    <li><strong>Customer Profile:</strong> Full name, Philippine mobile phone number, and optional address/barangay (for delivery or identification).</li>
                    <li><strong>Order &amp; Payment Details:</strong> Laundry weights, selected services, special washing instructions, payment amounts, and claim status history.</li>
                    <li><strong>SMS Consent Record:</strong> Your opt-in/opt-out preference for receiving SMS notifications and the timestamp of your consent.</li>
                </ul>

                <h5 class="fw-bold mb-2">2. Purpose of Processing</h5>
                <p class="text-muted mb-4">
                    Your personal data is used solely for laundry order intake, accurate billing, claim verification (including QR claim stub tracking), payment recording, and sending automated SMS notifications when your order status changes (e.g., <em>Received</em> or <em>Ready for Pickup</em>).
                </p>

                <h5 class="fw-bold mb-2">3. SMS Text Notification Consent</h5>
                <p class="text-muted mb-4">
                    SMS updates are sent only to customers who have given explicit SMS consent. You may withdraw your SMS consent or update your preferences at any time by informing our shop staff at the counter; unchecking SMS consent immediately stops automated SMS alerts while still allowing you to check your order status via the Public Order Tracker.
                </p>

                <h5 class="fw-bold mb-2">4. Data Protection &amp; Retention</h5>
                <p class="text-muted mb-4">
                    Access to customer and order records is restricted to authorized shop owners and staff through role-based authentication, encrypted transport (HTTPS/TLS), and database Row-Level Security (RLS). Public order tracking links expose only order status and billing summary without exposing your full personal profile. Records are retained only as long as necessary for shop operations and accounting.
                </p>

                <h5 class="fw-bold mb-2">5. Your Rights Under RA 10173</h5>
                <p class="text-muted mb-0">
                    Under the Philippine Data Privacy Act of 2012, you have the right to be informed, access your personal data, request correction of inaccurate records, object to SMS notifications, and request deletion of your profile when no longer needed for active transactions. Contact us at
                    <strong>{{ \App\Models\Setting::get('shop_phone', 'the shop counter') }}</strong>
                    ({{ \App\Models\Setting::get('shop_address', '') }}).
                </p>
            </div>
        </article>
    </div>
</div>
@endsection
