@extends('layouts.app')

@section('title', 'SMS Notifications & Logs')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold mb-1"><i class="bi bi-chat-dots me-2 text-primary"></i>SMS Notifications & Logs</h3>
        <p class="text-muted mb-0">Real-time log of customer cellular SMS text updates and delivery status.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <form action="{{ route('sms.clear-all') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear ALL SMS logs?');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Clear All SMS Logs
            </button>
        </form>
        <a href="{{ route('reports.sms-usage') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-graph-up me-1"></i> SMS Usage & Cost Analysis
        </a>
    </div>
</div>

<!-- Status Tabs -->
<ul class="nav nav-pills mobile-scroll-pills mb-3 border-bottom pb-3 gap-1">
    <li class="nav-item">
        <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('sms.index', ['status' => 'all', 'search' => $search]) }}">
            All Messages <span class="badge {{ $status === 'all' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $counts['all'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'sent' ? 'active' : '' }}" href="{{ route('sms.index', ['status' => 'sent', 'search' => $search]) }}">
            Sent Successfully <span class="badge {{ $status === 'sent' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $counts['sent'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'failed' ? 'active' : '' }}" href="{{ route('sms.index', ['status' => 'failed', 'search' => $search]) }}">
            Failed Deliveries <span class="badge {{ $status === 'failed' ? 'bg-secondary-subtle text-body' : 'bg-danger' }} ms-1">{{ $counts['failed'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('sms.index', ['status' => 'pending', 'search' => $search]) }}">
            Pending <span class="badge {{ $status === 'pending' ? 'bg-secondary-subtle text-body' : 'bg-body-secondary text-body' }} ms-1">{{ $counts['pending'] }}</span>
        </a>
    </li>
</ul>

<!-- Semantic Search Form -->
<search class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('sms.index') }}" class="row g-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control" enterkeyhint="search" placeholder="Search by recipient phone, message text, or Order #..." value="{{ $search }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">Search</button>
                @if($search || $status !== 'all')
                    <a href="{{ route('sms.index') }}" class="btn btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                @endif
            </div>
        </form>
    </div>
</search>

<article class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>Order #</th>
                    <th>Recipient</th>
                    <th>Trigger</th>
                    <th>Message Text (under 160 chars)</th>
                    <th>Provider</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $sms)
                    <tr>
                        <td class="small text-muted">{{ $sms->created_at->format('M d, Y h:i A') }}</td>
                        <td>
                            @if($sms->order)
                                <a href="{{ route('orders.show', $sms->order) }}" class="fw-bold text-decoration-none">
                                    {{ $sms->order->order_no }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="font-monospace small fw-semibold">{{ $sms->phone }}</div>
                            <small class="text-muted">{{ $sms->customer->name ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $sms->template_key }}</span>
                        </td>
                        <td style="max-width: 320px;">
                            <div class="small text-break">{{ $sms->message }}</div>
                            @if($sms->error)
                                <div class="text-danger small mt-1"><i class="bi bi-x-circle me-1"></i>Error: {{ $sms->error }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border font-monospace">
                                {{ $sms->provider }}
                            </span>
                            @if($sms->provider_ref)
                                <div class="text-muted small font-monospace">{{ $sms->provider_ref }}</div>
                            @endif
                        </td>
                        <td>
                            @if($sms->status === 'sent')
                                <span class="badge bg-success">Sent</span>
                            @elseif($sms->status === 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('sms.resend', $sms) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Resend SMS">
                                    <i class="bi bi-arrow-repeat me-1"></i> Resend
                                </button>
                            </form>
                            <form action="{{ route('sms.destroy', $sms) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this SMS log entry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Log">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-left-dots fs-1 d-block mb-2"></i>
                            No SMS logs found matching the filter criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="card-footer bg-transparent py-3">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</article>
@endsection
