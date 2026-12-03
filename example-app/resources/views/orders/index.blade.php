@extends('layouts.app')

@section('title', 'Orders Management')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold mb-1"><i class="bi bi-receipt me-2 text-primary"></i>Orders Management</h3>
        <p class="text-muted mb-0">Search, track, and update laundry orders across their lifecycle.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('orders.create') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> New Laundry Order
        </a>
    </div>
</div>

<!-- Status Filter Tabs -->
<ul class="nav nav-pills mobile-scroll-pills mb-3 border-bottom pb-3 gap-1">
    <li class="nav-item">
        <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('orders.index', ['status' => 'all', 'search' => $search, 'period' => $period]) }}">
            All Orders <span class="badge {{ $status === 'all' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $statusCounts['all'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'received' ? 'active' : '' }}" href="{{ route('orders.index', ['status' => 'received', 'search' => $search, 'period' => $period]) }}">
            Received <span class="badge {{ $status === 'received' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $statusCounts['received'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'in_progress' ? 'active' : '' }}" href="{{ route('orders.index', ['status' => 'in_progress', 'search' => $search, 'period' => $period]) }}">
            In Progress <span class="badge {{ $status === 'in_progress' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $statusCounts['in_progress'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'ready' ? 'active' : '' }}" href="{{ route('orders.index', ['status' => 'ready', 'search' => $search, 'period' => $period]) }}">
            Ready for Pickup <span class="badge {{ $status === 'ready' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $statusCounts['ready'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'claimed' ? 'active' : '' }}" href="{{ route('orders.index', ['status' => 'claimed', 'search' => $search, 'period' => $period]) }}">
            Claimed <span class="badge {{ $status === 'claimed' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $statusCounts['claimed'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'cancelled' ? 'active' : '' }}" href="{{ route('orders.index', ['status' => 'cancelled', 'search' => $search, 'period' => $period]) }}">
            Cancelled <span class="badge {{ $status === 'cancelled' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $statusCounts['cancelled'] }}</span>
        </a>
    </li>
</ul>

<!-- Semantic Search Form -->
<search class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('orders.index') }}" class="row g-2 align-items-center">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control" enterkeyhint="search" placeholder="Search by Order # or Customer name/phone..." value="{{ $search }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar-range"></i></span>
                    <select name="period" class="form-select" aria-label="Filter by period" onchange="this.form.submit()">
                        <option value="all" {{ $period === 'all' ? 'selected' : '' }}>All Time</option>
                        <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Daily (Today)</option>
                        <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Weekly (This Week)</option>
                        <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Monthly (This Month)</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary flex-grow-1">Filter</button>
                @if($search || $period !== 'all' || $status !== 'all')
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-circle"></i></a>
                @endif
            </div>
        </form>
    </div>
</search>

<!-- Mobile Orders Cards -->
<div class="d-md-none d-flex flex-column gap-2 mb-3">
    @forelse($orders as $order)
        @php
            $nextStatus = match($order->status) {
                'received' => ['status' => 'in_progress', 'label' => 'Start Wash', 'icon' => 'bi-play-fill'],
                'in_progress' => ['status' => 'ready', 'label' => 'Mark Ready', 'icon' => 'bi-check2'],
                'ready' => ['status' => 'claimed', 'label' => 'Mark Claimed', 'icon' => 'bi-bag-check'],
                default => null,
            };
        @endphp
        <article class="card shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none fs-6">{{ $order->order_no }}</a>
                        <div class="fw-semibold">{{ $order->customer->name ?? 'N/A' }}</div>
                        <small class="text-muted"><i class="bi bi-telephone"></i> {{ $order->customer->phone ?? '' }}</small>
                    </div>
                    <span class="badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center small bg-surface-elevated rounded p-2 mb-2">
                    <span>Total: <strong>₱{{ number_format($order->total, 2) }}</strong></span>
                    <span>
                        @if($order->balance <= 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Fully Paid</span>
                        @else
                            Balance: <strong class="text-danger">₱{{ number_format($order->balance, 2) }}</strong>
                        @endif
                    </span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if($nextStatus)
                        <form action="{{ route('orders.status', $order) }}" method="POST" class="flex-grow-1">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $nextStatus['status'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-success w-100">
                                <i class="bi {{ $nextStatus['icon'] }}"></i> {{ $nextStatus['label'] }}
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                        <i class="bi bi-eye"></i> View
                    </a>
                    <a href="{{ route('orders.receipt', $order) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-printer"></i>
                    </a>
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete Order #{{ $order->order_no }}? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Order">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="card shadow-sm p-4 text-center text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            No orders found matching the filter criteria.
        </div>
    @endforelse
</div>

<!-- Orders Table (Desktop) -->
<article class="card shadow-sm">
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Weight</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Amount Paid</th>
                    <th>Balance Due</th>
                    <th>Due / Pickup</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="fw-bold text-decoration-none">
                                {{ $order->order_no }}
                            </a>
                            <div class="text-muted small">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $order->customer->name ?? 'N/A' }}</div>
                            <small class="text-muted"><i class="bi bi-telephone"></i> {{ $order->customer->phone ?? '' }}</small>
                        </td>
                        <td>{{ number_format($order->total_weight, 1) }} kg</td>
                        <td>
                            <span class="badge {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="fw-semibold">₱{{ number_format($order->total, 2) }}</td>
                        <td>₱{{ number_format($order->amount_paid, 2) }}</td>
                        <td>
                            @if($order->balance <= 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Fully Paid</span>
                            @else
                                <span class="text-danger fw-bold">₱{{ number_format($order->balance, 2) }}</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $order->due_at ? $order->due_at->format('M d, g:i A') : 'TBA' }}
                            </small>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                                @php
                                    $nextStatus = match($order->status) {
                                        'received' => ['status' => 'in_progress', 'label' => 'Start Wash', 'icon' => 'bi-play-fill'],
                                        'in_progress' => ['status' => 'ready', 'label' => 'Mark Ready', 'icon' => 'bi-check2'],
                                        'ready' => ['status' => 'claimed', 'label' => 'Mark Claimed', 'icon' => 'bi-bag-check'],
                                        default => null,
                                    };
                                @endphp
                                @if($nextStatus)
                                    <form action="{{ route('orders.status', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $nextStatus['status'] }}">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="{{ $nextStatus['label'] }}">
                                            <i class="bi {{ $nextStatus['icon'] }}"></i> <span class="d-none d-xl-inline">{{ $nextStatus['label'] }}</span>
                                        </button>
                                    </form>
                                @endif

                                <div class="btn-group">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary px-3" title="View Details">
                                        <i class="bi bi-eye fs-6"></i>
                                    </a>
                                    <a href="{{ route('orders.receipt', $order) }}" class="btn btn-outline-secondary px-3" title="Claim Stub Receipt">
                                        <i class="bi bi-printer fs-6"></i>
                                    </a>
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete Order #{{ $order->order_no }}? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger px-3" title="Delete Order">
                                            <i class="bi bi-trash fs-6"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            No orders found matching the filter criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="card-footer bg-transparent py-3">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</article>
@endsection
