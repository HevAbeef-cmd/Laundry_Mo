@extends('layouts.app')

@section('title', 'SMS Usage & Cost Report')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-phone me-2 text-primary"></i>SMS Notification Usage & Cost</h3>
        <p class="text-muted mb-0">Delivery metrics, failure rate, and gateway credit consumption estimate.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('sms.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-chat-dots me-1"></i> View SMS Logs
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>
</div>

<!-- Date Filter Form -->
<div class="card shadow-sm mb-4 no-print">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.sms-usage') }}" class="row g-2 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0 fw-semibold">Date Range:</label>
            </div>
            <div class="col-auto">
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-auto">
                <span>to</span>
            </div>
            <div class="col-auto">
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Metrics Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-success border-4">
            <div class="text-muted small text-uppercase fw-semibold">Messages Sent</div>
            <h3 class="fw-bold text-success my-1">{{ $sentCount }}</h3>
            <small class="text-muted">Delivered to customers</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-danger border-4">
            <div class="text-muted small text-uppercase fw-semibold">Failed Sends</div>
            <h3 class="fw-bold text-danger my-1">{{ $failedCount }}</h3>
            <small class="text-muted">Network/gateway errors</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-warning border-4">
            <div class="text-muted small text-uppercase fw-semibold">Pending Queue</div>
            <h3 class="fw-bold text-warning my-1">{{ $pendingCount }}</h3>
            <small class="text-muted">Awaiting dispatch</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-primary border-4">
            <div class="text-muted small text-uppercase fw-semibold">Estimated Cost (PHP)</div>
            <h3 class="fw-bold text-primary my-1">₱{{ number_format($estimatedCost, 2) }}</h3>
            <small class="text-muted">@ ₱0.60 per cellular SMS</small>
        </div>
    </div>
</div>

<!-- Detailed Logs for Selected Range -->
<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold">SMS Traffic ({{ $startDate }} to {{ $endDate }})</span>
        <span class="badge bg-secondary">{{ $logs->count() }} Total Logs</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date/Time</th>
                    <th>Recipient</th>
                    <th>Template</th>
                    <th>Message</th>
                    <th>Provider</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $l)
                    <tr>
                        <td class="small">{{ $l->created_at->format('M d, Y h:i A') }}</td>
                        <td class="font-monospace small">{{ $l->phone }}</td>
                        <td><span class="badge bg-secondary">{{ $l->template_key }}</span></td>
                        <td class="small" style="max-width: 300px;">
                            <div class="text-truncate">{{ $l->message }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $l->provider }}</span></td>
                        <td>
                            @if($l->status === 'sent')
                                <span class="badge bg-success">Sent</span>
                            @elseif($l->status === 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No SMS logged in this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

