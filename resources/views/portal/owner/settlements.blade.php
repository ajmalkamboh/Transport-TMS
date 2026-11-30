@extends('layouts.app')

@section('title', 'Trip Settlements - Owner Portal')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-hand-holding-usd me-2"></span>Trip Settlements &amp; Payables</h5>
                <p class="mb-0 fs-10 text-600">Breakdown of agreed owner freight, deductions, advance recoveries, and net balance payable.</p>
            </div>
            <div class="col-sm-auto text-sm-end">
                <span class="fs-11 text-600 text-uppercase fw-semi-bold">Total Payable Due</span>
                <h4 class="fw-bold text-success mb-0">PKR {{ number_format($totalBalanceDue, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                <thead class="bg-200 text-900">
                    <tr>
                        <th>Settlement #</th>
                        <th>Date</th>
                        <th>Vehicle</th>
                        <th class="text-end">Agreed Freight</th>
                        <th class="text-end">Deductions</th>
                        <th class="text-end">Advances</th>
                        <th class="text-end">Net Payable</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Balance Due</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse($settlements as $stl)
                        <tr>
                            <td class="font-monospace fw-bold">
                                <a href="{{ route('portal.owner.settlement.detail', $stl->id) }}">{{ $stl->settlement_number }}</a>
                            </td>
                            <td class="text-600">{{ \Carbon\Carbon::parse($stl->settlement_date)->format('M d, Y') }}</td>
                            <td class="font-monospace">{{ $stl->vehicle?->registration_number ?? 'Attached' }}</td>
                            <td class="text-end fw-medium">PKR {{ number_format($stl->agreed_owner_payable, 2) }}</td>
                            <td class="text-end text-danger">-{{ number_format($stl->approved_deductions, 2) }}</td>
                            <td class="text-end text-warning">-{{ number_format($stl->advances, 2) }}</td>
                            <td class="text-end fw-bold">PKR {{ number_format($stl->net_payable, 2) }}</td>
                            <td class="text-end text-success fw-semi-bold">PKR {{ number_format($stl->paid_amount, 2) }}</td>
                            <td class="text-end fw-bold text-primary">PKR {{ number_format($stl->balance_due, 2) }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $stl->balance_due <= 0 ? 'badge-subtle-success' : 'badge-subtle-warning' }}">
                                    {{ strtoupper(str_replace('_', ' ', $stl->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-4 text-center text-500">No owner settlements found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($settlements->hasPages())
        <div class="card-footer bg-body-tertiary py-2">
            {{ $settlements->links() }}
        </div>
    @endif
</div>
@endsection
