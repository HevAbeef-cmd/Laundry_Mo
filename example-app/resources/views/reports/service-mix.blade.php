@extends('layouts.app')

@section('title', 'Service Mix Report')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-pie-chart me-2 text-primary"></i>Service Mix Analysis</h3>
        <p class="text-muted mb-0">Breakdown of laundry services by revenue share and volume.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>
</div>

<!-- Date Filter Form -->
<div class="card shadow-sm mb-4 no-print">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.service-mix') }}" class="row g-2 align-items-center">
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

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold">Service Mix Breakdown ({{ $startDate }} to {{ $endDate }})</span>
        <span class="fw-bold text-primary">Total Revenue: ₱{{ number_format($totalRevenue, 2) }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Service Name</th>
                    <th class="text-center">Times Ordered</th>
                    <th class="text-center">Total Units / Weight</th>
                    <th class="text-end">Revenue (₱)</th>
                    <th class="text-end">Revenue Share</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grouped as $row)
                    @php
                        $percentage = $totalRevenue > 0 ? round(($row['total_revenue'] / $totalRevenue) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td class="fw-bold">{{ $row['service'] }}</td>
                        <td class="text-center"><span class="badge bg-secondary">{{ $row['count'] }}</span></td>
                        <td class="text-center">{{ number_format($row['total_qty'], 1) }}</td>
                        <td class="text-end fw-bold text-primary">₱{{ number_format($row['total_revenue'], 2) }}</td>
                        <td class="text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <span class="fw-semibold">{{ $percentage }}%</span>
                                <div class="progress" style="width: 80px; height: 8px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%;"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No service records found in this date range.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

