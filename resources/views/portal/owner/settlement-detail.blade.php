@extends('layouts.app')

@section('title', 'Settlement Statement - ' . $settlement->settlement_number)

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <div class="d-flex align-items-center gap-2">
                    <h4 class="mb-0 fw-bold font-monospace text-primary">{{ $settlement->settlement_number }}</h4>
                    <span class="badge rounded-pill {{ $settlement->balance_due <= 0 ? 'badge-subtle-success' : 'badge-subtle-warning' }}">
                        {{ strtoupper(str_replace('_', ' ', $settlement->status)) }}
                    </span>
                </div>
                <p class="mb-0 fs-10 text-600 mt-1">Trip Settlement Statement &amp; Breakdown</p>
            </div>
            <div class="col-sm-auto">
                <a href="{{ route('portal.owner.settlements') }}" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-arrow-left me-1"></span>Back to Settlements
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <span class="fs-11 text-600 fw-semi-bold text-uppercase">Agreed Freight</span>
                <div class="fs-7 fw-bold text-900 mt-1">PKR {{ number_format($settlement->agreed_owner_payable, 2) }}</div>
                <div class="fs-11 text-500 mt-1">Contract: {{ $settlement->contract?->contract_number ?? 'Negotiated' }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <span class="fs-11 text-danger fw-semi-bold text-uppercase">Total Deductions</span>
                <div class="fs-7 fw-bold text-danger mt-1">-PKR {{ number_format($settlement->approved_deductions, 2) }}</div>
                <div class="fs-11 text-500 mt-1">Advances: PKR {{ number_format($settlement->advances, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <span class="fs-11 text-primary fw-semi-bold text-uppercase">Net Payable</span>
                <div class="fs-7 fw-bold text-primary mt-1">PKR {{ number_format($settlement->net_payable, 2) }}</div>
                <div class="fs-11 text-500 mt-1">Settled on {{ \Carbon\Carbon::parse($settlement->settlement_date)->format('M d, Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <span class="fs-11 text-success fw-semi-bold text-uppercase">Balance Due</span>
                <div class="fs-7 fw-bold text-success mt-1">PKR {{ number_format($settlement->balance_due, 2) }}</div>
                <div class="fs-11 text-500 mt-1">Paid: PKR {{ number_format($settlement->paid_amount, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Settlement Details & Deductions -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0 fs-10 text-uppercase">Operational Information</h6>
            </div>
            <div class="card-body fs-10">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-600">Trip Reference:</span>
                    <span class="font-monospace fw-bold text-primary">{{ $settlement->trip?->trip_number ?? 'N/A' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-600">Vehicle:</span>
                    <span class="font-monospace fw-bold">{{ $settlement->vehicle?->registration_number ?? 'Attached' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-600">Vehicle Make/Model:</span>
                    <span>{{ $settlement->vehicle?->make ?? '' }} {{ $settlement->vehicle?->model ?? '' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-600">Trip Route:</span>
                    <span>{{ $settlement->trip?->origin_city ?? '-' }} &rarr; {{ $settlement->trip?->destination_city ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-600">Customer Freight Ref:</span>
                    <span>PKR {{ number_format($settlement->customer_freight_reference ?? 0, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0 fs-10 text-uppercase">Deductions &amp; Adjustments</h6>
            </div>
            <div class="card-body p-0">
                @if($settlement->deductions && $settlement->deductions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm fs-10 mb-0">
                            <thead class="bg-200">
                                <tr>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($settlement->deductions as $ded)
                                    <tr>
                                        <td class="fw-medium text-capitalize">{{ str_replace('_', ' ', $ded->deduction_type) }}</td>
                                        <td class="text-600">{{ $ded->description ?? '-' }}</td>
                                        <td class="text-end fw-bold text-danger">-PKR {{ number_format($ded->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="py-4 text-center fs-10 text-500">
                        No itemized deductions recorded on this settlement.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
