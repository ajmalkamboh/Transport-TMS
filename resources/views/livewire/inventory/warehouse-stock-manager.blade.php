<div>
    <!-- Header -->
    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row flex-between-center g-2">
                <div class="col-md-auto">
                    <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-warehouse me-2"></span>Warehouse Stocks &amp; Multi-Location Inventory</h5>
                    <p class="mb-0 fs-10 text-600">Track real-time stock balances, warehouse storage, inter-warehouse transfers, and stock adjustments.</p>
                </div>
                <div class="col-md-auto d-flex flex-wrap gap-2">
                    <button type="button" wire:click="openCreateWarehouseModal" class="btn btn-primary btn-sm">
                        <span class="fas fa-plus me-1"></span>New Warehouse
                    </button>
                    <button type="button" wire:click="$set('showTransferModal', true)" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-exchange-alt me-1"></span>Transfer Stock
                    </button>
                    <button type="button" wire:click="$set('showAdjustmentModal', true)" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-sliders-h me-1"></span>Stock Adjustment / Count
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success border-0 d-flex align-items-center alert-dismissible fade show mb-3" role="alert">
            <div class="bg-success me-3 icon-item"><span class="fas fa-check-circle text-white fs-6"></span></div>
            <p class="mb-0 flex-1">{{ session('message') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger border-0 d-flex align-items-center alert-dismissible fade show mb-3" role="alert">
            <div class="bg-danger me-3 icon-item"><span class="fas fa-times-circle text-white fs-6"></span></div>
            <p class="mb-0 flex-1">{{ session('error') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-3 fs-10">
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'stock')" class="nav-link {{ $activeTab === 'stock' ? 'active fw-semi-bold' : '' }}">
                Stock Balances ({{ $stocks->total() }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'warehouses')" class="nav-link {{ $activeTab === 'warehouses' ? 'active fw-semi-bold' : '' }}">
                Warehouses ({{ $warehouses->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'transfers')" class="nav-link {{ $activeTab === 'transfers' ? 'active fw-semi-bold' : '' }}">
                Recent Transfers ({{ count($transfers) }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'adjustments')" class="nav-link {{ $activeTab === 'adjustments' ? 'active fw-semi-bold' : '' }}">
                Recent Adjustments ({{ count($adjustments) }})
            </button>
        </li>
    </ul>

    @if ($activeTab === 'stock')
        <!-- Filters -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <div class="row g-2 align-items-center justify-content-between">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><span class="fas fa-search text-400"></span></span>
                            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search item name or code..." class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select wire:model.live="selectedWarehouseId" class="form-select form-select-sm">
                            <option value="">All Warehouses</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stocks Table -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Warehouse</th>
                                <th>Item / Spare Part</th>
                                <th class="text-end">On Hand</th>
                                <th class="text-end">Allocated</th>
                                <th class="text-end">Available</th>
                                <th class="text-end">Avg Unit Cost</th>
                                <th class="text-end">Total Valuation</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($stocks as $stk)
                                <tr>
                                    <td>
                                        <div class="fw-semi-bold text-900">{{ $stk->warehouse?->name }}</div>
                                        <div class="fs-11 text-500 font-monospace">{{ $stk->warehouse?->code }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-900">{{ $stk->item?->name }}</div>
                                        <div class="fs-11 font-monospace text-primary">{{ $stk->item?->item_code }} &bull; {{ $stk->item?->primaryUom?->name }}</div>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($stk->quantity_on_hand, 2) }}</td>
                                    <td class="text-end text-600">{{ number_format($stk->quantity_allocated, 2) }}</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($stk->available_quantity, 2) }}</td>
                                    <td class="text-end font-monospace">PKR {{ number_format($stk->average_unit_cost, 2) }}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">PKR {{ number_format($stk->total_valuation, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-500">No warehouse stock balances recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($stocks->hasPages())
                <div class="card-footer bg-body-tertiary py-2">
                    {{ $stocks->links() }}
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'warehouses')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Warehouse Code</th>
                                <th>Warehouse Name</th>
                                <th>Branch</th>
                                <th>Contact Person</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($warehouses as $wh)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $wh->code }}</td>
                                    <td class="fw-semi-bold">
                                        {{ $wh->name }}
                                        @if ($wh->is_default)
                                            <span class="badge badge-subtle-info rounded-pill ms-1">Default</span>
                                        @endif
                                    </td>
                                    <td class="text-600">{{ $wh->branch?->name ?? 'Company-Wide' }}</td>
                                    <td class="text-600">{{ $wh->contact_person ?? '-' }} ({{ $wh->phone ?? '-' }})</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">Active</span></td>
                                    <td class="text-end">
                                        <button type="button" wire:click="editWarehouse({{ $wh->id }})" class="btn btn-falcon-default btn-sm py-0 px-2">
                                            <span class="fas fa-edit me-1"></span>Edit
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-500">No warehouses configured. Click "New Warehouse" to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif ($activeTab === 'transfers')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Transfer #</th>
                                <th>Date</th>
                                <th>From &rarr; To</th>
                                <th class="text-end">Total Value</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($transfers as $tr)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $tr->transfer_number }}</td>
                                    <td class="text-600">{{ $tr->transfer_date->format('d M Y') }}</td>
                                    <td class="fw-medium">{{ $tr->fromWarehouse?->name }} &rarr; {{ $tr->toWarehouse?->name }}</td>
                                    <td class="text-end font-monospace fw-bold">PKR {{ number_format($tr->total_cost, 2) }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">{{ ucfirst($tr->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-500">No stock transfers recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif ($activeTab === 'adjustments')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Adjustment #</th>
                                <th>Date</th>
                                <th>Warehouse</th>
                                <th>Type &amp; Reason</th>
                                <th class="text-end">Net Cost</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($adjustments as $adj)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $adj->adjustment_number }}</td>
                                    <td class="text-600">{{ $adj->adjustment_date->format('d M Y') }}</td>
                                    <td class="fw-medium">{{ $adj->warehouse?->name }}</td>
                                    <td><span class="fw-semi-bold text-uppercase fs-11">{{ $adj->adjustment_type }}:</span> {{ $adj->reason }}</td>
                                    <td class="text-end font-monospace fw-bold">PKR {{ number_format($adj->total_cost, 2) }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">{{ ucfirst($adj->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-500">No stock adjustments recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Warehouse Modal -->
    @if ($showWarehouseModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">{{ $isEditingWarehouse ? 'Edit Warehouse' : 'New Warehouse' }}</h5>
                        <button type="button" wire:click="$set('showWarehouseModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveWarehouse">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Code *</label>
                                    <input type="text" wire:model="warehouse_code" placeholder="e.g. WH-KHI-01" class="form-control form-control-sm">
                                    @error('warehouse_code') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Branch</label>
                                    <select wire:model="warehouse_branch_id" class="form-select form-select-sm">
                                        <option value="">Company-Wide / Central</option>
                                        @foreach ($branches as $br)
                                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Warehouse Name *</label>
                                    <input type="text" wire:model="warehouse_name" placeholder="e.g. Karachi Central Workshop Depot" class="form-control form-control-sm">
                                    @error('warehouse_name') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Contact Person</label>
                                    <input type="text" wire:model="warehouse_contact_person" placeholder="Store In-Charge" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Phone</label>
                                    <input type="text" wire:model="warehouse_phone" placeholder="0300-1234567" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Address / Location</label>
                                    <textarea wire:model="warehouse_address" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" wire:model="warehouse_is_default" id="wh_default" class="form-check-input">
                                        <label for="wh_default" class="form-check-label fs-10">Set as default warehouse</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showWarehouseModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Warehouse</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Transfer Modal -->
    @if ($showTransferModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Inter-Warehouse Stock Transfer</h5>
                        <button type="button" wire:click="$set('showTransferModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="executeTransfer">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Source Warehouse *</label>
                                    <select wire:model="transfer_from_warehouse_id" class="form-select form-select-sm">
                                        <option value="">Select Origin</option>
                                        @foreach ($warehouses as $wh)
                                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('transfer_from_warehouse_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Destination Warehouse *</label>
                                    <select wire:model="transfer_to_warehouse_id" class="form-select form-select-sm">
                                        <option value="">Select Destination</option>
                                        @foreach ($warehouses as $wh)
                                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('transfer_to_warehouse_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Inventory Item *</label>
                                    <select wire:model="transfer_item_id" class="form-select form-select-sm">
                                        <option value="">Select Item to Transfer</option>
                                        @foreach ($items as $it)
                                            <option value="{{ $it->id }}">{{ $it->name }} ({{ $it->item_code }})</option>
                                        @endforeach
                                    </select>
                                    @error('transfer_item_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Transfer Quantity *</label>
                                    <input type="number" step="0.01" wire:model="transfer_quantity" class="form-control form-control-sm">
                                    @error('transfer_quantity') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Transfer Dispatch Notes</label>
                                    <textarea wire:model="transfer_notes" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showTransferModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Dispatch Transfer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Adjustment Modal -->
    @if ($showAdjustmentModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Stock Adjustment &amp; Count Reconciliation</h5>
                        <button type="button" wire:click="$set('showAdjustmentModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="executeAdjustment">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Warehouse *</label>
                                    <select wire:model="adjustment_warehouse_id" class="form-select form-select-sm">
                                        <option value="">Select Warehouse</option>
                                        @foreach ($warehouses as $wh)
                                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('adjustment_warehouse_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Adjustment Type *</label>
                                    <select wire:model="adjustment_type" class="form-select form-select-sm">
                                        <option value="physical_count">Physical Stock Count</option>
                                        <option value="damage">Transit / Workshop Damage</option>
                                        <option value="wastage">Spillage / Wastage</option>
                                        <option value="gain">Surplus Found (Gain)</option>
                                        <option value="loss">Stock Loss / Shortage</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Inventory Item *</label>
                                    <select wire:model="adjustment_item_id" class="form-select form-select-sm">
                                        <option value="">Select Item</option>
                                        @foreach ($items as $it)
                                            <option value="{{ $it->id }}">{{ $it->name }} ({{ $it->item_code }})</option>
                                        @endforeach
                                    </select>
                                    @error('adjustment_item_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Actual Counted / New Quantity *</label>
                                    <input type="number" step="0.01" wire:model="adjustment_counted_quantity" class="form-control form-control-sm">
                                    @error('adjustment_counted_quantity') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Reason / Justification *</label>
                                    <input type="text" wire:model="adjustment_reason" placeholder="e.g. Annual physical count audit adjustment" class="form-control form-control-sm">
                                    @error('adjustment_reason') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showAdjustmentModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Post Adjustment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
