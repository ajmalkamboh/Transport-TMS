@extends('layouts.app')

@section('title', 'Invoices & Statements')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-file-invoice-dollar me-2"></span>Invoices &amp; Statements</h5>
                <p class="mb-0 fs-10 text-600">View billed transport invoices, balances due, and payment terms.</p>
            </div>
            <div class="col-sm-auto text-sm-end">
                <span class="fs-11 text-600 text-uppercase fw-semi-bold">Total Outstanding</span>
                <h4 class="fw-bold text-danger mb-0">PKR {{ number_format($totalBalance, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Filter Pills -->
<div class="card mb-3">
    <div class="card-body py-2 d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('portal.customer.invoices') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-falcon-default' }}">All</a>
        <a href="{{ route('portal.customer.invoices', ['status' => 'unpaid']) }}" class="btn btn-sm {{ request('status') === 'unpaid' ? 'btn-danger' : 'btn-falcon-default' }}">Unpaid / Overdue</a>
        <a href="{{ route('portal.customer.invoices', ['status' => 'paid']) }}" class="btn btn-sm {{ request('status') === 'paid' ? 'btn-success' : 'btn-falcon-default' }}">Paid</a>
        <a href="{{ route('portal.customer.dashboard') }}" class="btn btn-falcon-default btn-sm ms-auto"><span class="fas fa-arrow-left me-1"></span>Portal Home</a>
    </div>
</div>

<!-- Invoices Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                <thead class="bg-200 text-900">
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Due Date</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-end">Paid Amount</th>
                        <th class="text-end">Balance Due</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="font-monospace fw-bold text-primary">{{ $inv->invoice_number }}</td>
                            <td>{{ \Carbon\Carbon::parse($inv->invoice_date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($inv->due_date)->format('M d, Y') }}</td>
                            <td class="text-end fw-medium">PKR {{ number_format($inv->total_amount, 2) }}</td>
                            <td class="text-end text-success fw-medium">PKR {{ number_format($inv->paid_amount, 2) }}</td>
                            <td class="text-end fw-bold text-danger">PKR {{ number_format($inv->balance_due, 2) }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $inv->balance_due <= 0 ? 'badge-subtle-success' : 'badge-subtle-danger' }}">
                                    {{ $inv->balance_due <= 0 ? 'PAID' : 'UNPAID' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-500">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer bg-body-tertiary py-2">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection
