@extends('layouts.app')

@section('title', 'Services & Price Catalog')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-tags me-2 text-primary"></i>Services & Price Catalog</h3>
        <p class="text-muted mb-0">Manage services, rates, minimum weight rules, and add-on supplies.</p>
    </div>
    <button type="button" class="btn btn-primary fw-semibold" id="openCreateServiceBtn">
        <i class="bi bi-plus-circle me-1"></i> Add New Service
    </button>
</div>

<article class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Service Name</th>
                    <th>Pricing Model</th>
                    <th>Base / Rate</th>
                    <th>Min Qty / Weight</th>
                    <th>Excess Rate</th>
                    <th>Unit</th>
                    <th>Supplies</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $s)
                    <tr class="{{ !$s->active ? 'table-secondary opacity-75' : '' }}">
                        <td class="fw-bold">{{ $s->name }}</td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">
                                {{ $s->pricing_type }}
                            </span>
                        </td>
                        <td class="fw-semibold">
                            @if($s->pricing_type === 'base_plus_excess')
                                Base: ₱{{ number_format($s->base_price, 2) }}
                            @else
                                ₱{{ number_format($s->rate > 0 ? $s->rate : $s->base_price, 2) }}
                            @endif
                        </td>
                        <td>
                            {{ $s->min_qty > 0 ? number_format($s->min_qty, 1) . ' ' . $s->unit_label : '—' }}
                        </td>
                        <td>
                            {{ $s->excess_rate > 0 ? '₱' . number_format($s->excess_rate, 2) . '/' . $s->unit_label : '—' }}
                        </td>
                        <td><span class="badge bg-secondary">{{ $s->unit_label }}</span></td>
                        <td>
                            @if($s->includes_supplies)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Included</span>
                            @else
                                <span class="badge bg-light text-muted border">No</span>
                            @endif
                        </td>
                        <td>
                            @if($s->active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-light border btn-edit-service"
                                    data-id="{{ $s->id }}"
                                    data-name="{{ $s->name }}"
                                    data-pricing-type="{{ $s->pricing_type }}"
                                    data-base-price="{{ $s->base_price }}"
                                    data-min-qty="{{ $s->min_qty }}"
                                    data-excess-rate="{{ $s->excess_rate }}"
                                    data-rate="{{ $s->rate }}"
                                    data-unit-label="{{ $s->unit_label }}"
                                    data-includes-supplies="{{ $s->includes_supplies ? '1' : '0' }}"
                                    data-active="{{ $s->active ? '1' : '0' }}"
                                    data-sort-order="{{ $s->sort_order }}"
                                    title="Edit Service">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('services.toggle', $s) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-light border {{ $s->active ? 'text-danger' : 'text-success' }}"
                                        title="{{ $s->active ? 'Deactivate' : 'Activate' }}">
                                        <i class="bi {{ $s->active ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('services.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete service \'{{ $s->name }}\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Delete Service">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</article>

<!-- Native Dialog: Create Service -->
<dialog id="createServiceDialog" class="p-0 border-0 rounded-3 shadow-lg" style="max-width: 600px; width: calc(100% - 2rem); overscroll-behavior: contain;">
    <div class="card border-0">
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-1 text-primary"></i> Add New Service</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('createServiceDialog').close()" aria-label="Close"></button>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Comforter / Bed Sheet Wash" autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pricing Model <span class="text-danger">*</span></label>
                    <select name="pricing_type" class="form-select" required>
                        <option value="base_plus_excess">base_plus_excess (e.g. ₱200 base for 7kg + ₱30/kg excess)</option>
                        <option value="per_kg_with_min">per_kg_with_min (e.g. ₱60/kg with 3kg minimum)</option>
                        <option value="per_piece">per_piece (e.g. Ironing ₱25/pc, Dry Clean ₱120/pc)</option>
                        <option value="fixed_per_load">fixed_per_load (e.g. Wash only ₱70/load)</option>
                        <option value="fixed_addon">fixed_addon (e.g. Extra soap/fabcon ₱15)</option>
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Base Price (₱)</label>
                        <input type="number" step="0.01" min="0" name="base_price" class="form-control" placeholder="0.00" value="0" inputmode="decimal">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Rate / Unit Price (₱)</label>
                        <input type="number" step="0.01" min="0" name="rate" class="form-control" placeholder="0.00" value="0" inputmode="decimal">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Min Qty / Weight</label>
                        <input type="number" step="0.01" min="0" name="min_qty" class="form-control" placeholder="0.00" value="0" inputmode="decimal">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Excess Rate (₱/unit)</label>
                        <input type="number" step="0.01" min="0" name="excess_rate" class="form-control" placeholder="0.00" value="0" inputmode="decimal">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Unit Label</label>
                        <input type="text" name="unit_label" class="form-control" value="kg" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                </div>

                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="includes_supplies" value="1" id="incSupplies">
                    <label class="form-check-label small fw-semibold" for="incSupplies">
                        Price already includes detergent and fabric conditioner supplies
                    </label>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('createServiceDialog').close()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm fw-semibold">Save Service</button>
            </div>
        </form>
    </div>
</dialog>

<!-- Native Dialog: Edit Service -->
<dialog id="editServiceDialog" class="p-0 border-0 rounded-3 shadow-lg" style="max-width: 600px; width: calc(100% - 2rem); overscroll-behavior: contain;">
    <div class="card border-0">
        <form id="editServiceForm" method="POST">
            @csrf
            @method('PUT')
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-pencil me-1 text-primary"></i> Edit Service</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('editServiceDialog').close()" aria-label="Close"></button>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pricing Model <span class="text-danger">*</span></label>
                    <select name="pricing_type" id="editPricingType" class="form-select" required>
                        <option value="base_plus_excess">base_plus_excess</option>
                        <option value="per_kg_with_min">per_kg_with_min</option>
                        <option value="per_piece">per_piece</option>
                        <option value="fixed_per_load">fixed_per_load</option>
                        <option value="fixed_addon">fixed_addon</option>
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Base Price (₱)</label>
                        <input type="number" step="0.01" min="0" name="base_price" id="editBasePrice" class="form-control" inputmode="decimal">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Rate / Unit Price (₱)</label>
                        <input type="number" step="0.01" min="0" name="rate" id="editRate" class="form-control" inputmode="decimal">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Min Qty / Weight</label>
                        <input type="number" step="0.01" min="0" name="min_qty" id="editMinQty" class="form-control" inputmode="decimal">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Excess Rate (₱/unit)</label>
                        <input type="number" step="0.01" min="0" name="excess_rate" id="editExcessRate" class="form-control" inputmode="decimal">
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Unit Label</label>
                        <input type="text" name="unit_label" id="editUnitLabel" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Sort Order</label>
                        <input type="number" name="sort_order" id="editSortOrder" class="form-control">
                    </div>
                </div>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="includes_supplies" value="1" id="editIncSupplies">
                    <label class="form-check-label small fw-semibold" for="editIncSupplies">
                        Price already includes supplies
                    </label>
                </div>

                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="active" value="1" id="editActive">
                    <label class="form-check-label small fw-semibold" for="editActive">
                        Active in Order Intake
                    </label>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('editServiceDialog').close()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm fw-semibold">Update Service</button>
            </div>
        </form>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const createDialog = document.getElementById('createServiceDialog');
    const openCreateBtn = document.getElementById('openCreateServiceBtn');
    if (createDialog && openCreateBtn) {
        openCreateBtn.addEventListener('click', () => createDialog.showModal());
        createDialog.addEventListener('click', (e) => {
            const rect = createDialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height
                && rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) createDialog.close();
        });
    }

    const editDialog = document.getElementById('editServiceDialog');
    const editForm = document.getElementById('editServiceForm');
    if (editDialog) {
        editDialog.addEventListener('click', (e) => {
            const rect = editDialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height
                && rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) editDialog.close();
        });
    }

    document.querySelectorAll('.btn-edit-service').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            editForm.action = `/services/${id}`;
            document.getElementById('editName').value = this.dataset.name;
            document.getElementById('editPricingType').value = this.dataset.pricingType;
            document.getElementById('editBasePrice').value = this.dataset.basePrice;
            document.getElementById('editMinQty').value = this.dataset.minQty;
            document.getElementById('editExcessRate').value = this.dataset.excessRate;
            document.getElementById('editRate').value = this.dataset.rate;
            document.getElementById('editUnitLabel').value = this.dataset.unitLabel;
            document.getElementById('editSortOrder').value = this.dataset.sortOrder;
            document.getElementById('editIncSupplies').checked = this.dataset.includesSupplies === '1';
            document.getElementById('editActive').checked = this.dataset.active === '1';

            if (editDialog) editDialog.showModal();
        });
    });
});
</script>
@endpush
