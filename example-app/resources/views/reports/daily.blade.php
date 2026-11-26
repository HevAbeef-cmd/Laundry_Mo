@extends('layouts.app')

@section('title', 'Daily Sales Report')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-day me-2 text-primary"></i>Daily Sales & Collections Report</h3>
        <p class="text-muted mb-0">Reconciliation of orders created, payments received, and unpaid balances.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('reports.daily', ['date' => $date, 'export_csv' => 1]) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>
</div>

<!-- Date Selector Form -->
<div class="card shadow-sm mb-4 no-print">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.daily') }}" class="row g-2 align-items-center">
            <div class="col-auto">
                <label for="dateSelect" class="form-label mb-0 fw-semibold">Select Report Date:</label>
            </div>
            <div class="col-auto">
                <input type="date" name="date" id="dateSelect" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
        </form>
    </div>
</div>

<!-- Financial Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-primary border-4">
            <div class="text-muted small text-uppercase fw-semibold">Gross Sales (Orders)</div>
            <h3 class="fw-bold text-primary my-1">₱{{ number_format($grossSales, 2) }}</h3>
            <small class="text-muted">Excludes cancelled orders</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-success border-4">
            <div class="text-muted small text-uppercase fw-semibold">Payments Collected</div>
            <h3 class="fw-bold text-success my-1">₱{{ number_format($paymentsCollected, 2) }}</h3>
            <small class="text-muted">Actual cash/e-wallet collected today</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-danger border-4">
            <div class="text-muted small text-uppercase fw-semibold">Unpaid Balances</div>
            <h3 class="fw-bold text-danger my-1">₱{{ number_format($unpaidBalance, 2) }}</h3>
            <small class="text-muted">From today's new orders</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-secondary border-4">
            <div class="text-muted small text-uppercase fw-semibold">Cancelled Orders</div>
            <h3 class="fw-bold text-secondary my-1">{{ $cancelledCount }}</h3>
            <small class="text-muted">Zero revenue impact</small>
        </div>
    </div>
</div>

<!-- Daily Orders Breakdown -->
<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-list-ol me-1 text-primary"></i> Orders Placed on {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</span>
        <span class="badge bg-secondary">{{ $orders->count() }} Orders</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Time</th>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Weight</th>
                    <th class="text-end">Total Charge</th>
                    <th class="text-end">Paid Amount</th>
                    <th class="text-end">Balance Due</th>
                    <th class="text-end no-print">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr class="{{ $o->status === 'cancelled' ? 'table-secondary opacity-75' : '' }}">
                        <td class="small text-muted">{{ $o->created_at->format('h:i A') }}</td>
                        <td class="fw-bold">
                            <a href="{{ route('orders.show', $o) }}" class="text-decoration-none">
                                {{ $o->order_no }}
                            </a>
                        </td>
                        <td>{{ $o->customer->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $o->status_badge_class }}">
                                {{ $o->status_label }}
                            </span>
                        </td>
                        <td>{{ number_format($o->total_weight, 1) }} kg</td>
                        <td class="text-end fw-semibold">
                            @if($o->status === 'cancelled')
                                <del class="text-muted">₱{{ number_format($o->total, 2) }}</del>
                            @else
                                ₱{{ number_format($o->total, 2) }}
                            @endif
                        </td>
                        <td class="text-end text-success">₱{{ number_format($o->amount_paid, 2) }}</td>
                        <td class="text-end fw-bold {{ $o->balance > 0 ? 'text-danger' : 'text-muted' }}">
                            ₱{{ number_format($o->balance, 2) }}
                        </td>
                        <td class="text-end no-print">
                            <a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">No orders recorded for this date.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

