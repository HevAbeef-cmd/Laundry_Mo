@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold mb-1">Store Dashboard</h2>
        <p class="text-muted mb-0">Overview of laundry operations, workflow queue, and daily revenue.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-grid d-sm-flex flex-sm-wrap gap-2 justify-content-md-end">
        <a href="{{ route('orders.create') }}" class="btn btn-primary fw-semibold shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> New Order
        </a>
        <a href="{{ route('customers.create') }}" class="btn btn-outline-primary">
            <i class="bi bi-person-plus me-1"></i> Register Customer
        </a>
        <a href="{{ route('reports.daily') }}" class="btn btn-outline-secondary">
            <i class="bi bi-calendar-check me-1"></i> Daily Report
        </a>
    </div>
</div>

<!-- Operational Metric Cards (Monochrome Surface + Hint of Color) -->
<section class="row g-2 g-sm-3 mb-3 mb-md-4" aria-label="Operational Metrics">
    <div class="col-6 col-xl-3">
        <article class="card shadow-sm h-100 border-top border-primary border-3">
            <div class="card-body p-2 p-sm-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Orders Today</div>
                        <h2 class="fw-bold mb-0 mt-1">{{ $ordersTodayCount }}</h2>
                        <small class="text-muted">Received today</small>
                    </div>
                    <div class="p-2 bg-primary-subtle text-primary rounded-circle d-none d-sm-flex">
                        <i class="bi bi-cart-check fs-4"></i>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <div class="col-6 col-xl-3">
        <article class="card shadow-sm h-100 border-top border-info border-3">
            <div class="card-body p-2 p-sm-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">In Progress</div>
                        <h2 class="fw-bold mb-0 mt-1">{{ $inProgressCount }}</h2>
                        <small class="text-muted">Wash / dry</small>
                    </div>
                    <div class="p-2 bg-info-subtle text-info rounded-circle d-none d-sm-flex">
                        <i class="bi bi-arrow-repeat fs-4"></i>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <div class="col-6 col-xl-3">
        <article class="card shadow-sm h-100 border-top border-warning border-3">
            <div class="card-body p-2 p-sm-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Ready</div>
                        <h2 class="fw-bold mb-0 mt-1">{{ $readyCount }}</h2>
                        <small class="text-muted">For pickup</small>
                    </div>
                    <div class="p-2 bg-warning-subtle text-warning rounded-circle d-none d-sm-flex">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <div class="col-6 col-xl-3">
        <article class="card shadow-sm h-100 border-top border-success border-3">
            <div class="card-body p-2 p-sm-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Claimed</div>
                        <h2 class="fw-bold mb-0 mt-1">{{ $claimedTodayCount }}</h2>
                        <small class="text-muted">Released today</small>
                    </div>
                    <div class="p-2 bg-success-subtle text-success rounded-circle d-none d-sm-flex">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Financial Summary Row -->
<section class="row g-2 g-sm-3 mb-4" aria-label="Financial Summary">
    <div class="col-6 col-md-4">
        <article class="card shadow-sm h-100 border-start border-primary border-4">
            <div class="card-body p-2 p-sm-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Today's Sales</div>
                        <h3 class="h4 fw-bold text-primary mb-0 mt-1">₱{{ number_format($salesToday, 2) }}</h3>
                        <small class="text-muted d-none d-sm-inline">Total value of orders created</small>
                    </div>
                    <i class="bi bi-cash-stack fs-1 text-primary opacity-25 d-none d-sm-block"></i>
                </div>
            </div>
        </article>
    </div>

    <div class="col-6 col-md-4">
        <article class="card shadow-sm h-100 border-start border-success border-4">
            <div class="card-body p-2 p-sm-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Collected</div>
                        <h3 class="h4 fw-bold text-success mb-0 mt-1">₱{{ number_format($paymentsToday, 2) }}</h3>
                        <small class="text-muted d-none d-sm-inline">Cash & e-wallet payments received</small>
                    </div>
                    <i class="bi bi-wallet2 fs-1 text-success opacity-25 d-none d-sm-block"></i>
                </div>
            </div>
        </article>
    </div>

    <div class="col-12 col-md-4">
        <article class="card shadow-sm h-100 border-start border-danger border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Outstanding Balance Due</div>
                        <h3 class="fw-bold text-danger mb-0 mt-1">₱{{ number_format($totalUnpaidBalance, 2) }}</h3>
                        <small class="text-muted">To be collected upon pickup</small>
                    </div>
                    <i class="bi bi-credit-card-2-front fs-1 text-danger opacity-25"></i>
                </div>
            </div>
        </article>
    </div>
</section>

@if($smsFailuresCount > 0)
<aside class="alert alert-warning d-flex align-items-center justify-content-between shadow-sm mb-4" role="alert">
    <div class="d-flex align-items-center">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
        <div>
            <strong>SMS Delivery Failures:</strong> There are <strong>{{ $smsFailuresCount }}</strong> failed SMS messages.
            Please verify gateway credentials or retry sending.
        </div>
    </div>
    <a href="{{ route('sms.index', ['status' => 'failed']) }}" class="btn btn-warning btn-sm fw-semibold">
        View Failed SMS
    </a>
</aside>
@endif

<div class="row g-4">
    <!-- Ready for Pickup Priority Queue -->
    <div class="col-lg-5">
        <article class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fs-6 fw-bold"><i class="bi bi-bell-fill text-warning me-1"></i> Ready for Pickup Priority Queue</h5>
                <span class="badge bg-warning text-dark">{{ $readyOrders->count() }} Orders</span>
            </div>
            <div class="card-body p-0">
                @if($readyOrders->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                        No orders waiting for pickup right now.
                    </div>
                @else
                    <ul class="list-group list-group-flush mb-0">
                        @foreach($readyOrders as $ro)
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 p-3">
                                <div>
                                    <div class="fw-bold">
                                        <a href="{{ route('orders.show', $ro) }}" class="text-decoration-none">
                                            #{{ $ro->order_no }} — {{ $ro->customer->name }}
                                        </a>
                                    </div>
                                    <small class="text-muted">
                                        <i class="bi bi-telephone"></i> {{ $ro->customer->phone }} &bull;
                                        <span class="{{ $ro->balance > 0 ? 'text-danger fw-semibold' : 'text-success fw-semibold' }}">
                                            Balance: ₱{{ number_format($ro->balance, 2) }}
                                        </span>
                                    </small>
                                </div>
                                <div>
                                    <a href="{{ route('orders.show', $ro) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                        Release / Claim
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </article>
    </div>

    <!-- Recent Orders Table -->
    <div class="col-lg-7">
        <article class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fs-6 fw-bold"><i class="bi bi-receipt me-1 text-primary"></i> Recent Orders</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-link text-decoration-none p-0">View All</a>
            </div>
            <!-- Mobile Recent Orders List -->
            <div class="d-md-none">
                @forelse($recentOrders as $order)
                    <div class="p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none">{{ $order->order_no }}</a>
                                <div class="fw-semibold small">{{ $order->customer->name ?? 'N/A' }}</div>
                            </div>
                            <span class="badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                            <span>Total: <strong class="text-body">₱{{ number_format($order->total, 2) }}</strong></span>
                            <span>
                                @if($order->balance <= 0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                @else
                                    Bal: <strong class="text-danger">₱{{ number_format($order->balance, 2) }}</strong>
                                @endif
                            </span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <a href="{{ route('orders.receipt', $order) }}" class="btn btn-sm btn-outline-secondary flex-grow-1">
                                <i class="bi bi-printer"></i> Receipt
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">No orders found.</div>
                @endforelse
            </div>

            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Balance</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none">
                                        {{ $order->order_no }}
                                    </a>
                                    <div class="text-muted small">{{ $order->created_at->format('M d, g:i A') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $order->customer->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $order->customer->phone ?? '' }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $order->status_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td class="fw-semibold">₱{{ number_format($order->total, 2) }}</td>
                                <td>
                                    @if($order->balance <= 0)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                    @else
                                        <span class="text-danger fw-semibold">₱{{ number_format($order->balance, 2) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-light border" title="View Order">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('orders.receipt', $order) }}" class="btn btn-sm btn-light border" title="Print Receipt">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </div>
</div>
@endsection
