<div>
    <!-- Header -->
    <div class="card mb-3">
        <div class="card-body py-3">
            <div class="row flex-between-center g-2">
                <div class="col-md-auto">
                    <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-shopping-cart me-2"></span>Procurement &amp; Trade Payables</h5>
                    <p class="mb-0 fs-10 text-600">Manage suppliers, purchase orders, goods receipt notes (GRN), supplier bills, and AP disbursements.</p>
                </div>
                <div class="col-md-auto d-flex flex-wrap gap-2">
                    <button type="button" wire:click="$set('showPoModal', true)" class="btn btn-primary btn-sm">
                        <span class="fas fa-plus me-1"></span>New Purchase Order
                    </button>
                    <button type="button" wire:click="openCreateSupplierModal" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-user-plus me-1"></span>New Supplier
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
            <button type="button" wire:click="$set('activeTab', 'orders')" class="nav-link {{ $activeTab === 'orders' ? 'active fw-semi-bold' : '' }}">
                Purchase Orders
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'grn')" class="nav-link {{ $activeTab === 'grn' ? 'active fw-semi-bold' : '' }}">
                Goods Receipts (GRN)
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'bills')" class="nav-link {{ $activeTab === 'bills' ? 'active fw-semi-bold' : '' }}">
                Supplier Bills
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'payments')" class="nav-link {{ $activeTab === 'payments' ? 'active fw-semi-bold' : '' }}">
                Supplier Payments
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'suppliers')" class="nav-link {{ $activeTab === 'suppliers' ? 'active fw-semi-bold' : '' }}">
                Trade Suppliers ({{ $suppliers->count() }})
            </button>
        </li>
    </ul>

    @if ($activeTab === 'orders')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>PO Number</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Destination Warehouse</th>
                                <th class="text-end">Total Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($purchaseOrders as $po)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $po->po_number }}</td>
                                    <td class="text-600">{{ $po->order_date->format('d M Y') }}</td>
                                    <td class="fw-semi-bold">{{ $po->supplier?->name }}</td>
                                    <td class="text-600">{{ $po->warehouse?->name }}</td>
                                    <td class="text-end font-monospace fw-bold">PKR {{ number_format($po->total_amount, 2) }}</td>
                                    <td class="text-center">
                                        @if ($po->status === 'approved')
                                            <span class="badge badge-subtle-info rounded-pill">Approved</span>
                                        @elseif ($po->status === 'received')
                                            <span class="badge badge-subtle-success rounded-pill">Received</span>
                                        @elseif ($po->status === 'partially_received')
                                            <span class="badge badge-subtle-warning rounded-pill">Partial</span>
                                        @else
                                            <span class="badge badge-subtle-secondary rounded-pill">Draft</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        @if ($po->status === 'draft')
                                            <button type="button" wire:click="approveOrder({{ $po->id }})" class="btn btn-falcon-success btn-sm py-0 px-2 me-1">Approve</button>
                                        @elseif (in_array($po->status, ['approved', 'partially_received']))
                                            <button type="button" wire:click="openReceivePoModal({{ $po->id }})" class="btn btn-falcon-primary btn-sm py-0 px-2 me-1">Receive GRN</button>
                                        @endif
                                        <a href="{{ route('print.purchase-order', $po->id) }}" target="_blank" class="btn btn-falcon-default btn-sm py-0 px-2">
                                            <span class="fas fa-print me-1"></span>Print
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-500">No purchase orders created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($purchaseOrders->hasPages())
                <div class="card-footer bg-body-tertiary py-2">
                    {{ $purchaseOrders->links() }}
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'grn')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>GRN #</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Warehouse</th>
                                <th>PO Reference</th>
                                <th class="text-end">Received Value</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($grns as $grn)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $grn->grn_number }}</td>
                                    <td class="text-600">{{ $grn->received_date->format('d M Y') }}</td>
                                    <td class="fw-semi-bold">{{ $grn->supplier?->name }}</td>
                                    <td class="text-600">{{ $grn->warehouse?->name }}</td>
                                    <td class="font-monospace text-600">{{ $grn->purchaseOrder?->po_number ?? '-' }}</td>
                                    <td class="text-end font-monospace fw-bold">PKR {{ number_format($grn->total_received_amount, 2) }}</td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" wire:click="openBillModalForGrn({{ $grn->id }})" class="btn btn-falcon-primary btn-sm py-0 px-2 me-1">Generate Bill</button>
                                        <a href="{{ route('print.goods-receipt', $grn->id) }}" target="_blank" class="btn btn-falcon-default btn-sm py-0 px-2">
                                            <span class="fas fa-print me-1"></span>Print
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-500">No goods receipts registered.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($grns->hasPages())
                <div class="card-footer bg-body-tertiary py-2">
                    {{ $grns->links() }}
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'bills')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Bill #</th>
                                <th>Date / Due</th>
                                <th>Supplier</th>
                                <th class="text-end">Total Amount</th>
                                <th class="text-end">Paid Amount</th>
                                <th class="text-end">Balance Due</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($bills as $b)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $b->bill_number }}</td>
                                    <td class="text-600">
                                        {{ $b->bill_date->format('d M Y') }}
                                        <div class="fs-11 text-danger">Due: {{ $b->due_date->format('d M Y') }}</div>
                                    </td>
                                    <td class="fw-semi-bold">{{ $b->supplier?->name }}</td>
                                    <td class="text-end font-monospace fw-bold">PKR {{ number_format($b->total_amount, 2) }}</td>
                                    <td class="text-end font-monospace text-success">PKR {{ number_format($b->paid_amount, 2) }}</td>
                                    <td class="text-end font-monospace fw-bold text-danger">PKR {{ number_format($b->balance_due, 2) }}</td>
                                    <td class="text-center">
                                        @if ($b->status === 'paid')
                                            <span class="badge badge-subtle-success rounded-pill">Paid</span>
                                        @elseif ($b->status === 'partially_paid')
                                            <span class="badge badge-subtle-warning rounded-pill">Partial</span>
                                        @else
                                            <span class="badge badge-subtle-danger rounded-pill">Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($b->balance_due > 0)
                                            <button type="button" wire:click="openPaymentModal({{ $b->id }})" class="btn btn-falcon-primary btn-sm py-0 px-2">Pay Bill</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-500">No supplier bills generated yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($bills->hasPages())
                <div class="card-footer bg-body-tertiary py-2">
                    {{ $bills->links() }}
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'payments')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Payment #</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Bill Reference</th>
                                <th>Payment Method</th>
                                <th class="text-end">Amount Paid</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($payments as $p)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $p->payment_number }}</td>
                                    <td class="text-600">{{ $p->payment_date->format('d M Y') }}</td>
                                    <td class="fw-semi-bold">{{ $p->supplier?->name }}</td>
                                    <td class="font-monospace text-600">{{ $p->bill?->bill_number ?? 'Direct Supplier Credit' }}</td>
                                    <td class="text-capitalize">{{ str_replace('_', ' ', $p->payment_method) }}</td>
                                    <td class="text-end font-monospace fw-bold text-success">PKR {{ number_format($p->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-500">No supplier payments recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($payments->hasPages())
                <div class="card-footer bg-body-tertiary py-2">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'suppliers')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Supplier Code</th>
                                <th>Name &amp; Contact</th>
                                <th>Phone &amp; Email</th>
                                <th>Terms</th>
                                <th class="text-end">Current AP Balance</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($suppliers as $s)
                                <tr>
                                    <td class="font-monospace fw-bold text-primary">{{ $s->code }}</td>
                                    <td>
                                        <div class="fw-semi-bold text-900">{{ $s->name }}</div>
                                        <div class="fs-11 text-500">{{ $s->contact_name ?? 'Vendor Representative' }}</div>
                                    </td>
                                    <td class="text-600">{{ $s->phone ?? '-' }} &bull; {{ $s->email ?? '-' }}</td>
                                    <td class="text-600">{{ $s->payment_terms_days }} Days Net</td>
                                    <td class="text-end font-monospace fw-bold text-danger">PKR {{ number_format($s->current_balance, 2) }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">Active</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-500">No trade suppliers registered yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Supplier Modal -->
    @if ($showSupplierModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Register Trade Supplier</h5>
                        <button type="button" wire:click="$set('showSupplierModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveSupplier">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Supplier Code *</label>
                                    <input type="text" wire:model="supplier_code" placeholder="e.g. SUP-001" class="form-control form-control-sm">
                                    @error('supplier_code') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Credit Terms (Days) *</label>
                                    <input type="number" wire:model="supplier_payment_terms_days" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Supplier / Company Name *</label>
                                    <input type="text" wire:model="supplier_name" placeholder="e.g. General Tyre & Rubber Co." class="form-control form-control-sm">
                                    @error('supplier_name') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Contact Person</label>
                                    <input type="text" wire:model="supplier_contact_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Phone</label>
                                    <input type="text" wire:model="supplier_phone" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Email</label>
                                    <input type="email" wire:model="supplier_email" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Tax / NTN Number</label>
                                    <input type="text" wire:model="supplier_tax_number" class="form-control form-control-sm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-10">Address</label>
                                    <textarea wire:model="supplier_address" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showSupplierModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Supplier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Purchase Order Modal -->
    @if ($showPoModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Create Purchase Order (PO)</h5>
                        <button type="button" wire:click="$set('showPoModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="savePurchaseOrder">
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Supplier *</label>
                                    <select wire:model="po_supplier_id" class="form-select form-select-sm">
                                        <option value="">Select Supplier</option>
                                        @foreach ($suppliers as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('po_supplier_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Destination Warehouse *</label>
                                    <select wire:model="po_warehouse_id" class="form-select form-select-sm">
                                        <option value="">Select Warehouse</option>
                                        @foreach ($warehouses as $wh)
                                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('po_warehouse_id') <span class="text-danger fs-11">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Order Date *</label>
                                    <input type="date" wire:model="po_order_date" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="card border mb-3">
                                <div class="card-header bg-body-tertiary py-2 d-flex flex-between-center">
                                    <h6 class="mb-0 fs-10">Order Items</h6>
                                    <button type="button" wire:click="addPoItemRow" class="btn btn-falcon-primary btn-sm py-0 px-2">+ Add Item</button>
                                </div>
                                <div class="card-body p-3">
                                    @foreach ($po_items as $index => $item)
                                        <div class="row g-2 align-items-center mb-2">
                                            <div class="col-md-5">
                                                <select wire:model="po_items.{{ $index }}.inventory_item_id" class="form-select form-select-sm">
                                                    <option value="">Select Item</option>
                                                    @foreach ($items as $it)
                                                        <option value="{{ $it->id }}">{{ $it->name }} ({{ $it->item_code }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" step="0.01" wire:model="po_items.{{ $index }}.quantity_ordered" placeholder="Qty" class="form-control form-control-sm">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" step="0.01" wire:model="po_items.{{ $index }}.unit_rate" placeholder="Rate (PKR)" class="form-control form-control-sm">
                                            </div>
                                            <div class="col-md-2 text-end">
                                                @if(count($po_items) > 1)
                                                    <button type="button" wire:click="removePoItemRow({{ $index }})" class="btn btn-falcon-danger btn-sm py-0 px-2">&times; Remove</button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label class="form-label fs-10">Notes / Remarks</label>
                                <input type="text" wire:model="po_notes" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showPoModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Purchase Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- GRN Modal -->
    @if ($showGrnModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Receive Goods (GRN)</h5>
                        <button type="button" wire:click="$set('showGrnModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveGoodsReceipt">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fs-10">Supplier Delivery Challan #</label>
                                <input type="text" wire:model="grn_challan_number" placeholder="e.g. DC-7896" class="form-control form-control-sm">
                            </div>

                            <div class="card border">
                                <div class="card-header bg-body-tertiary py-2">
                                    <h6 class="mb-0 fs-10">Items Being Received</h6>
                                </div>
                                <div class="card-body p-3">
                                    @foreach ($grn_items as $idx => $gi)
                                        <div class="row g-2 align-items-end mb-2 fs-10">
                                            <div class="col-md-6 fw-medium pb-1">{{ $gi['item_name'] ?? 'Item' }}</div>
                                            <div class="col-md-3">
                                                <label class="form-label fs-11 mb-1">Qty Received</label>
                                                <input type="number" step="0.01" wire:model="grn_items.{{ $idx }}.quantity_received" class="form-control form-control-sm">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fs-11 mb-1">Unit Rate (PKR)</label>
                                                <input type="number" step="0.01" wire:model="grn_items.{{ $idx }}.unit_rate" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showGrnModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Confirm Goods Receipt</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Bill Modal -->
    @if ($showBillModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Generate Supplier Bill</h5>
                        <button type="button" wire:click="$set('showBillModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveSupplierBill">
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Supplier Invoice / Bill # *</label>
                                    <input type="text" wire:model="bill_number" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Bill Date *</label>
                                    <input type="date" wire:model="bill_date" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-10">Due Date *</label>
                                    <input type="date" wire:model="bill_due_date" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="card border mb-3">
                                <div class="card-header bg-body-tertiary py-2">
                                    <h6 class="mb-0 fs-10">Bill Lines</h6>
                                </div>
                                <div class="list-group list-group-flush fs-10">
                                    @foreach ($bill_items as $bi)
                                        <div class="list-group-item d-flex justify-content-between py-2">
                                            <span>{{ $bi['description'] }} (&times; {{ $bi['quantity'] }})</span>
                                            <span class="font-monospace fw-bold">PKR {{ number_format($bi['quantity'] * $bi['unit_rate'], 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="alert alert-info border-0 fs-10 py-2 mb-0">
                                Notice: Generating this bill will post to General Ledger:
                                <strong>Dr. 1300-SPARES-INVENTORY (Asset)</strong> and <strong>Cr. 2110-ACCOUNTS-PAYABLE-SUPPLIERS (Liability)</strong>.
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showBillModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Post Bill</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Payment Modal -->
    @if ($showPaymentModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-body-tertiary">
                        <h5 class="modal-title">Record Supplier Payment</h5>
                        <button type="button" wire:click="$set('showPaymentModal', false)" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="saveSupplierPayment">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fs-10">Amount (PKR) *</label>
                                <input type="number" step="0.01" wire:model="payment_amount" class="form-control form-control-sm">
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Payment Method *</label>
                                    <select wire:model="payment_method" class="form-select form-select-sm">
                                        <option value="bank_transfer">Bank Transfer</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="cash">Cash</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-10">Payment Date *</label>
                                    <input type="date" wire:model="payment_date" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div>
                                <label class="form-label fs-10">Cheque / Reference #</label>
                                <input type="text" wire:model="payment_reference" placeholder="e.g. CHQ-990812" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="modal-footer bg-body-tertiary py-2">
                            <button type="button" wire:click="$set('showPaymentModal', false)" class="btn btn-falcon-default btn-sm">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Post Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
