@extends('layouts.app')

@section('title', 'Shop & SMS Settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-sliders me-2 text-primary"></i>Shop & SMS Settings</h3>
                <p class="text-muted mb-0">Configure store information, thermal receipt footer, and cellular SMS gateway triggers.</p>
            </div>
            <a href="{{ route('settings.activity-logs') }}" class="btn btn-outline-secondary btn-sm text-nowrap flex-shrink-0">
                <i class="bi bi-clock-history me-1"></i> View Audit Logs
            </a>
        </div>

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf

            <!-- Shop Identity Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <span class="fw-bold"><i class="bi bi-shop me-1 text-primary"></i> 1. Shop Identity & Receipt Details</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="shop_name" class="form-label fw-semibold">Laundry Shop Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shop_name" name="shop_name" value="{{ old('shop_name', $settings['shop_name']) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="shop_address" class="form-label fw-semibold">Store Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shop_address" name="shop_address" value="{{ old('shop_address', $settings['shop_address']) }}" required>
                        </div>
                        <div class="col-md-5">
                            <label for="shop_phone" class="form-label fw-semibold">Store Contact Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shop_phone" name="shop_phone" value="{{ old('shop_phone', $settings['shop_phone']) }}" required>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="receipt_footer" class="form-label fw-semibold">Thermal Receipt Claim Stub Footer</label>
                        <textarea class="form-control" id="receipt_footer" name="receipt_footer" rows="4">{{ old('receipt_footer', $settings['receipt_footer']) }}</textarea>
                        <small class="text-muted">Printed at the bottom of the 58mm thermal receipt claim stub.</small>
                    </div>
                </div>
            </div>

            <!-- SMS Gateway Configuration Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <span class="fw-bold"><i class="bi bi-phone me-1 text-primary"></i> 2. SMS Gateway Configuration</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="sms_provider" class="form-label fw-semibold">SMS Provider Driver <span class="text-danger">*</span></label>
                        <select class="form-select" id="sms_provider" name="sms_provider" required>
                            <option value="simulator" {{ $settings['sms_provider'] === 'simulator' ? 'selected' : '' }}>
                                Simulator / Log Mode (Recommended for Thesis Defense & Testing - Zero Cost)
                            </option>
                            <option value="semaphore" {{ $settings['sms_provider'] === 'semaphore' ? 'selected' : '' }}>
                                Semaphore API (Philippine SMS Gateway)
                            </option>
                            <option value="textbee" {{ $settings['sms_provider'] === 'textbee' ? 'selected' : '' }}>
                                TextBee (Free Android SIM Gateway)
                            </option>
                        </select>
                        <small class="text-muted">In Simulator mode, all SMS dispatches succeed immediately and log to database without burning actual credits.</small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="sms_api_key" class="form-label fw-semibold">API Key / Auth Token</label>
                            <input type="password" class="form-control font-monospace" id="sms_api_key" name="sms_api_key" value="" autocomplete="new-password"
                                placeholder="{{ $settings['has_sms_api_key'] ? 'Saved (' . $settings['sms_api_key_masked'] . ') — leave blank to keep' : 'Enter provider API key' }}">
                            @if($settings['has_sms_api_key'])
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" id="clear_sms_api_key" name="clear_sms_api_key" value="1">
                                    <label class="form-check-label small text-muted" for="clear_sms_api_key">Clear saved API key</label>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label for="sms_sender_name" class="form-label fw-semibold">Approved Sender Name</label>
                            <input type="text" class="form-control" id="sms_sender_name" name="sms_sender_name" value="{{ old('sms_sender_name', $settings['sms_sender_name']) }}" placeholder="e.g. SEMAPHORE">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="sms_device_id" class="form-label fw-semibold">TextBee Device ID (if using TextBee)</label>
                        <input type="password" class="form-control font-monospace" id="sms_device_id" name="sms_device_id" value="" autocomplete="new-password"
                            placeholder="{{ $settings['has_sms_device_id'] ? 'Saved (' . $settings['sms_device_id_masked'] . ') — leave blank to keep' : 'e.g. 64a8b...' }}">
                        @if($settings['has_sms_device_id'])
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" id="clear_sms_device_id" name="clear_sms_device_id" value="1">
                                <label class="form-check-label small text-muted" for="clear_sms_device_id">Clear saved Device ID</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- SMS Triggers Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <span class="fw-bold"><i class="bi bi-bell me-1 text-primary"></i> 3. Automatic SMS Triggers</span>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-3">Choose which status events trigger an automatic SMS to the customer (costs 1 credit per message):</p>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="trigReceived" name="sms_triggers[received]" value="1"
                            {{ !empty($settings['sms_triggers']['received']) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="trigReceived">
                            Order Received (Recommended — confirms weight, total, and provides public tracking link)
                        </label>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="trigProgress" name="sms_triggers[in_progress]" value="1"
                            {{ !empty($settings['sms_triggers']['in_progress']) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="trigProgress">
                            In Progress (Optional — notifies customer wash cycle has started)
                        </label>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="trigReady" name="sms_triggers[ready]" value="1"
                            {{ !empty($settings['sms_triggers']['ready']) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="trigReady">
                            Ready for Pickup (Most Important — alerts customer to claim and reminds of balance due)
                        </label>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="trigClaimed" name="sms_triggers[claimed]" value="1"
                            {{ !empty($settings['sms_triggers']['claimed']) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="trigClaimed">
                            Claimed / Completed (Thank you message)
                        </label>
                    </div>

                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="trigCancelled" name="sms_triggers[cancelled]" value="1"
                            {{ !empty($settings['sms_triggers']['cancelled']) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="trigCancelled">
                            Cancelled (Notifies customer if order is cancelled)
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-4">
                <button type="submit" class="btn btn-primary btn-lg fw-bold px-4 shadow-sm">
                    <i class="bi bi-save me-1"></i> Save Configuration
                </button>
            </div>
        </form>

        <!-- Test SMS Gateway Card -->
        <article class="card shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <span class="fw-bold"><i class="bi bi-send-check me-1 text-primary"></i> 4. Test SMS Gateway Dispatch</span>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small mb-3">
                    Verify that your configured SMS provider driver (<strong>{{ strtoupper($settings['sms_provider']) }}</strong>) is sending cellular SMS text messages properly.
                </p>
                <form action="{{ route('settings.sms-test') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="test_phone" class="form-label fw-semibold small">Recipient Mobile Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="test_phone" id="test_phone" class="form-control" placeholder="e.g. 09171234567 or +639171234567" required>
                        </div>
                        <div class="col-md-5">
                            <label for="test_message" class="form-label fw-semibold small">Test Message (Optional)</label>
                            <input type="text" name="test_message" id="test_message" class="form-control" placeholder="Leave blank for automatic test notification">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100 fw-semibold" style="min-height: 48px;">
                                <i class="bi bi-send me-1"></i> Send Test SMS
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </article>

        <!-- Danger Zone / Data Management Card -->
        <div class="card shadow-sm border-danger border-1 mb-5">
            <div class="card-header bg-danger text-white d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <span class="fw-bold">Danger Zone: Database Records & Purge</span>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small mb-4">
                    Permanently delete or wipe specific categories of records. This action is irreversible and intended for resetting testing data or purging historical records.
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-dark"><i class="bi bi-receipt text-danger me-1"></i> Clear All Orders & Payments</h6>
                                <p class="text-muted small mb-3">Deletes all laundry orders, line items, payment records, and status histories.</p>
                            </div>
                            <form action="{{ route('settings.purge') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete ALL orders and payments? This cannot be undone.');">
                                @csrf
                                <input type="hidden" name="purge_type" value="orders">
                                <input type="hidden" name="confirmation" value="CONFIRM">
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                                    <i class="bi bi-trash me-1"></i> Clear Orders & Payments
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-dark"><i class="bi bi-people text-danger me-1"></i> Clear All Customers & Orders</h6>
                                <p class="text-muted small mb-3">Deletes all customer records along with all their linked laundry orders.</p>
                            </div>
                            <form action="{{ route('settings.purge') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete ALL customer records?');">
                                @csrf
                                <input type="hidden" name="purge_type" value="customers">
                                <input type="hidden" name="confirmation" value="CONFIRM">
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                                    <i class="bi bi-trash me-1"></i> Clear All Customers
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-dark"><i class="bi bi-chat-dots text-danger me-1"></i> Clear All SMS & Activity Logs</h6>
                                <p class="text-muted small mb-3">Clears all SMS notifications history and user activity audit logs.</p>
                            </div>
                            <form action="{{ route('settings.purge') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear all logs?');">
                                @csrf
                                <input type="hidden" name="purge_type" value="logs">
                                <input type="hidden" name="confirmation" value="CONFIRM">
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                                    <i class="bi bi-trash me-1"></i> Clear All Logs
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border border-danger rounded bg-danger-subtle h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-danger"><i class="bi bi-radioactive me-1"></i> Wipe Everything (Reset All Data)</h6>
                                <p class="text-danger small mb-3">Wipes all orders, customers, payments, and logs. Leaves only admin accounts and services intact.</p>
                            </div>
                            <form action="{{ route('settings.purge') }}" method="POST" onsubmit="return prompt('Type DELETE to wipe all transactions, orders, and customer records:') === 'DELETE';">
                                @csrf
                                <input type="hidden" name="purge_type" value="all">
                                <input type="hidden" name="confirmation" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold">
                                    <i class="bi bi-trash3-fill me-1"></i> Wipe All Transaction Data
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

