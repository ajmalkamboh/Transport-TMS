@extends('layouts.app')

@section('title', 'Consignment Detail - ' . $consignment->consignment_number)

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <div class="d-flex align-items-center gap-2">
                    <h4 class="mb-0 fw-bold font-monospace text-primary">{{ $consignment->consignment_number }}</h4>
                    <span class="badge rounded-pill {{ in_array($consignment->delivery_status, ['delivered', 'delivered_full']) ? 'badge-subtle-success' : 'badge-subtle-info' }}">
                        {{ strtoupper($consignment->delivery_status ?? $consignment->status ?? 'BOOKED') }}
                    </span>
                </div>
                <p class="mb-0 fs-10 text-600 mt-1">{{ $consignment->origin_city }} &rarr; {{ $consignment->destination_city }}</p>
            </div>
            <div class="col-sm-auto">
                <a href="{{ route('portal.customer.consignments') }}" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-arrow-left me-1"></span>Back to Consignments
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Overview Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0 fs-10 text-uppercase"><span class="fas fa-box me-2 text-primary"></span>Cargo Details</h6>
            </div>
            <div class="card-body fs-10">
                <div class="mb-1"><span class="text-600">Packages:</span> <strong>{{ $consignment->package_count }}</strong></div>
                <div class="mb-1"><span class="text-600">Weight:</span> <strong>{{ number_format($consignment->weight_kg) }} kg</strong></div>
                <div><span class="text-600">Description:</span> {{ $consignment->goods_description ?? $consignment->cargo_description ?? 'General Cargo' }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0 fs-10 text-uppercase"><span class="fas fa-map-pin me-2 text-success"></span>Delivery Status</h6>
            </div>
            <div class="card-body fs-10">
                <div class="mb-1"><span class="text-600">Receiver:</span> <strong>{{ $consignment->consignee_name ?? 'Pending' }}</strong></div>
                <div class="mb-1"><span class="text-600">Delivery Address:</span> {{ $consignment->consignee_address ?? 'Customer Hub' }}</div>
                <div><span class="text-600">Delivered At:</span> {{ $consignment->delivered_at ? \Carbon\Carbon::parse($consignment->delivered_at)->format('M d, Y h:i A') : 'In-Transit' }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0 fs-10 text-uppercase"><span class="fas fa-satellite-dish me-2 text-info"></span>Live Telemetry &amp; GPS</h6>
            </div>
            <div class="card-body fs-10">
                @if($latestLocation)
                    <div class="mb-1"><span class="text-600">Lat/Long:</span> {{ $latestLocation->latitude }}, {{ $latestLocation->longitude }}</div>
                    <div class="mb-1"><span class="text-600">Speed:</span> {{ $latestLocation->speed_kmh }} km/h</div>
                    <div><span class="text-600">Last Ping:</span> {{ \Carbon\Carbon::parse($latestLocation->recorded_at)->diffForHumans() }}</div>
                @else
                    <div class="text-500 fst-italic">No GPS device or active signal attached to this trip.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- En-Route Milestones & Proof of Delivery -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0"><span class="fas fa-stream me-2 text-primary"></span>Tracking Timeline &amp; Checkpoints</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3 fs-10">
                    <span class="badge badge-subtle-success rounded-circle p-2 me-3"><span class="fas fa-check"></span></span>
                    <div>
                        <div class="fw-bold text-900">Consignment Booked</div>
                        <div class="text-500 fs-11">{{ \Carbon\Carbon::parse($consignment->created_at)->format('M d, Y h:i A') }}</div>
                    </div>
                </div>

                @if($activeTrip)
                    <div class="d-flex align-items-start mb-3 fs-10">
                        <span class="badge badge-subtle-primary rounded-circle p-2 me-3"><span class="fas fa-truck"></span></span>
                        <div>
                            <div class="fw-bold text-900">Assigned to Trip {{ $activeTrip->trip_number }}</div>
                            <div class="text-500 fs-11">Vehicle: {{ $activeTrip->primaryVehicle()?->registration_number ?? 'Assigned' }}</div>
                        </div>
                    </div>

                    @foreach($activeTrip->checkpoints as $cp)
                        <div class="d-flex align-items-start mb-3 fs-10">
                            <span class="badge badge-subtle-info rounded-circle p-2 me-3"><span class="fas fa-map-marker-alt"></span></span>
                            <div>
                                <div class="fw-bold text-900">{{ $cp->location_name }}</div>
                                <div class="text-500 fs-11">{{ \Carbon\Carbon::parse($cp->arrival_time)->format('M d, Y h:i A') }} &bull; {{ $cp->notes }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0"><span class="fas fa-file-signature me-2 text-success"></span>Proof of Delivery (POD)</h6>
            </div>
            <div class="card-body">
                @forelse($pods as $pod)
                    <div class="bg-body-tertiary rounded-2 border p-3 mb-2 fs-10">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-900">Verified Receipt</span>
                            <span class="badge badge-subtle-success rounded-pill">VERIFIED</span>
                        </div>
                        <div class="mb-1">Receiver: <strong>{{ $pod->receiver_name }}</strong> ({{ $pod->receiver_phone ?? 'N/A' }})</div>
                        <div class="text-600 fs-11">Signed at: {{ \Carbon\Carbon::parse($pod->verified_at ?? $pod->created_at)->format('M d, Y h:i A') }}</div>

                        @if($pod->file_path)
                            <div class="mt-3">
                                <a href="{{ route('portal.customer.pod.download', $pod->id) }}" class="btn btn-primary btn-sm">
                                    <span class="fas fa-download me-1"></span>Download Signed POD Slip
                                </a>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-4 text-center text-500 fs-10">
                        POD will be uploaded upon shipment arrival and receiver acknowledgment.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
