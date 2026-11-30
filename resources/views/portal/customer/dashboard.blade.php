@extends('layouts.app')

@section('title', 'Customer Portal Dashboard')

@section('content')
<!-- Header Card -->
<div class="card mb-3 overflow-hidden">
    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
    <div class="card-body position-relative py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h4 class="mb-1 text-primary fw-bold">Welcome, {{ $customer->name }}</h4>
                <p class="mb-0 fs-10 text-600">Customer Portal &bull; Track shipments, review invoices, and download Proof of Delivery (POD) slips.</p>
            </div>
            <div class="col-sm-auto">
                <a href="{{ route('portal.customer.consignments') }}" class="btn btn-primary btn-sm">
                    <span class="fas fa-shipping-fast me-1"></span>Track Shipments &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Grid -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Active In-Transit</h6>
                <div class="display-4 fs-5 fw-bold text-primary my-1">{{ $activeConsignmentsCount }}</div>
                <span class="fs-11 text-500">Consignments on road</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-2.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Delivered</h6>
                <div class="display-4 fs-5 fw-bold text-success my-1">{{ $deliveredCount }}</div>
                <span class="fs-11 text-500">Successfully received</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-3.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Pending Invoices</h6>
                <div class="display-4 fs-5 fw-bold text-warning my-1">{{ $unpaidInvoicesCount }}</div>
                <span class="fs-11 text-500">Awaiting payment</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-4.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Balance Due</h6>
                <div class="display-4 fs-6 fw-bold text-danger my-1">PKR {{ number_format($totalBalanceDue, 2) }}</div>
                <span class="fs-11 text-500">Total outstanding</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Consignments & Invoices -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0">Recent Consignments</h6>
                <a href="{{ route('portal.customer.consignments') }}" class="btn btn-link btn-sm px-0">View All &rarr;</a>
            </div>
            <div class="list-group list-group-flush fs-10">
                @forelse($recentConsignments as $cons)
                    <a href="{{ route('portal.customer.consignment.detail', $cons->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="font-monospace fw-bold text-primary">{{ $cons->consignment_number }}</span>
                            <div class="text-600 fs-11">{{ $cons->origin_city }} &rarr; {{ $cons->destination_city }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-subtle-info rounded-pill">
                                {{ strtoupper($cons->delivery_status ?? $cons->status ?? 'BOOKED') }}
                            </span>
                            <div class="fs-11 text-500 mt-1">{{ \Carbon\Carbon::parse($cons->created_at)->format('M d, Y') }}</div>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-500 fs-10">No shipments found.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0">Recent Invoices</h6>
                <a href="{{ route('portal.customer.invoices') }}" class="btn btn-link btn-sm px-0">View All &rarr;</a>
            </div>
            <div class="list-group list-group-flush fs-10">
                @forelse($recentInvoices as $inv)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="font-monospace fw-bold text-900">{{ $inv->invoice_number }}</span>
                            <div class="text-600 fs-11">Due: {{ \Carbon\Carbon::parse($inv->due_date)->format('M d, Y') }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-900">PKR {{ number_format($inv->balance_due, 2) }}</div>
                            <span class="badge {{ $inv->balance_due > 0 ? 'badge-subtle-danger' : 'badge-subtle-success' }} rounded-pill mt-1">
                                {{ $inv->balance_due > 0 ? 'UNPAID' : 'PAID' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-500 fs-10">No invoices generated yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
