@extends('layouts.app')

@section('title', 'Vehicle Owner Portal')

@section('content')
<div class="card mb-3 overflow-hidden">
    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-2.png') }});"></div>
    <div class="card-body position-relative py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h4 class="mb-1 text-primary fw-bold">Welcome, {{ $owner->name }}</h4>
                <p class="mb-0 fs-10 text-600">Vehicle Owner Portal &bull; Monitor attached fleet, trip settlements, approved deductions, and ledger balances.</p>
            </div>
            <div class="col-sm-auto">
                <a href="{{ route('portal.owner.settlements') }}" class="btn btn-primary btn-sm">
                    <span class="fas fa-hand-holding-usd me-1"></span>View Settlements &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Metrics Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Attached Vehicles</h6>
                <div class="display-4 fs-5 fw-bold text-primary my-1">{{ $attachedVehiclesCount }}</div>
                <span class="fs-11 text-500">Total trucks registered</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-2.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Active Trips</h6>
                <div class="display-4 fs-5 fw-bold text-info my-1">{{ $activeTripsCount }}</div>
                <span class="fs-11 text-500">Currently in-transit</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-3.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Pending Settlements</h6>
                <div class="display-4 fs-5 fw-bold text-warning my-1">{{ $unsettledSettlementsCount }}</div>
                <span class="fs-11 text-500">Awaiting disbursement</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-4.png') }});"></div>
            <div class="card-body position-relative">
                <h6 class="text-600 text-uppercase fs-11">Payable Balance</h6>
                <div class="display-4 fs-6 fw-bold text-success my-1">PKR {{ number_format($totalPayableBalance, 2) }}</div>
                <span class="fs-11 text-500">Due from company</span>
            </div>
        </div>
    </div>
</div>

<!-- Attached Vehicles & Recent Settlements -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0">Your Vehicles</h6>
                <a href="{{ route('portal.owner.vehicles') }}" class="btn btn-link btn-sm px-0">All Vehicles &rarr;</a>
            </div>
            <div class="list-group list-group-flush fs-10">
                @forelse($vehicles as $veh)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="font-monospace fw-bold text-900">{{ $veh->registration_number }}</span>
                            <div class="text-600 fs-11">{{ $veh->make }} {{ $veh->model }} ({{ $veh->manufacturing_year }})</div>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-subtle-secondary rounded-pill">{{ strtoupper($veh->status) }}</span>
                            <div class="fs-11 text-500 mt-1">{{ number_format($veh->payload_capacity_tons, 1) }} Tons</div>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-500 fs-10">No attached vehicles registered.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0">Recent Trip Settlements</h6>
                <a href="{{ route('portal.owner.settlements') }}" class="btn btn-link btn-sm px-0">All Settlements &rarr;</a>
            </div>
            <div class="list-group list-group-flush fs-10">
                @forelse($recentSettlements as $stl)
                    <a href="{{ route('portal.owner.settlement.detail', $stl->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <div>
                            <span class="font-monospace fw-bold text-primary">{{ $stl->settlement_number }}</span>
                            <div class="text-600 fs-11">Vehicle: {{ $stl->vehicle?->registration_number ?? 'Attached' }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-900">PKR {{ number_format($stl->balance_due, 2) }}</div>
                            <span class="badge {{ $stl->balance_due > 0 ? 'badge-subtle-warning' : 'badge-subtle-success' }} rounded-pill mt-1">
                                {{ strtoupper(str_replace('_', ' ', $stl->status)) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-500 fs-10">No settlements generated yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
