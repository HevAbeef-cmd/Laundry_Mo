@extends('layouts.app')

@section('title', 'Unpaid Orders Report')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Unpaid & Outstanding Balances</h3>
        <p class="text-muted mb-0">Active orders with pending balances to collect upon customer pickup.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>
</div>

<div class="alert alert-danger shadow-sm d-flex justify-content-between align-items-center p-3 mb-4">
    <div>
        <span class="fs-6 fw-semibold">Total Outstanding Unpaid Receivables:</span>
        <h3 class="fw-bold mb-0 mt-1">₱{{ number_format($totalUnpaid, 2) }}</h3>
    </div>
    <span class="badge bg-danger fs-6">{{ $orders->count() }} Orders Pending Payment</span>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end">Total Charge</th>
                    <th class="text-end">Amount Paid</th>
                    <th class="text-end">Balance Remaining</th>
                    <th class="text-end no-print">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td class="fw-bold">
                            <a href="{{ route('orders.show', $o) }}" class="text-decoration-none">
                                {{ $o->order_no }}
                            </a>
                        </td>
                        <td>{{ $o->customer->name ?? 'N/A' }}</td>
                        <td class="font-monospace small">{{ $o->customer->phone ?? '' }}</td>
                        <td><span class="badge {{ $o->status_badge_class }}">{{ $o->status_label }}</span></td>
                        <td class="text-end">₱{{ number_format($o->total, 2) }}</td>
                        <td class="text-end text-success">₱{{ number_format($o->amount_paid, 2) }}</td>
                        <td class="text-end fw-bold text-danger">₱{{ number_format($o->balance, 2) }}</td>
                        <td class="text-end no-print">
                            <a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-outline-success fw-semibold">
                                Collect Payment
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                            All active orders are fully paid! No outstanding balances.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

