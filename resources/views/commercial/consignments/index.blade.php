@extends('layouts.app')

@section('title', 'Consignments & Bilties (LR)')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-l me-3">
                            <div class="avatar-name rounded-circle bg-primary-subtle text-primary"><span class="fas fa-receipt"></span></div>
                        </div>
                        <div>
                            <h5 class="fw-bolder mb-0 text-primary">Consignment Notes & Bilties (Lorry Receipts)</h5>
                            <div class="fs-10 text-muted">Govern freight consignment notes, consignee information, packaging, split shipments, remaining undelivered quantities, and printable Bilties.</div>
                        </div>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('commercial.customers') }}" class="btn btn-falcon-default btn-sm me-1">
                            <i class="fas fa-users me-1"></i> Customer Accounts
                        </a>
                        <a href="{{ route('commercial.quotations') }}" class="btn btn-falcon-default btn-sm me-1">
                            <i class="fas fa-file-invoice me-1"></i> Freight Quotations
                        </a>
                        <a href="{{ route('commercial.bookings') }}" class="btn btn-falcon-default btn-sm">
                            <i class="fas fa-calendar-check me-1"></i> Cargo Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12">
        @livewire('commercial.consignment-manager')
    </div>
</div>
@endsection

