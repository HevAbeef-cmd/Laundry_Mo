@extends('layouts.app')

@section('title', "Order #{$order->order_no}")

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h3 class="fw-bold mb-0">Order #{{ $order->order_no }}</h3>
            <span class="badge {{ $order->status_badge_class }} fs-6">
                {{ $order->status_label }}
            </span>
            <span class="badge bg-surface-elevated text-body border">
                <i class="bi {{ ($order->fulfillment_type ?? 'pickup') === 'delivery' ? 'bi-truck' : 'bi-bag-check' }} me-1"></i>
                {{ ($order->fulfillment_type ?? 'pickup') === 'delivery' ? 'Delivery' : 'Pick Up' }}
            </span>
        </div>
        @if(($order->fulfillment_type ?? 'pickup') === 'delivery' && $order->delivery_address)
            <div class="small text-muted mt-1"><i class="bi bi-geo-alt me-1"></i> Deliver to: {{ $order->delivery_address }}</div>
        @endif
        <p class="text-muted mb-0 small mt-1">
            Created on {{ $order->created_at->format('M d, Y h:i A') }} by {{ $order->creator->name ?? 'Staff' }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.receipt', $order) }}" class="btn btn-primary" target="_blank">
            <i class="bi bi-printer me-1"></i> Print Receipt
        </a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Orders
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Customer & Order Status Controls -->
    <div class="col-lg-4">
        <!-- Customer Info Card -->
        <article class="card shadow-sm mb-4">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-person me-1 text-primary"></i> Customer Details</span>
                <a href="{{ route('customers.show', $order->customer) }}" class="btn btn-sm btn-link p-0 text-decoration-none">Profile</a>
            </div>
            <div class="card-body">
                <h5 class="fw-bold mb-1">{{ $order->customer->name }}</h5>
                <div class="text-muted mb-2"><i class="bi bi-telephone me-1"></i> {{ $order->customer->phone }}</div>
                <div class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i> {{ $order->customer->address ?? 'No address registered' }}</div>

                @if($order->customer->sms_consent)
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        <i class="bi bi-chat-check-fill me-1"></i> SMS Updates Consented
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary border">
                        <i class="bi bi-chat-x-fill me-1"></i> SMS Consent Declined
                    </span>
                @endif
            </div>
        </article>

        <!-- Status Management Card -->
        <article class="card shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <span class="fw-bold"><i class="bi bi-arrow-repeat me-1 text-primary"></i> Update Order Status</span>
            </div>
            <div class="card-body">
                @if($order->status !== 'cancelled' && $order->status !== 'claimed')
                    <form action="{{ route('orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="statusSelect" class="form-label fw-semibold small">Transition Status</label>
                            <select name="status" id="statusSelect" class="form-select" required>
                                @if($order->status === 'received')
                                    <option value="in_progress">Move to In Progress (Washing/Drying)</option>
                                    <option value="ready">Move to Ready for Pickup</option>
                                    <option value="cancelled">Cancel Order</option>
                                @elseif($order->status === 'in_progress')
                                    <option value="ready">Move to Ready for Pickup</option>
                                    <option value="cancelled">Cancel Order</option>
                                @elseif($order->status === 'ready')
                                    <option value="claimed">Release & Mark Claimed (Customer Picked Up)</option>
                                    <option value="cancelled">Cancel Order</option>
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="statusNote" class="form-label fw-semibold small">Transition Note (Optional)</label>
                            <input type="text" name="note" id="statusNote" class="form-control form-control-sm" placeholder="e.g. Rack A2, completed fold...">
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Update Status & Notify
                        </button>
                    </form>
                @else
                    <div class="alert alert-secondary py-2 small mb-0">
                        This order is in a completed status (<strong>{{ $order->status_label }}</strong>).
                    </div>
                @endif

                @if($order->status !== 'cancelled' && $order->status !== 'claimed')
                    <hr class="my-3">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100 mb-2" id="openCancelDialogBtn">
                        <i class="bi bi-x-octagon me-1"></i> Cancel Order
                    </button>
                @endif

                <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete Order #{{ $order->order_no }} and all associated payment and status history? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-trash-fill me-1"></i> Delete Order Permanently
                    </button>
                </form>
            </div>
        </article>

        <!-- Public QR Tracking Card -->
        <article class="card shadow-sm text-center">
            <div class="card-header bg-transparent text-start">
                <span class="fw-bold"><i class="bi bi-qr-code-scan me-1 text-primary"></i> Public Order Tracker</span>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-2">Customers can track this order without logging in:</p>
                <a href="{{ route('track.show', $order->tracking_token) }}" target="_blank" class="btn btn-outline-primary btn-sm mb-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Open Customer View
                </a>
                <div class="small text-muted font-monospace text-truncate">Token: {{ $order->tracking_token }}</div>
            </div>
        </article>
    </div>

    <!-- Right Column: Line Items, Payments, Timeline & SMS -->
    <div class="col-lg-8">
        <!-- Item Breakdown Card -->
        <article class="card shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <span class="fw-bold"><i class="bi bi-list-check me-1 text-primary"></i> Services & Pricing Breakdown</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th>Pricing Model</th>
                            <th class="text-center">Weight / Qty</th>
                            <th class="text-end">Rate Snapshot</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $item->description }}
                                    @if($item->excess_qty > 0)
                                        <div class="small text-muted">Excess: {{ $item->excess_qty }}kg × ₱{{ number_format($item->excess_rate, 2) }}</div>
                                    @endif
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $item->pricing_type }}</span></td>
                                <td class="text-center">{{ number_format($item->qty, 2) }}</td>
                                <td class="text-end">₱{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end fw-bold">₱{{ number_format($item->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end">Subtotal:</td>
                            <td class="text-end fw-semibold">₱{{ number_format($order->subtotal, 2) }}</td>
                        </tr>
                        @if($order->express_fee > 0)
                        <tr>
                            <td colspan="4" class="text-end text-primary">Express Surcharge:</td>
                            <td class="text-end fw-semibold text-primary">+₱{{ number_format($order->express_fee, 2) }}</td>
                        </tr>
                        @endif
                        @if($order->discount > 0)
                        <tr>
                            <td colspan="4" class="text-end text-danger">Discount ({{ $order->discount_reason ?? 'Special' }}):</td>
                            <td class="text-end fw-semibold text-danger">-₱{{ number_format($order->discount, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="fs-5">
                            <td colspan="4" class="text-end fw-bold">Total Charge:</td>
                            <td class="text-end fw-bold text-primary">₱{{ number_format($order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </article>

        <!-- Payments and Balances -->
        <article class="card shadow-sm mb-4">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-cash-stack me-1 text-primary"></i> Payment Records</span>
                @if($order->balance > 0 && $order->status !== 'cancelled')
                    <button type="button" class="btn btn-sm btn-success fw-semibold" id="openPaymentDialogBtn">
                        <i class="bi bi-plus-circle me-1"></i> Record Payment
                    </button>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <div class="p-3 border rounded bg-light-subtle">
                            <div class="text-muted small">Total Due</div>
                            <div class="fs-5 fw-bold">₱{{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 border rounded bg-light-subtle">
                            <div class="text-muted small">Amount Paid</div>
                            <div class="fs-5 fw-bold text-success">₱{{ number_format($order->amount_paid, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 border rounded bg-light-subtle">
                            <div class="text-muted small">Balance Remaining</div>
                            <div class="fs-5 fw-bold {{ $order->balance > 0 ? 'text-danger' : 'text-muted' }}">
                                ₱{{ number_format($order->balance, 2) }}
                            </div>
                        </div>
                    </div>
                </div>

                @if($order->payments->isEmpty())
                    <div class="text-muted small text-center py-2">No payments recorded yet.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference #</th>
                                    <th>Received By</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->payments as $p)
                                    <tr>
                                        <td>{{ $p->paid_at->format('M d, Y h:i A') }}</td>
                                        <td class="fw-bold text-success">₱{{ number_format($p->amount, 2) }}</td>
                                        <td><span class="badge bg-secondary">{{ strtoupper($p->method) }}</span></td>
                                        <td>{{ $p->reference_no ?? '—' }}</td>
                                        <td>{{ $p->receiver->name ?? 'Staff' }}</td>
                                        <td class="small text-muted">{{ $p->notes ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </article>

        <!-- Status History Audit Trail -->
        <article class="card shadow-sm mb-4">
            <div class="card-header bg-transparent">
                <span class="fw-bold"><i class="bi bi-clock-history me-1 text-primary"></i> Status History Trail</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Timestamp</th>
                                <th>Status</th>
                                <th>Changed By</th>
                                <th>Note / Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->statusHistory as $hist)
                                <tr>
                                    <td class="small">{{ $hist->changed_at->format('M d, Y h:i A') }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ ucfirst(str_replace('_', ' ', $hist->status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $hist->changer->name ?? 'System' }}</td>
                                    <td class="small text-muted">{{ $hist->note ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </article>

        <!-- SMS Notifications Log for this Order -->
        <article class="card shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-chat-dots me-1 text-primary"></i> SMS Notifications Sent</span>
                @if($order->customer && $order->customer->sms_consent)
                    <form action="{{ route('orders.sms.send', $order) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary fw-semibold" title="Send SMS for current order status">
                            <i class="bi bi-send me-1"></i> Send Status SMS
                        </button>
                    </form>
                @endif
            </div>
            <div class="card-body p-0">
                @if($order->smsLogs->isEmpty())
                    <div class="text-muted small text-center py-3">No SMS notifications logged for this order.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Trigger</th>
                                    <th>Recipient</th>
                                    <th>Status</th>
                                    <th>Message Preview</th>
                                    <th>Ref / Time</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->smsLogs as $sms)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $sms->template_key }}</span></td>
                                        <td class="small font-monospace">{{ $sms->phone }}</td>
                                        <td>
                                            @if($sms->status === 'sent')
                                                <span class="badge bg-success">Sent</span>
                                            @elseif($sms->status === 'failed')
                                                <span class="badge bg-danger" title="{{ $sms->error }}">Failed</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>
                                        <td class="small" style="max-width: 250px;">
                                            <div class="text-truncate">{{ $sms->message }}</div>
                                        </td>
                                        <td class="small text-muted">
                                            {{ $sms->sent_at ? $sms->sent_at->format('M d, h:i A') : 'Pending' }}
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('sms.resend', $sms) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Resend SMS">
                                                    <i class="bi bi-arrow-repeat"></i> Resend
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </article>
    </div>
</div>

<!-- Native Dialog: Record Payment -->
<dialog id="paymentDialog" class="p-0 border-0 rounded-3 shadow-lg" style="max-width: 520px; width: calc(100% - 2rem); overscroll-behavior: contain;">
    <div class="card border-0">
        <form action="{{ route('orders.payments.store', $order) }}" method="POST">
            @csrf
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-wallet2 me-1 text-success"></i> Record Order Payment</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('paymentDialog').close()" aria-label="Close"></button>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-light border mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-muted">Remaining Balance:</span>
                        <strong class="text-danger fs-5">₱{{ number_format($order->balance, 2) }}</strong>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="payAmount" class="form-label fw-semibold">Payment Amount (₱) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0.01" max="{{ $order->balance }}"
                        class="form-control form-control-lg fw-bold" id="payAmount" name="amount"
                        inputmode="decimal" value="{{ $order->balance }}" required>
                </div>

                <div class="mb-3">
                    <label for="payMethod" class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                    <select class="form-select" id="payMethod" name="method" required>
                        <option value="cash" selected>Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="payRef" class="form-label fw-semibold">Reference # (for GCash/Maya/Bank)</label>
                    <input type="text" class="form-control" id="payRef" name="reference_no" placeholder="e.g. Ref #102938472" autocomplete="off">
                </div>

                <div class="mb-0">
                    <label for="payNotes" class="form-label fw-semibold">Notes</label>
                    <textarea class="form-control" id="payNotes" name="notes" rows="2" placeholder="e.g. Paid in full upon pickup"></textarea>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('paymentDialog').close()">Cancel</button>
                <button type="submit" class="btn btn-success btn-sm fw-bold">
                    <i class="bi bi-check-lg me-1"></i> Save Payment
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- Native Dialog: Cancel Order -->
<dialog id="cancelOrderDialog" class="p-0 border-0 rounded-3 shadow-lg" style="max-width: 520px; width: calc(100% - 2rem); overscroll-behavior: contain;">
    <div class="card border-0">
        <form action="{{ route('orders.cancel', $order) }}" method="POST">
            @csrf
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0 text-white"><i class="bi bi-exclamation-triangle me-1"></i> Cancel Order #{{ $order->order_no }}</h5>
                <button type="button" class="btn-close btn-close-white" onclick="document.getElementById('cancelOrderDialog').close()" aria-label="Close"></button>
            </div>
            <div class="card-body p-4">
                @if($order->amount_paid > 0)
                    <div class="alert alert-warning py-2 small">
                        <strong>Note:</strong> This order has recorded payment of <strong>₱{{ number_format($order->amount_paid, 2) }}</strong>.
                        Manual refund handling will be required.
                    </div>
                @endif
                <p class="text-muted small">Cancelled orders are excluded from sales reports. Please state the cancellation reason:</p>
                <div class="mb-3">
                    <label for="cancelReason" class="form-label fw-semibold">Cancellation Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="cancelReason" name="reason" rows="3" required placeholder="e.g. Customer cancelled order before wash cycle..."></textarea>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('cancelOrderDialog').close()">Keep Order</button>
                <button type="submit" class="btn btn-danger btn-sm fw-bold">Confirm Cancellation</button>
            </div>
        </form>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const payDialog = document.getElementById('paymentDialog');
    const openPayBtn = document.getElementById('openPaymentDialogBtn');
    if (payDialog && openPayBtn) {
        openPayBtn.addEventListener('click', () => payDialog.showModal());
        payDialog.addEventListener('click', (e) => {
            const rect = payDialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height
                && rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) payDialog.close();
        });
    }

    const cancelDialog = document.getElementById('cancelOrderDialog');
    const openCancelBtn = document.getElementById('openCancelDialogBtn');
    if (cancelDialog && openCancelBtn) {
        openCancelBtn.addEventListener('click', () => cancelDialog.showModal());
        cancelDialog.addEventListener('click', (e) => {
            const rect = cancelDialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height
                && rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) cancelDialog.close();
        });
    }
});
</script>
@endpush
