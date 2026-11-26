@extends('layouts.app')

@section('title', "Customer: {$customer->name}")

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{ $customer->name }}</h3>
        <p class="text-muted mb-0 small">Customer profile and order history</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary">
            <i class="bi bi-cart-plus me-1"></i> Create New Order
        </a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i> Edit Profile
        </a>
        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete customer {{ $customer->name }} and all their order history?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i> Delete Customer
            </button>
        </form>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Customer Info Card -->
    <div class="col-md-4">
        <article class="card shadow-sm h-100">
            <div class="card-header bg-transparent">
                <span class="fw-bold"><i class="bi bi-person-badge me-1 text-primary"></i> Contact Details</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small text-uppercase">Mobile Phone</label>
                    <div class="fs-6 fw-bold font-monospace">{{ $customer->phone }}</div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small text-uppercase">Address</label>
                    <div>{{ $customer->address ?? 'No address registered' }}</div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small text-uppercase">SMS Consent Status</label>
                    <div>
                        @if($customer->sms_consent)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="bi bi-check-circle me-1"></i> Opted In ({{ $customer->consent_at ? $customer->consent_at->format('M d, Y') : 'Active' }})
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border">
                                <i class="bi bi-x-circle me-1"></i> Opted Out
                            </span>
                        @endif
                    </div>
                </div>

                @if($customer->notes)
                <div class="mb-0">
                    <label class="text-muted small text-uppercase">Special Notes</label>
                    <div class="p-2 bg-light-subtle rounded small">{{ $customer->notes }}</div>
                </div>
                @endif
            </div>
        </article>
    </div>

    <!-- Financial Stats for Customer -->
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-sm-4">
                <div class="card shadow-sm border-start border-primary border-4 p-3 h-100">
                    <div class="text-muted small text-uppercase fw-semibold">Total Orders</div>
                    <h3 class="fw-bold my-1">{{ $customer->orders->count() }}</h3>
                    <small class="text-muted">Lifetime laundry orders</small>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-sm border-start border-success border-4 p-3 h-100">
                    <div class="text-muted small text-uppercase fw-semibold">Total Spent</div>
                    <h3 class="fw-bold text-success my-1">₱{{ number_format($totalSpent, 2) }}</h3>
                    <small class="text-muted">Orders billed</small>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card shadow-sm border-start border-danger border-4 p-3 h-100">
                    <div class="text-muted small text-uppercase fw-semibold">Unpaid Balance</div>
                    <h3 class="fw-bold text-danger my-1">₱{{ number_format($outstandingBalance, 2) }}</h3>
                    <small class="text-muted">Across all orders</small>
                </div>
            </div>
        </div>

        <!-- Orders History -->
        <article class="card shadow-sm mt-3">
            <div class="card-header bg-transparent">
                <span class="fw-bold"><i class="bi bi-receipt me-1 text-primary"></i> Order History</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Balance</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->orders as $order)
                            <tr>
                                <td class="fw-bold">
                                    <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">
                                        {{ $order->order_no }}
                                    </a>
                                </td>
                                <td class="small">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                <td><span class="badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                                <td class="fw-semibold">₱{{ number_format($order->total, 2) }}</td>
                                <td>
                                    @if($order->balance <= 0)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                    @else
                                        <span class="text-danger fw-bold">₱{{ number_format($order->balance, 2) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No orders placed by this customer yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </div>
</div>
@endsection

