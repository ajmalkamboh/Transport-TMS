<div>
    <!-- Header -->
    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row flex-between-center g-2">
                <div class="col-md-auto">
                    <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-boxes me-2"></span>Inventory Items &amp; Masters</h5>
                    <p class="mb-0 fs-10 text-600">Fleet spare parts, tyres, lubricants, workshop consumables, and unit conversions.</p>
                </div>
                <div class="col-md-auto d-flex flex-wrap gap-2">
                    <button type="button" wire:click="openCreateItemModal" class="btn btn-primary btn-sm">
                        <span class="fas fa-plus me-1"></span>New Spare Part / Item
                    </button>
                    <button type="button" wire:click="$set('showCategoryModal', true)" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-folder-plus me-1"></span>Category
                    </button>
                    <button type="button" wire:click="$set('showUomModal', true)" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-balance-scale me-1"></span>Unit (UOM)
                    </button>
                    <button type="button" wire:click="$set('showConversionModal', true)" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-exchange-alt me-1"></span>Conversion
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

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-3 fs-10">
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'items')" class="nav-link {{ $activeTab === 'items' ? 'active fw-semi-bold' : '' }}">
                Inventory Items ({{ $items->total() }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'categories')" class="nav-link {{ $activeTab === 'categories' ? 'active fw-semi-bold' : '' }}">
                Categories ({{ $categories->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'uom')" class="nav-link {{ $activeTab === 'uom' ? 'active fw-semi-bold' : '' }}">
                Units of Measure ({{ $uoms->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'conversions')" class="nav-link {{ $activeTab === 'conversions' ? 'active fw-semi-bold' : '' }}">
                UOM Conversions ({{ $conversions->count() }})
            </button>
        </li>
    </ul>

    @if ($activeTab === 'items')
        <!-- Filters -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <div class="row g-2 align-items-center justify-content-between">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><span class="fas fa-search text-400"></span></span>
                            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search item code, name, SKU barcode..." class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select wire:model.live="categoryFilter" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Item Code &amp; Name</th>
                                <th>Category</th>
                                <th>Primary UOM</th>
                                <th class="text-end">Total On Hand</th>
                                <th class="text-end">Reorder Level</th>
                                <th class="text-end">Avg Cost (PKR)</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semi-bold text-900">{{ $item->name }}</div>
                                        <div class="fs-11 font-monospace text-primary">{{ $item->item_code }} @if($item->sku) &bull; SKU: {{ $item->sku }} @endif</div>
                                    </td>
                                    <td class="text-600">{{ $item->category?->name ?? 'General' }}</td>
                                    <td class="text-600">{{ $item->primaryUom?->name }} ({{ $item->primaryUom?->code }})</td>
                                    <td class="text-end fw-bold">
                                        {{ number_format($item->total_stock_on_hand, 2) }}
                                        @if($item->isLowStock())
                                            <span class="badge badge-subtle-danger rounded-pill ms-1">Low</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-600">{{ number_format($item->reorder_level, 2) }}</td>
                                    <td class="text-end font-monospace fw-medium">{{ number_format($item->average_cost, 2) }}</td>
                                    <td class="text-center">
                                        @if ($item->is_active)
                                            <span class="badge badge-subtle-success rounded-pill">Active</span>
                                        @else
                                            <span class="badge badge-subtle-secondary rounded-pill">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <button type="button" wire:click="editItem({{ $item->id }})" class="btn btn-falcon-default btn-sm py-0 px-2">
                                            <span class="fas fa-edit me-1"></span>Edit
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-500">No inventory items found. Click "New Spare Part / Item" to add one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($items->hasPages())
                <div class="card-footer bg-body-tertiary py-2">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'categories')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Category Code</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($categories as $cat)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $cat->code }}</td>
                                    <td class="fw-semi-bold">{{ $cat->name }}</td>
                                    <td class="text-600">{{ $cat->description ?? '-' }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">Active</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-500">No inventory categories created.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif ($activeTab === 'uom')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>UOM Code</th>
                                <th>Unit Name</th>
                                <th>Symbol</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($uoms as $u)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $u->code }}</td>
                                    <td class="fw-semi-bold">{{ $u->name }}</td>
                                    <td class="text-600">{{ $u->symbol ?? '-' }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">Active</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-500">No units of measurement created.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif ($activeTab === 'conversions')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>From Unit</th>
                                <th class="text-center">Equals</th>
                                <th>To Unit</th>
                                <th class="text-end">Conversion Factor</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($conversions as $conv)
                                <tr>
                                    <td class="fw-medium">1 {{ $conv->fromUom?->name }} ({{ $conv->fromUom?->code }})</td>
                                    <td class="text-center fw-bold text-500">=</td>
                                    <td class="fw-medium">{{ $conv->toUom?->name }} ({{ $conv->toUom?->code }})</td>
                                    <td class="text-end font-monospace fw-bold text-primary">{{ number_format($conv->conversion_factor, 4) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-500">No UOM conversions configured.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Item Modal -->
    @if ($showItemModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">{{ $isEditingItem ? 'Edit Spare Part / Item' : 'New Spare Part / Item' }}</h5>
                        <button type="button" wire:click="$set('showItemModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveItem">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Item Code *</label>
                                    <input type="text" wire:model="item_code" placeholder="e.g. FLT-001" class="form-control form-control-sm">
                                    @error('item_code') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">SKU / Barcode</label>
                                    <input type="text" wire:model="sku" placeholder="e.g. 8964000123" class="form-control form-control-sm">
                                    @error('sku') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Item / Part Name *</label>
                                    <input type="text" wire:model="name" placeholder="e.g. Fuel Filter Heavy Duty Donaldson" class="form-control form-control-sm">
                                    @error('name') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Category</label>
                                    <select wire:model="category_id" class="form-select form-select-sm">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Primary Unit of Measure (UOM) *</label>
                                    <select wire:model="primary_uom_id" class="form-select form-select-sm">
                                        <option value="">Select UOM</option>
                                        @foreach ($uoms as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code }})</option>
                                        @endforeach
                                    </select>
                                    @error('primary_uom_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Reorder Level *</label>
                                    <input type="number" step="0.01" wire:model="reorder_level" class="form-control form-control-sm">
                                    @error('reorder_level') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Safety Stock *</label>
                                    <input type="number" step="0.01" wire:model="safety_stock" class="form-control form-control-sm">
                                    @error('safety_stock') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Standard Cost (PKR)</label>
                                    <input type="number" step="0.01" wire:model="average_cost" class="form-control form-control-sm">
                                    @error('average_cost') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Preferred Supplier</label>
                                    <select wire:model="preferred_supplier_id" class="form-select form-select-sm">
                                        <option value="">Select Supplier</option>
                                        @foreach ($suppliers as $sup)
                                            <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Description / Specifications</label>
                                    <textarea wire:model="description" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" wire:model="is_active" id="item_active" class="form-check-input">
                                        <label for="item_active" class="form-check-label fs-10">Active for workshop and purchase operations</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showItemModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Item</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Category Modal -->
    @if ($showCategoryModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Add Inventory Category</h5>
                        <button type="button" wire:click="$set('showCategoryModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveCategory">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fs-10">Category Name *</label>
                                <input type="text" wire:model="category_name" placeholder="e.g. Lubricants & Oils" class="form-control form-control-sm">
                                @error('category_name') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fs-10">Category Code *</label>
                                <input type="text" wire:model="category_code" placeholder="e.g. LUB" class="form-control form-control-sm">
                                @error('category_code') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="form-label fs-10">Description</label>
                                <textarea wire:model="category_description" rows="2" class="form-control form-control-sm"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showCategoryModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- UOM Modal -->
    @if ($showUomModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Add Unit of Measurement (UOM)</h5>
                        <button type="button" wire:click="$set('showUomModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveUom">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fs-10">Unit Name *</label>
                                <input type="text" wire:model="uom_name" placeholder="e.g. Liters" class="form-control form-control-sm">
                                @error('uom_name') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fs-10">Code *</label>
                                <input type="text" wire:model="uom_code" placeholder="e.g. LTR" class="form-control form-control-sm">
                                @error('uom_code') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="form-label fs-10">Symbol</label>
                                <input type="text" wire:model="uom_symbol" placeholder="e.g. L" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showUomModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save UOM</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Conversion Modal -->
    @if ($showConversionModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Define Unit Conversion</h5>
                        <button type="button" wire:click="$set('showConversionModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveConversion">
                        <div class="modal-body">
                            <p class="fs-11 text-600 mb-3">Define rule: 1 [From Unit] = [Factor] &times; [To Unit] (e.g. 1 Drum = 208 Liters)</p>
                            <div class="mb-3">
                                <label class="form-label fs-10">From Unit *</label>
                                <select wire:model="from_uom_id" class="form-select form-select-sm">
                                    <option value="">Select From UOM</option>
                                    @foreach ($uoms as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code }})</option>
                                    @endforeach
                                </select>
                                @error('from_uom_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fs-10">Conversion Factor *</label>
                                <input type="number" step="0.0001" wire:model="conversion_factor" placeholder="e.g. 208" class="form-control form-control-sm">
                                @error('conversion_factor') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="form-label fs-10">To Unit *</label>
                                <select wire:model="to_uom_id" class="form-select form-select-sm">
                                    <option value="">Select To UOM</option>
                                    @foreach ($uoms as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->code }})</option>
                                    @endforeach
                                </select>
                                @error('to_uom_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showConversionModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Conversion</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
