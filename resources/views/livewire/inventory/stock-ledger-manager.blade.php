<div>
    <!-- Header -->
    <div class="card mb-3">
        <div class="card-body py-3">
            <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-history me-2"></span>Stock Ledger &amp; Movement Audit Trail</h5>
            <p class="mb-0 fs-10 text-600">Immutable ledger of all inventory transactions, issues, receipts, transfers, and physical count reconciliations.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-sm-6 col-md-3">
                    <label class="form-label fs-11 mb-1 text-600">Warehouse</label>
                    <select wire:model.live="warehouseFilter" class="form-select form-select-sm">
                        <option value="">All Warehouses</option>
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 col-md-3">
                    <label class="form-label fs-11 mb-1 text-600">Spare Part / Item</label>
                    <select wire:model.live="itemFilter" class="form-select form-select-sm">
                        <option value="">All Items</option>
                        @foreach ($items as $it)
                            <option value="{{ $it->id }}">{{ $it->name }} ({{ $it->item_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 col-md-2">
                    <label class="form-label fs-11 mb-1 text-600">Transaction Type</label>
                    <select wire:model.live="typeFilter" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="grn">Goods Receipt (GRN)</option>
                        <option value="issue_maintenance">Issue to Job Card (Maintenance)</option>
                        <option value="transfer_in">Transfer In</option>
                        <option value="transfer_out">Transfer Out</option>
                        <option value="purchase_return">Purchase Return</option>
                        <option value="damage">Damage Write-off</option>
                        <option value="wastage">Wastage</option>
                        <option value="physical_count">Physical Count Adjustment</option>
                        <option value="opening_stock">Opening Stock</option>
                    </select>
                </div>

                <div class="col-sm-3 col-md-2">
                    <label class="form-label fs-11 mb-1 text-600">From Date</label>
                    <input type="date" wire:model.live="startDate" class="form-control form-control-sm">
                </div>

                <div class="col-sm-3 col-md-2">
                    <label class="form-label fs-11 mb-1 text-600">To Date</label>
                    <input type="date" wire:model.live="endDate" class="form-control form-control-sm">
                </div>
            </div>
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive scrollbar">
                <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                    <thead class="bg-200 text-900">
                        <tr>
                            <th>Date &amp; Ref</th>
                            <th>Warehouse</th>
                            <th>Item</th>
                            <th>Transaction Type</th>
                            <th class="text-end">In Qty</th>
                            <th class="text-end">Out Qty</th>
                            <th class="text-end">Unit Cost</th>
                            <th class="text-end">Total Value</th>
                            <th class="text-end">Balance Qty</th>
                            <th class="text-end">Balance Value</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @forelse ($entries as $e)
                            <tr>
                                <td>
                                    <div class="fw-semi-bold text-900">{{ $e->transaction_date->format('d M Y') }}</div>
                                    <div class="fs-11 font-monospace text-primary">{{ $e->reference_number ?? '-' }}</div>
                                </td>
                                <td>{{ $e->warehouse?->name }}</td>
                                <td>
                                    <div class="fw-medium text-900">{{ $e->item?->name }}</div>
                                    <div class="fs-11 font-monospace text-500">{{ $e->item?->item_code }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill
                                        @if(str_contains($e->transaction_type, 'issue') || str_contains($e->transaction_type, 'damage') || str_contains($e->transaction_type, 'loss'))
                                            badge-subtle-danger
                                        @elseif(str_contains($e->transaction_type, 'grn') || str_contains($e->transaction_type, 'gain') || str_contains($e->transaction_type, 'opening'))
                                            badge-subtle-success
                                        @else
                                            badge-subtle-info
                                        @endif
                                    ">
                                        {{ ucwords(str_replace('_', ' ', $e->transaction_type)) }}
                                    </span>
                                </td>
                                <td class="text-end font-monospace fw-bold text-success">
                                    {{ $e->quantity_in > 0 ? number_format($e->quantity_in, 2) : '-' }}
                                </td>
                                <td class="text-end font-monospace fw-bold text-danger">
                                    {{ $e->quantity_out > 0 ? number_format($e->quantity_out, 2) : '-' }}
                                </td>
                                <td class="text-end font-monospace">{{ number_format($e->unit_cost, 2) }}</td>
                                <td class="text-end font-monospace fw-bold">{{ number_format($e->total_cost, 2) }}</td>
                                <td class="text-end font-monospace fw-bold text-primary">{{ number_format($e->balance_quantity, 2) }}</td>
                                <td class="text-end font-monospace fw-bold text-primary">{{ number_format($e->balance_valuation, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-4 text-center text-500">No stock ledger entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($entries->hasPages())
            <div class="card-footer bg-body-tertiary py-2">
                {{ $entries->links() }}
            </div>
        @endif
    </div>
</div>
