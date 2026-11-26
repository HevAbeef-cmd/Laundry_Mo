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
                        <td class="fw-bold text-dark">{{ $log->action }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $log->entity ?? '—' }}</span></td>
                        <td>{{ $log->entity_id ?? '—' }}</td>
                        <td class="small font-monospace" style="max-width: 300px;">
                            @if($log->meta)
                                {{ json_encode($log->meta) }}
                            @else
                                —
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
        <div class="card-footer bg-white py-3">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

