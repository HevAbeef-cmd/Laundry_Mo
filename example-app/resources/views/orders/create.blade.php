@extends('layouts.app')

@section('title', 'New Laundry Order')

@push('styles')
<style>
    @media (min-width: 768px) {
        .services-table-wrap {
            overflow: visible;
        }
    }
    @media (max-width: 767.98px) {
        .services-table-wrap {
            overflow: visible;
        }
        #servicesTable,
        #servicesTable tbody {
            display: block;
            width: 100%;
        }
        #servicesTable thead {
            display: none;
        }
        #servicesTable tbody tr {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.5rem;
            padding: 0.75rem 0;
            border: 0;
            border-bottom: 1px solid var(--border-subtle);
            border-radius: 0;
            margin-bottom: 0;
            background-color: transparent;
        }
        #servicesTable tbody tr:last-child {
            border-bottom: 0;
        }
        #servicesTable tbody td {
            display: block;
            border: 0 !important;
            padding: 0 !important;
        }
        #servicesTable tbody td:first-child {
            grid-column: 1 / -1;
        }
        #servicesTable tbody td:nth-child(2) {
            width: 145px;
        }
        #servicesTable tbody td:nth-child(3) {
            align-self: center;
            font-size: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-cart-plus me-2 text-primary"></i>New Laundry Order</h2>
        <p class="text-muted mb-0">Encode laundry scale weights or piece counts with automatic server-verified pricing.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="startSystemTutorial()">
            <i class="bi bi-question-circle me-1"></i> Tutorial
        </button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Orders
        </a>
    </div>
</div>

<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
    @csrf

    <div class="row g-3 g-lg-4">
        <!-- Customer Selection Card -->
        <div class="col-lg-5">
                    <article class="card shadow-sm h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-bold"><i class="bi bi-person-check me-1 text-primary"></i> 1. Customer Selection</span>
                            <!-- Open Native HTML5 Dialog (ui-components/dialog.md) -->
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnOpenNewCustomerModal">
                                <i class="bi bi-person-plus-fill me-1"></i> Register New
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Search Element (forms/forms.md) -->
                            <search class="mb-3 position-relative">
                                <label for="customerSearch" class="form-label">Search Customer (Name or Phone)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="search"
                                           id="customerSearch"
                                           class="form-control"
                                           placeholder="Type name or phone (e.g. 0917)..."
                                           autocomplete="off"
                                           enterkeyhint="search">
                                </div>
                                <div id="customerSearchResults" class="list-group mt-1 shadow position-absolute w-100" style="display: none; max-height: 240px; overflow-y: auto; z-index: 1050; background: var(--bg-surface, #fff); border: 1px solid var(--border-color, #dee2e6); border-radius: 0.375rem;"></div>
                            </search>

                            <input type="hidden" name="customer_id" id="selectedCustomerId" value="{{ $selectedCustomer->id ?? old('customer_id') }}" required>

                            <div id="selectedCustomerDisplay" class="border rounded p-3 {{ ($selectedCustomer || old('customer_id')) ? 'bg-surface-elevated' : 'd-none' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-bold text-primary fs-6" id="dispName">{{ $selectedCustomer->name ?? '' }}</div>
                                        <div class="text-muted small" id="dispPhone"><i class="bi bi-telephone me-1"></i>{{ $selectedCustomer->phone ?? '' }}</div>
                                        <div class="text-muted small" id="dispAddress"><i class="bi bi-geo-alt me-1"></i>{{ $selectedCustomer->address ?? 'No address provided' }}</div>
                                        <div class="mt-2">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle" id="dispSmsBadge">
                                                <i class="bi bi-chat-check-fill me-1"></i> SMS Updates Active
                                            </span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger btn-sm" id="btnChangeCustomer" title="Clear selection">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>

                            <div id="noCustomerWarning" class="alert alert-warning py-2 small mb-0 {{ ($selectedCustomer || old('customer_id')) ? 'd-none' : '' }}">
                                <i class="bi bi-exclamation-circle me-1"></i> Please search and select an existing customer or click <strong>Register New</strong>.
                            </div>

                            <hr class="my-4">

                            <!-- Fulfillment Option: Pick Up or Delivery -->
                            <div class="mb-3">
                                <label class="form-label">Fulfillment Method</label>
                                <div class="btn-group w-100" role="group" aria-label="Fulfillment Method">
                                    <input type="radio" class="btn-check" name="fulfillment_type" id="fulfillPickup" value="pickup" autocomplete="off" {{ old('fulfillment_type', 'pickup') === 'pickup' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="fulfillPickup">
                                        <i class="bi bi-bag-check me-1"></i> Pick Up
                                    </label>

                                    <input type="radio" class="btn-check" name="fulfillment_type" id="fulfillDelivery" value="delivery" autocomplete="off" {{ old('fulfillment_type') === 'delivery' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="fulfillDelivery">
                                        <i class="bi bi-truck me-1"></i> Delivery
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3 {{ old('fulfillment_type') === 'delivery' ? '' : 'd-none' }}" id="deliveryAddressGroup">
                                <label for="delivery_address" class="form-label">Delivery Address</label>
                                <input type="text" class="form-control" id="delivery_address" name="delivery_address" value="{{ old('delivery_address', $selectedCustomer->address ?? '') }}" placeholder="Enter delivery address...">
                            </div>

                            <!-- Pickup Due Date & Notes -->
                            @php
                                $defaultDueAt = old('due_at')
                                    ? \Carbon\Carbon::parse(old('due_at'))
                                    : now();
                            @endphp
                            <div class="mb-3">
                                <label for="dueDate" class="form-label">Target Pickup Schedule</label>
                                <div class="row g-2" id="dueScheduleGroup">
                                    <div class="col-7 col-sm-6">
                                        <input type="date" class="form-control" id="dueDate" value="{{ $defaultDueAt->format('Y-m-d') }}" aria-label="Pickup date">
                                    </div>
                                    <div class="col-5 col-sm-6">
                                        <input type="text" class="form-control" id="dueTime" value="{{ $defaultDueAt->format('h:i A') }}" placeholder="e.g. 05:00 PM" autocomplete="off" aria-label="Pickup time">
                                    </div>
                                </div>
                                <input type="hidden" id="due_at" name="due_at" value="{{ $defaultDueAt->format('Y-m-d\TH:i') }}">
                                <small class="text-muted">Pick a date and type the time (e.g. 2:30 PM or 14:30).</small>
                            </div>

                            <div class="mb-0">
                                <label for="notes" class="form-label">Special Customer Instructions</label>
                                <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="e.g. Separate whites, gentle spin, fabric conditioner...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Services & Pricing Engine Calculator -->
                <div class="col-lg-7">
                    <article class="card shadow-sm">
                        <div class="card-header">
                            <span class="fw-bold"><i class="bi bi-calculator me-1 text-primary"></i> 2. Services, Weights & Items</span>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-3">Input scale weight in kilograms or piece quantities for each service:</p>

                            <div class="table-responsive services-table-wrap mb-3">
                                <table class="table table-bordered align-middle mb-0" id="servicesTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Service / Rates</th>
                                            <th style="width: 130px;">Weight / Qty</th>
                                            <th class="text-end" style="width: 140px;">Subtotal (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($services as $idx => $s)
                                            <tr data-service-id="{{ $s->id }}"
                                                data-pricing-type="{{ $s->pricing_type }}"
                                                data-base-price="{{ $s->base_price }}"
                                                data-min-qty="{{ $s->min_qty }}"
                                                data-excess-rate="{{ $s->excess_rate }}"
                                                data-rate="{{ $s->rate }}">
                                                <td>
                                                    <div class="fw-semibold">{{ $s->name }}</div>
                                                    <small class="text-muted">
                                                        @if($s->pricing_type === 'base_plus_excess')
                                                            ₱{{ number_format($s->base_price, 2) }} up to {{ $s->min_qty }}kg (Excess: ₱{{ number_format($s->excess_rate, 2) }}/kg)
                                                        @elseif($s->pricing_type === 'per_kg_with_min')
                                                            ₱{{ number_format($s->rate, 2) }}/kg (Min: {{ $s->min_qty }}kg)
                                                        @elseif($s->pricing_type === 'per_piece')
                                                            ₱{{ number_format($s->rate, 2) }} per piece
                                                        @elseif($s->pricing_type === 'fixed_per_load')
                                                            ₱{{ number_format($s->rate, 2) }} per load
                                                        @else
                                                            ₱{{ number_format($s->rate, 2) }} per item
                                                        @endif
                                                        @if($s->includes_supplies)
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle ms-1">Supplies Included</span>
                                                        @endif
                                                    </small>
                                                    <input type="hidden" name="items[{{ $idx }}][service_id]" value="{{ $s->id }}">
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" step="0.01" min="0"
                                                            name="items[{{ $idx }}][qty]"
                                                            class="form-control item-qty text-center"
                                                            placeholder="0"
                                                            value="{{ old("items.{$idx}.qty", '') }}">
                                                        <span class="input-group-text">{{ $s->unit_label }}</span>
                                                    </div>
                                                </td>
                                                <td class="text-end fw-bold line-total">₱0.00</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Surcharges & Discounts Card -->
                            <div class="bg-surface-elevated p-3 rounded mt-3 border">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="expressType" class="form-label small">Express Rush Surcharge</label>
                                        <select name="express_type" id="expressType" class="form-select form-select-sm mb-1">
                                            <option value="none" selected>Standard (No Surcharge)</option>
                                            <option value="percent">Express Rush (+20%)</option>
                                            <option value="fixed">Custom Fixed Surcharge (₱)</option>
                                        </select>
                                        <input type="number" step="0.01" min="0" name="express_value" id="expressValue" class="form-control form-control-sm d-none" placeholder="Enter fee" value="0">
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="discountType" class="form-label small">Discount (Senior/PWD/Promo)</label>
                                        <select name="discount_type" id="discountType" class="form-select form-select-sm mb-1">
                                            <option value="none" selected>No Discount</option>
                                            <option value="percent">Senior Citizen / PWD (20%)</option>
                                            <option value="fixed">Custom Fixed Discount (₱)</option>
                                        </select>
                                        <input type="number" step="0.01" min="0" name="discount_value" id="discountValue" class="form-control form-control-sm d-none mb-1" placeholder="Discount value" value="0">
                                        <input type="text" name="discount_reason" id="discountReason" class="form-control form-control-sm d-none" placeholder="Reason (e.g. Senior ID #1234)">
                                    </div>
                                </div>
                            </div>

                            <!-- Calculation Summary -->
                            <div class="border rounded p-3 mt-3 bg-surface">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Total Scale Weight:</span>
                                    <span class="fw-semibold" id="summaryWeight">0.00 kg</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Services Subtotal:</span>
                                    <span class="fw-semibold" id="summarySubtotal">₱0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1" id="rowExpress" style="display: none;">
                                    <span class="text-muted">Express Fee:</span>
                                    <span class="text-primary fw-semibold" id="summaryExpress">+₱0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1" id="rowDiscount" style="display: none;">
                                    <span class="text-muted">Discount Applied:</span>
                                    <span class="text-danger fw-semibold" id="summaryDiscount">-₱0.00</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fs-5 fw-bold">TOTAL CHARGE:</span>
                                    <span class="fs-4 fw-bold text-primary" id="summaryGrandTotal">₱0.00</span>
                                </div>

                                <div class="row g-2 pt-2 border-top">
                                    <div class="col-sm-6">
                                        <label for="initialPayment" class="form-label small">Initial Downpayment (Optional)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" step="0.01" min="0" class="form-control" id="initialPayment" name="initial_payment" placeholder="0.00">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="paymentMethod" class="form-label small">Payment Method</label>
                                        <select class="form-select form-select-sm" id="paymentMethod" name="payment_method">
                                            <option value="cash" selected>Cash</option>
                                            <option value="gcash">GCash</option>
                                            <option value="maya">Maya</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <div class="d-flex justify-content-between small">
                                            <span class="text-muted">Balance Due on Pickup:</span>
                                            <span class="fw-bold text-danger" id="summaryRemainingBalance">₱0.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm" id="btnSubmitOrder">
                                    <i class="bi bi-printer-fill me-2"></i> Create Order & Print Thermal Receipt
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </form>

<!-- Native HTML5 <dialog> for Registering New Customer (ui-components/dialog.md) -->
<dialog id="newCustomerDialog" aria-labelledby="dialogCustomerTitle" closedby="any">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
        <h4 class="h5 fw-bold mb-0 text-primary" id="dialogCustomerTitle">
            <i class="bi bi-person-plus me-1"></i> Register New Customer
        </h4>
        <button type="button" class="btn-close" onclick="document.getElementById('newCustomerDialog').close()" aria-label="Close dialog"></button>
    </div>

    <div id="dialogCustomerError" class="alert alert-danger py-2 small d-none" role="alert"></div>

    <form method="dialog" id="dialogCustomerForm">
        <div class="mb-3">
            <label for="mCustName" class="form-label">Full Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="mCustName" autocomplete="name" required placeholder="e.g. Juan Dela Cruz" autofocus>
        </div>

        <div class="mb-3">
            <label for="mCustPhone" class="form-label">Philippine Mobile Number <span class="text-danger">*</span></label>
            <input type="tel" class="form-control" id="mCustPhone" autocomplete="tel" inputmode="tel" required placeholder="e.g. 09171234567">
            <small class="text-muted">SMS notification alerts will be sent to this number.</small>
        </div>

        <div class="mb-3">
            <label for="mCustAddress" class="form-label">Address / Barangay</label>
            <input type="text" class="form-control" id="mCustAddress" autocomplete="street-address" placeholder="e.g. 123 Rizal St, Poblacion">
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="mCustSmsConsent" checked>
            <label class="form-check-label small" for="mCustSmsConsent">
                Customer consents to SMS order updates (<a href="{{ route('privacy') }}" target="_blank" class="text-decoration-underline">Privacy Policy &amp; RA 10173</a>).
            </label>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('newCustomerDialog').close()">Cancel</button>
            <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnSaveModalCustomer">
                <i class="bi bi-check-lg me-1"></i> Register & Select
            </button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Native Dialog controls (ui-components/dialog.md)
    const custDialog = document.getElementById('newCustomerDialog');
    const btnOpenDialog = document.getElementById('btnOpenNewCustomerModal');

    btnOpenDialog.addEventListener('click', () => {
        custDialog.showModal();
    });

    // Close on click-outside (light-dismiss fallback)
    custDialog.addEventListener('click', (e) => {
        const rect = custDialog.getBoundingClientRect();
        if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) {
            custDialog.close();
        }
    });

    // Pricing Calculator Implementation exactly mirroring Section 7
    function recalculate() {
        let subtotal = 0.00;
        let totalWeight = 0.00;

        document.querySelectorAll('#servicesTable tbody tr').forEach(function (row) {
            const pricingType = row.dataset.pricingType;
            const basePrice = parseFloat(row.dataset.basePrice) || 0;
            const minQty = parseFloat(row.dataset.minQty) || 0;
            const excessRate = parseFloat(row.dataset.excessRate) || 0;
            const rate = parseFloat(row.dataset.rate) || 0;

            const qtyInput = row.querySelector('.item-qty');
            const qty = parseFloat(qtyInput.value) || 0;
            const lineTotalEl = row.querySelector('.line-total');

            let lineAmount = 0.00;

            if (qty > 0) {
                switch (pricingType) {
                    case 'base_plus_excess':
                        totalWeight += qty;
                        if (qty <= minQty) {
                            lineAmount = basePrice;
                        } else {
                            lineAmount = basePrice + ((qty - minQty) * excessRate);
                        }
                        break;
                    case 'per_kg_with_min':
                        totalWeight += qty;
                        lineAmount = Math.max(qty, minQty) * rate;
                        break;
                    case 'per_piece':
                    case 'fixed_per_load':
                    case 'fixed_addon':
                    default:
                        lineAmount = qty * (rate > 0 ? rate : basePrice);
                        break;
                }
            }

            subtotal += lineAmount;
            lineTotalEl.textContent = '₱' + lineAmount.toFixed(2);
        });

        // Express Surcharge
        const expressType = document.getElementById('expressType').value;
        const expressVal = parseFloat(document.getElementById('expressValue').value) || 0;
        let expressFee = 0.00;

        if (expressType === 'percent' && expressVal > 0) {
            expressFee = subtotal * (expressVal / 100);
        } else if (expressType === 'fixed' && expressVal > 0) {
            expressFee = expressVal;
        }

        // Discount
        const discountType = document.getElementById('discountType').value;
        const discountVal = parseFloat(document.getElementById('discountValue').value) || 0;
        let discount = 0.00;

        if (discountType === 'percent' && discountVal > 0) {
            discount = subtotal * (discountVal / 100);
        } else if (discountType === 'fixed' && discountVal > 0) {
            discount = Math.min(subtotal + expressFee, discountVal);
        }

        const grandTotal = Math.max(0, (subtotal + expressFee) - discount);

        // Downpayment and Balance
        const initialPayment = parseFloat(document.getElementById('initialPayment').value) || 0;
        const balance = Math.max(0, grandTotal - initialPayment);

        // Update Summary UI
        document.getElementById('summaryWeight').textContent = totalWeight.toFixed(2) + ' kg';
        document.getElementById('summarySubtotal').textContent = '₱' + subtotal.toFixed(2);

        const rowExpress = document.getElementById('rowExpress');
        if (expressFee > 0) {
            rowExpress.style.display = 'flex';
            document.getElementById('summaryExpress').textContent = '+₱' + expressFee.toFixed(2);
        } else {
            rowExpress.style.display = 'none';
        }

        const rowDiscount = document.getElementById('rowDiscount');
        if (discount > 0) {
            rowDiscount.style.display = 'flex';
            document.getElementById('summaryDiscount').textContent = '-₱' + discount.toFixed(2);
        } else {
            rowDiscount.style.display = 'none';
        }

        document.getElementById('summaryGrandTotal').textContent = '₱' + grandTotal.toFixed(2);
        document.getElementById('summaryRemainingBalance').textContent = '₱' + balance.toFixed(2);
    }

    // Attach listeners
    document.querySelectorAll('.item-qty').forEach(input => {
        input.addEventListener('input', recalculate);
    });

    document.getElementById('initialPayment').addEventListener('input', recalculate);

    // Express selector toggle
    const expressType = document.getElementById('expressType');
    const expressValue = document.getElementById('expressValue');
    expressType.addEventListener('change', function () {
        if (this.value === 'fixed') {
            expressValue.classList.remove('d-none');
            expressValue.value = '50';
        } else if (this.value === 'percent') {
            expressValue.classList.add('d-none');
            expressValue.value = '20';
        } else {
            expressValue.classList.add('d-none');
            expressValue.value = '0';
        }
        recalculate();
    });

    // Discount selector toggle
    const discountType = document.getElementById('discountType');
    const discountValue = document.getElementById('discountValue');
    const discountReason = document.getElementById('discountReason');
    discountType.addEventListener('change', function () {
        if (this.value === 'percent') {
            discountValue.classList.add('d-none');
            discountValue.value = '20';
            discountReason.classList.remove('d-none');
            discountReason.value = 'Senior Citizen / PWD 20%';
            discountReason.required = true;
        } else if (this.value === 'fixed') {
            discountValue.classList.remove('d-none');
            discountValue.value = '50';
            discountReason.classList.remove('d-none');
            discountReason.value = '';
            discountReason.required = true;
        } else {
            discountValue.classList.add('d-none');
            discountValue.value = '0';
            discountReason.classList.add('d-none');
            discountReason.value = '';
            discountReason.required = false;
        }
        recalculate();
    });

    // Sync Date + Typable Time into hidden due_at input
    const dueDateInput = document.getElementById('dueDate');
    const dueTimeInput = document.getElementById('dueTime');
    const dueAtHidden = document.getElementById('due_at');

    function parseTimeTo24h(raw) {
        const str = (raw || '').trim().toUpperCase();
        const match = str.match(/^(\d{1,2})(?::(\d{2}))?\s*(AM|PM)?$/);
        if (!match) return null;
        let hours = parseInt(match[1], 10);
        const mins = match[2] !== undefined ? parseInt(match[2], 10) : 0;
        const meridiem = match[3];
        if (mins < 0 || mins > 59) return null;
        if (meridiem) {
            if (hours < 1 || hours > 12) return null;
            if (meridiem === 'PM' && hours !== 12) hours += 12;
            if (meridiem === 'AM' && hours === 12) hours = 0;
        } else if (hours < 0 || hours > 23) {
            return null;
        }
        return String(hours).padStart(2, '0') + ':' + String(mins).padStart(2, '0');
    }

    function syncDueAt() {
        const d = dueDateInput ? dueDateInput.value : '';
        const t = parseTimeTo24h(dueTimeInput ? dueTimeInput.value : '');
        if (d && t && dueAtHidden) {
            dueAtHidden.value = `${d}T${t}`;
        } else if (d && dueAtHidden) {
            dueAtHidden.value = d;
        }
    }

    if (dueDateInput && dueTimeInput) {
        dueDateInput.addEventListener('change', syncDueAt);
        dueTimeInput.addEventListener('input', syncDueAt);
        dueTimeInput.addEventListener('blur', syncDueAt);
        document.getElementById('orderForm').addEventListener('submit', syncDueAt);
    }

    // Toggle Delivery Address field when Delivery is selected
    const fulfillPickup = document.getElementById('fulfillPickup');
    const fulfillDelivery = document.getElementById('fulfillDelivery');
    const deliveryAddressGroup = document.getElementById('deliveryAddressGroup');
    const deliveryAddressInput = document.getElementById('delivery_address');

    function syncFulfillmentUI() {
        const isDelivery = fulfillDelivery && fulfillDelivery.checked;
        if (deliveryAddressGroup) {
            deliveryAddressGroup.classList.toggle('d-none', !isDelivery);
        }
        if (isDelivery && deliveryAddressInput && !deliveryAddressInput.value) {
            const addrEl = document.getElementById('dispAddress');
            const custAddr = addrEl ? addrEl.textContent.trim() : '';
            if (custAddr && custAddr !== 'No address provided' && custAddr !== 'No address registered') {
                deliveryAddressInput.value = custAddr;
            }
        }
    }
    if (fulfillPickup && fulfillDelivery) {
        fulfillPickup.addEventListener('change', syncFulfillmentUI);
        fulfillDelivery.addEventListener('change', syncFulfillmentUI);
    }

    // Customer Live Autocomplete
    const searchInput = document.getElementById('customerSearch');
    const searchResults = document.getElementById('customerSearchResults');
    const selectedCustId = document.getElementById('selectedCustomerId');
    const selectedCustDisplay = document.getElementById('selectedCustomerDisplay');
    const noCustWarning = document.getElementById('noCustomerWarning');

    function selectCustomer(cust) {
        selectedCustId.value = cust.id;
        document.getElementById('dispName').textContent = cust.name;
        document.getElementById('dispPhone').textContent = cust.phone;
        document.getElementById('dispAddress').textContent = cust.address || 'No address registered';
        selectedCustDisplay.classList.remove('d-none');
        noCustWarning.classList.add('d-none');
        searchResults.style.display = 'none';
        searchInput.value = '';
    }

    document.getElementById('btnChangeCustomer').addEventListener('click', function () {
        selectedCustId.value = '';
        selectedCustDisplay.classList.add('d-none');
        noCustWarning.classList.remove('d-none');
        searchInput.focus();
    });

    let searchTimeout = null;
    function performSearch() {
        const query = searchInput.value.trim();
        if (query.length < 1) {
            searchResults.style.display = 'none';
            return;
        }

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetch(`{{ route('customers.search') }}?query=${encodeURIComponent(query)}`)
                .then(r => r.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    if (data.length === 0) {
                        searchResults.innerHTML = '<div class="list-group-item text-muted small py-2">No customer found. Click "Register New" above.</div>';
                    } else {
                        data.forEach(cust => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.className = 'list-group-item list-group-item-action py-2';
                            item.innerHTML = `<div class="fw-bold">${cust.name}</div><small class="text-muted">${cust.phone} &bull; ${cust.address || 'No address'}</small>`;
                            item.addEventListener('click', (e) => {
                                e.preventDefault();
                                selectCustomer(cust);
                            });
                            searchResults.appendChild(item);
                        });
                    }
                    searchResults.style.display = 'block';
                })
                .catch(err => {
                    console.error('Customer search error:', err);
                });
        }, 150);
    }

    searchInput.addEventListener('input', performSearch);
    searchInput.addEventListener('focus', function () {
        if (this.value.trim().length >= 1) {
            performSearch();
        }
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const firstItem = searchResults.querySelector('.list-group-item-action');
            if (firstItem) {
                firstItem.click();
            }
        }
    });

    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });

    // Dialog Customer Registration via AJAX
    document.getElementById('btnSaveModalCustomer').addEventListener('click', function () {
        const name = document.getElementById('mCustName').value.trim();
        const phone = document.getElementById('mCustPhone').value.trim();
        const address = document.getElementById('mCustAddress').value.trim();
        const smsConsent = document.getElementById('mCustSmsConsent').checked;
        const errDiv = document.getElementById('dialogCustomerError');

        if (!name || !phone) {
            errDiv.textContent = 'Name and Phone number are required.';
            errDiv.classList.remove('d-none');
            return;
        }

        fetch(`{{ route('customers.store') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name: name,
                phone: phone,
                address: address,
                sms_consent: smsConsent ? 1 : 0
            })
        })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                custDialog.close();
                selectCustomer(res.customer);
            } else if (res.status === 'duplicate') {
                errDiv.textContent = res.message;
                errDiv.classList.remove('d-none');
            } else {
                errDiv.textContent = 'Error creating customer. Please check input.';
                errDiv.classList.remove('d-none');
            }
        })
        .catch(err => {
            errDiv.textContent = 'Server error. Please try again.';
            errDiv.classList.remove('d-none');
        });
    });

    // Form submit validation
    document.getElementById('orderForm').addEventListener('submit', function (e) {
        if (!selectedCustId.value) {
            e.preventDefault();
            alert('Please select or register a customer first.');
            searchInput.focus();
            return;
        }

        let hasItems = false;
        document.querySelectorAll('.item-qty').forEach(i => {
            if (parseFloat(i.value) > 0) hasItems = true;
        });

        if (!hasItems) {
            e.preventDefault();
            alert('Please enter a weight or quantity for at least one laundry service.');
        }
    });

    // Initial calculation run
    recalculate();
});
</script>
@endpush
