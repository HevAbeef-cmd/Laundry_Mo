@extends('layouts.app')

@section('title', 'Customers Directory')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold mb-1"><i class="bi bi-people me-2 text-primary"></i>Customers Directory</h3>
        <p class="text-muted mb-0">Manage customer records, contact numbers, and SMS notification preferences.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('customers.create') }}" class="btn btn-primary fw-semibold w-100 w-md-auto">
            <i class="bi bi-person-plus me-1"></i> Register New Customer
        </a>
    </div>
</div>

<!-- Semantic Search Form -->
<search class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('customers.index') }}" class="row g-2">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control" enterkeyhint="search" placeholder="Search by customer name or phone number..." value="{{ $search }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">Search</button>
                @if($search)
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary" title="Clear Search"><i class="bi bi-x-circle"></i></a>
                @endif
            </div>
        </form>
    </div>
</search>

<!-- Mobile Customers Cards -->
<div class="d-md-none d-flex flex-column gap-2 mb-3">
    @forelse($customers as $customer)
        <article class="card shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <a href="{{ route('customers.show', $customer) }}" class="fw-bold text-decoration-none fs-6">{{ $customer->name }}</a>
                        <div>
                            <a href="tel:{{ $customer->phone }}" class="small font-monospace text-muted text-decoration-none">
                                <i class="bi bi-telephone"></i> {{ $customer->phone }}
                            </a>
                        </div>
                        @if($customer->address)
                            <div class="small text-muted">{{ $customer->address }}</div>
                        @endif
                    </div>
                    <span class="badge bg-primary rounded-pill">{{ $customer->orders_count }} orders</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('orders.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                        <i class="bi bi-cart-plus"></i> New Order
                    </a>
                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-light border">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-light border">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete customer {{ $customer->name }} and their history?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Customer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="card shadow-sm p-4 text-center text-muted">
            <i class="bi bi-people fs-1 d-block mb-2"></i>
            No customer records found.
        </div>
    @endforelse
</div>

<article class="card shadow-sm">
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Customer Name</th>
                    <th>Phone Number</th>
                    <th>Address</th>
                    <th>SMS Consent</th>
                    <th class="text-center">Total Orders</th>
                    <th>Registered</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>
                            <a href="{{ route('customers.show', $customer) }}" class="fw-bold text-decoration-none">
                                {{ $customer->name }}
                            </a>
                        </td>
                        <td>
                            <span class="font-monospace">{{ $customer->phone }}</span>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $customer->address ?? '—' }}</span>
                        </td>
                        <td>
                            @if($customer->sms_consent)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1"></i> Subscribed
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border">
                                    <i class="bi bi-x-circle me-1"></i> Opted Out
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary rounded-pill">{{ $customer->orders_count }}</span>
                        </td>
                        <td class="small text-muted">{{ $customer->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('orders.create', ['customer_id' => $customer->id]) }}" class="btn btn-outline-primary px-3" title="Create Order for this Customer">
                                    <i class="bi bi-cart-plus fs-6 me-1"></i> New Order
                                </a>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-light border px-3" title="View Profile">
                                    <i class="bi bi-eye fs-6"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-light border px-3" title="Edit">
                                    <i class="bi bi-pencil fs-6"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete customer {{ $customer->name }} and their history?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger px-3" title="Delete Customer">
                                        <i class="bi bi-trash fs-6"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            No customer records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($customers->hasPages())
        <div class="card-footer bg-transparent py-3">
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    @endif
</article>
@endsection
