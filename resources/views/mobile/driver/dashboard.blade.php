@extends('layouts.mobile')

@section('content')
<!-- Driver Welcome Banner -->
<div class="card mb-3 overflow-hidden">
    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
    <div class="card-body position-relative p-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">Hello, {{ $user->name }}</h5>
                <div class="fs-11 text-600 mt-1">Driver Portal &bull; {{ $user->company?->name ?? 'Fleet Operations' }}</div>
            </div>
            <span class="badge badge-subtle-primary rounded-pill px-3 py-2 fs-11">
                {{ $activeTrips->count() }} Active
            </span>
        </div>
    </div>
</div>

<!-- Active / En-Route Trips Section -->
<div class="mb-3">
    <h6 class="fs-11 text-uppercase fw-bold text-600 mb-2 px-1">
        <span class="fas fa-shipping-fast me-1 text-primary"></span>Assigned / In-Transit Trips
    </h6>

    @forelse($activeTrips as $trip)
        <div class="card mb-3 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="font-monospace fw-bold text-primary fs-9">{{ $trip->trip_number }}</span>
                        <div class="fs-11 text-500">{{ \Carbon\Carbon::parse($trip->trip_date)->format('M d, Y') }}</div>
                    </div>
                    <span class="badge {{ $trip->trip_status === 'in_transit' ? 'badge-subtle-warning' : 'badge-subtle-info' }} rounded-pill">
                        {{ strtoupper(str_replace('_', ' ', $trip->trip_status)) }}
                    </span>
                </div>

                <div class="bg-body-tertiary rounded-2 p-2 my-2 fs-10 border">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-500">Route:</span>
                        <span class="fw-semi-bold">{{ $trip->origin_city ?? 'Origin' }} &rarr; {{ $trip->destination_city ?? 'Destination' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-500">Vehicle:</span>
                        <span class="font-monospace fw-medium">{{ $trip->primaryVehicle()?->registration_number ?? 'Assigned' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-500">Cargo:</span>
                        <span>{{ $trip->consignments->count() }} Consignment(s)</span>
                    </div>
                </div>

                <a href="{{ route('mobile.driver.trip.detail', $trip->id) }}" class="btn btn-primary btn-sm w-100 mt-1">
                    Open Trip Actions <span class="fas fa-arrow-right ms-1"></span>
                </a>
            </div>
        </div>
    @empty
        <div class="card text-center py-4">
            <div class="card-body">
                <span class="fas fa-truck text-400 fs-5 mb-2"></span>
                <p class="mb-1 fw-semi-bold fs-10">No active trips assigned right now.</p>
                <p class="fs-11 text-500 mb-0">Check back later or contact your fleet dispatcher.</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Recent Completed Trips -->
@if($completedTrips->isNotEmpty())
    <div class="mb-3">
        <h6 class="fs-11 text-uppercase fw-bold text-600 mb-2 px-1">
            <span class="fas fa-check-circle me-1 text-success"></span>Recent Completed Trips
        </h6>
        <div class="card">
            <div class="list-group list-group-flush fs-10">
                @foreach($completedTrips as $trip)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <div>
                            <div class="font-monospace fw-semi-bold">{{ $trip->trip_number }}</div>
                            <div class="fs-11 text-500">{{ $trip->origin_city }} &rarr; {{ $trip->destination_city }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-subtle-success">Completed</span>
                            <div class="fs-11 text-500 mt-1">{{ \Carbon\Carbon::parse($trip->actual_arrival)->format('M d') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection
