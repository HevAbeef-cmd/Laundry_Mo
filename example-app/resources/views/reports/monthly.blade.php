@extends('layouts.app')

@section('title', 'Monthly Sales Report')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-calendar-month me-2 text-primary"></i>Monthly Sales Report</h3>
        <p class="text-muted mb-0">Monthly revenue summary, daily trends, and volume totals.</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('reports.monthly', ['year' => $year, 'month' => $month, 'export_csv' => 1]) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>
</div>

<!-- Month / Year Selector -->
<div class="card shadow-sm mb-4 no-print">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.monthly') }}" class="row g-2 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0 fw-semibold">Select Month & Year:</label>
            </div>
            <div class="col-auto">
                <select name="month" class="form-select pe-5" style="min-width: 145px;">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-auto">
                <select name="year" class="form-select pe-5" style="min-width: 105px;">
                    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-primary border-4">
            <div class="text-muted small text-uppercase fw-semibold">Total Monthly Sales</div>
            <h3 class="fw-bold text-primary my-1">₱{{ number_format($totalSales, 2) }}</h3>
            <small class="text-muted">Total value of orders</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-success border-4">
            <div class="text-muted small text-uppercase fw-semibold">Payments Collected</div>
            <h3 class="fw-bold text-success my-1">₱{{ number_format($totalPayments, 2) }}</h3>
            <small class="text-muted">Cash & e-wallets collected</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-info border-4">
            <div class="text-muted small text-uppercase fw-semibold">Total Orders Placed</div>
            <h3 class="fw-bold text-dark my-1">{{ $totalOrders }}</h3>
            <small class="text-muted">Successful orders</small>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-light border-start border-warning border-4">
            <div class="text-muted small text-uppercase fw-semibold">Average Order Value</div>
            <h3 class="fw-bold text-dark my-1">₱{{ number_format($avgOrderValue, 2) }}</h3>
            <small class="text-muted">Per customer transaction</small>
        </div>
    </div>
</div>

<!-- Daily Breakdown Table -->
<div class="card shadow-sm">
    <div class="card-header bg-transparent">
        <span class="fw-bold"><i class="bi bi-table me-1 text-primary"></i> Daily Sales Breakdown for {{ date('F Y', mktime(0, 0, 0, $month, 10, $year)) }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0 text-center">
            <thead class="table-light">
                <tr>
                    <th>Day</th>
                    <th>Date</th>
                    <th>Orders Count</th>
                    <th class="text-end">Sales (₱)</th>
                    <th class="text-end">Collections (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyData as $row)
                    <tr class="{{ $row['orders_count'] > 0 ? '' : 'text-muted' }}">
                        <td><strong>{{ $row['day'] }}</strong></td>
                        <td>{{ $row['date'] }}</td>
                        <td>
                            @if($row['orders_count'] > 0)
                                <span class="badge bg-primary">{{ $row['orders_count'] }}</span>
                            @else
                                0
                            @endif
                        </td>
                        <td class="text-end {{ $row['sales'] > 0 ? 'fw-bold text-primary' : '' }}">
                            ₱{{ number_format($row['sales'], 2) }}
                        </td>
                        <td class="text-end {{ $row['payments'] > 0 ? 'fw-bold text-success' : '' }}">
                            ₱{{ number_format($row['payments'], 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

