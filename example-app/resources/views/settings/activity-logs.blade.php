@extends('layouts.app')

@section('title', 'System Activity Logs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-clock-history me-2 text-primary"></i>System Activity Logs</h3>
        <p class="text-muted mb-0">Comprehensive audit trail of staff actions, logins, status updates, and modifications.</p>
    </div>
    <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-sliders me-1"></i> Settings
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Entity</th>
                    <th>Entity ID</th>
                    <th>Metadata / Context</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="small text-muted">{{ $log->created_at->format('M d, Y h:i:s A') }}</td>
                        <td>
                            @if($log->user)
                                <span class="fw-semibold">{{ $log->user->name }}</span>
                                <span class="badge {{ $log->user->role === 'owner' ? 'bg-danger' : 'bg-secondary' }} ms-1">
                                    {{ ucfirst($log->user->role) }}
                                </span>
                            @else
                                <span class="text-muted">System / Public</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $log->action }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $log->entity ?? '—' }}</span></td>
                        <td>{{ $log->entity_id ?? '—' }}</td>
                        <td class="small" style="min-width: 220px;">
                            @if(is_array($log->meta) && count($log->meta) > 0)
                                @php $meta = $log->meta; @endphp
                                <div class="d-flex flex-wrap align-items-center gap-1">
                                    @if(isset($meta['from'], $meta['to']))
                                        <span class="badge bg-surface-elevated text-body border fw-normal">
                                            {{ ucwords(str_replace('_', ' ', $meta['from'])) }}
                                        </span>
                                        <i class="bi bi-arrow-right text-muted"></i>
                                        <span class="badge bg-surface-elevated text-body border fw-semibold">
                                            {{ ucwords(str_replace('_', ' ', $meta['to'])) }}
                                        </span>
                                        @php unset($meta['from'], $meta['to']); @endphp
                                    @endif

                                    @foreach($meta as $key => $val)
                                        @php
                                            $label = ucwords(str_replace('_', ' ', $key));
                                            $moneyKeys = ['amount', 'total', 'new_balance', 'balance', 'subtotal', 'discount', 'express_fee'];
                                            if (is_array($val)) {
                                                $display = implode(', ', $val);
                                            } elseif (in_array($key, $moneyKeys, true) && is_numeric($val)) {
                                                $display = '₱' . number_format((float)$val, 2);
                                            } elseif ($key === 'method') {
                                                $display = ucwords(str_replace('_', ' ', (string)$val));
                                            } else {
                                                $display = (string)$val;
                                            }
                                        @endphp
                                        <span class="badge bg-surface-elevated text-body border fw-normal text-wrap text-start">
                                            <span class="text-muted">{{ $label }}:</span> <strong>{{ $display }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No activity records logged yet.</td>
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
</div>
@endsection

