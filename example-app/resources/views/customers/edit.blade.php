@extends('layouts.app')

@section('title', "Edit Customer: {$customer->name}")

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Customer</h3>
                <p class="text-muted mb-0">Update contact information and preferences.</p>
            </div>
            <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Cancel
            </a>
        </div>

        <article class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('customers.update', $customer) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Customer Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                            value="{{ old('name', $customer->name) }}" autocomplete="name" enterkeyhint="next" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Philippine Mobile Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                            value="{{ old('phone', $customer->phone) }}" autocomplete="tel" inputmode="tel" enterkeyhint="next" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Address / Barangay</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                            value="{{ old('address', $customer->address) }}" autocomplete="street-address" enterkeyhint="next">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">Customer Notes / Preferences</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes', $customer->notes) }}</textarea>
                    </div>

                    <div class="p-3 bg-light-subtle rounded border mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sms_consent" name="sms_consent" value="1" {{ old('sms_consent', $customer->sms_consent) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="sms_consent">
                                Customer SMS Consent (Data Privacy Act of 2012 / RA 10173)
                            </label>
                            <div class="text-muted small mt-1">
                                Unchecking this will prevent automatic SMS messages from being sent to this customer. View our <a href="{{ route('privacy') }}" target="_blank" class="text-decoration-underline">Privacy Policy</a>.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bi bi-check-lg me-1"></i> Update Changes
                        </button>
                    </div>
                </form>
            </div>
        </article>
    </div>
</div>
@endsection
