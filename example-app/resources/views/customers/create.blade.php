@extends('layouts.app')

@section('title', 'Register Customer')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-person-plus me-2 text-primary"></i>Register Customer</h3>
                <p class="text-muted mb-0">Add a new customer to the laundry shop records.</p>
            </div>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Customers
            </a>
        </div>

        <article class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Customer Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                            value="{{ old('name') }}" placeholder="e.g. Juan Dela Cruz" autocomplete="name" enterkeyhint="next" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Philippine Mobile Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                            value="{{ old('phone') }}" placeholder="09171234567 or +639171234567" autocomplete="tel" inputmode="tel" enterkeyhint="next" required>
                        <small class="text-muted">SMS notifications for order received and ready for pickup will be sent here.</small>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Address / Barangay</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                            value="{{ old('address') }}" placeholder="e.g. 123 Rizal St, Poblacion" autocomplete="street-address" enterkeyhint="next">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">Customer Notes / Preferences</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2"
                            placeholder="e.g. Prefers hypoallergenic detergent, separate colors...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="p-3 bg-light-subtle rounded border mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sms_consent" name="sms_consent" value="1" {{ old('sms_consent', '1') ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="sms_consent">
                                Customer SMS Consent (Data Privacy Act of 2012 / RA 10173)
                            </label>
                            <div class="text-muted small mt-1">
                                Customer agrees to receive cellular SMS text updates regarding their laundry order intake, progress, and pickup availability in accordance with our <a href="{{ route('privacy') }}" target="_blank" class="text-decoration-underline">Privacy Policy</a>.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="redirect_to" value="customers.index" class="btn btn-primary flex-grow-1 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i> Save Customer
                        </button>
                        <button type="submit" name="redirect_to" value="orders.create" class="btn btn-outline-primary fw-semibold">
                            <i class="bi bi-cart-plus me-1"></i> Save & Create Order
                        </button>
                    </div>
                </form>
            </div>
        </article>
    </div>
</div>
@endsection
