@extends('layouts.mobile')

@section('content')
<!-- Back Button & Trip Summary Header -->
<div class="card mb-3">
    <div class="card-body p-3">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <a href="{{ route('mobile.driver.dashboard') }}" class="btn btn-falcon-default btn-sm">
                <span class="fas fa-arrow-left me-1"></span>Back
            </a>
            <div class="flex-1 ms-1">
                <h6 class="mb-0 fw-bold font-monospace text-primary">{{ $trip->trip_number }}</h6>
                <div class="fs-11 text-600">{{ $trip->origin_city }} &rarr; {{ $trip->destination_city }}</div>
            </div>
            <span class="badge rounded-pill {{ $trip->trip_status === 'in_transit' ? 'badge-subtle-warning' : ($trip->trip_status === 'operationally_completed' ? 'badge-subtle-success' : 'badge-subtle-info') }}">
                {{ strtoupper(str_replace('_', ' ', $trip->trip_status)) }}
            </span>
        </div>
    </div>
</div>

<!-- Quick Metrics Card -->
<div class="row g-2 mb-3">
    <div class="col-6">
        <div class="card h-100">
            <div class="card-body p-2 text-center">
                <div class="fs-11 text-500 text-uppercase">Primary Vehicle</div>
                <div class="font-monospace fw-bold fs-9 mt-1">{{ $trip->primaryVehicle()?->registration_number ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card h-100">
            <div class="card-body p-2 text-center">
                <div class="fs-11 text-500 text-uppercase">Dep. Odometer</div>
                <div class="font-monospace fw-bold fs-9 mt-1">{{ $trip->departure_odometer_km ? number_format($trip->departure_odometer_km) . ' km' : 'Pending' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- ACTION 1: START TRIP -->
@if(in_array($trip->trip_status, ['planned', 'loading', 'dispatched']))
    <div class="card border-primary mb-3">
        <div class="card-header bg-primary-subtle py-2">
            <h6 class="mb-0 text-primary"><span class="fas fa-play-circle me-2"></span>Start Trip Execution</h6>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('mobile.driver.trip.start', $trip->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fs-10">Departure Odometer (KM)</label>
                    <input type="number" name="departure_odometer_km" required min="0" placeholder="e.g. 124500" class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <span class="fas fa-road me-1"></span>Start Trip &amp; Go In-Transit
                </button>
            </form>
        </div>
    </div>
@endif

<!-- ACTION 2: EN-ROUTE CHECKPOINT -->
@if($trip->trip_status === 'in_transit')
    <div class="card mb-3">
        <div class="card-header bg-body-tertiary py-2">
            <h6 class="mb-0"><span class="fas fa-map-marker-alt text-info me-2"></span>Record Checkpoint / Stop</h6>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('mobile.driver.trip.checkpoint', $trip->id) }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label fs-10 mb-1">Location / Rest Stop / Toll</label>
                    <input type="text" name="location_name" required placeholder="e.g. Hyderabad Toll Plaza" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label fs-10 mb-1">Notes / Delay Reason</label>
                    <input type="text" name="notes" placeholder="e.g. 15 min tea break" class="form-control form-control-sm">
                </div>
                <input type="hidden" name="latitude" id="checkpoint_lat">
                <input type="hidden" name="longitude" id="checkpoint_lng">
                <button type="submit" onclick="populateCheckpointCoords()" class="btn btn-falcon-info btn-sm w-100">
                    <span class="fas fa-check me-1"></span>Record Checkpoint
                </button>
            </form>
        </div>
    </div>
@endif

<!-- ACTION 3: DELIVERY CONFIRMATION & POD -->
@if(in_array($trip->trip_status, ['in_transit', 'arrived']))
    <div class="card mb-3">
        <div class="card-header bg-body-tertiary py-2">
            <h6 class="mb-0"><span class="fas fa-clipboard-check text-success me-2"></span>Confirm Delivery &amp; POD</h6>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('mobile.driver.trip.deliver', $trip->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <label class="form-label fs-10 mb-1">Select Consignment</label>
                    <select name="trip_consignment_id" required class="form-select form-select-sm">
                        @foreach($trip->tripConsignments as $alloc)
                            <option value="{{ $alloc->id }}">
                                {{ $alloc->consignment?->consignment_number ?? 'Allocation #'.$alloc->id }} ({{ $alloc->assigned_quantity }} qty) - {{ $alloc->delivery_status ?? 'Pending' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label fs-11 mb-1">Delivered Qty</label>
                        <input type="number" name="delivered_quantity" required min="0" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label fs-11 mb-1">Damaged Qty</label>
                        <input type="number" name="damaged_quantity" value="0" min="0" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label fs-11 mb-1">Short Qty</label>
                        <input type="number" name="short_quantity" value="0" min="0" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label fs-10 mb-1">Receiver Name</label>
                    <input type="text" name="receiver_name" required placeholder="Person who received goods" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label fs-10 mb-1">Receiver Phone</label>
                    <input type="text" name="receiver_phone" placeholder="Phone number" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label fs-10 mb-1">Upload Signed POD / Photo</label>
                    <input type="file" name="pod_document" accept="image/*,application/pdf" capture="environment" class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-success btn-sm w-100">
                    <span class="fas fa-check-double me-1"></span>Submit Delivery Confirmation
                </button>
            </form>
        </div>
    </div>
@endif

<!-- ACTION 4: EXPENSE SUBMISSION -->
<div class="card mb-3">
    <div class="card-header bg-body-tertiary py-2">
        <h6 class="mb-0"><span class="fas fa-receipt text-warning me-2"></span>Submit En-Route Expense</h6>
    </div>
    <div class="card-body p-3">
        <form method="POST" action="{{ route('mobile.driver.trip.expense', $trip->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-2 mb-2">
                <div class="col-7">
                    <label class="form-label fs-10 mb-1">Category</label>
                    <select name="expense_category" required class="form-select form-select-sm">
                        <option value="toll_tax">Toll Tax</option>
                        <option value="fuel">Emergency Fuel</option>
                        <option value="food">Food / Meal</option>
                        <option value="accommodation">Accommodation</option>
                        <option value="parking">Parking</option>
                        <option value="repair">Emergency Repair</option>
                        <option value="other">Other Route Expense</option>
                    </select>
                </div>
                <div class="col-5">
                    <label class="form-label fs-10 mb-1">Amount (Rs.)</label>
                    <input type="number" step="0.01" name="amount" required min="1" placeholder="0.00" class="form-control form-control-sm">
                </div>
            </div>
            <div class="mb-2">
                <label class="form-label fs-10 mb-1">Payment Method</label>
                <select name="payment_method" required class="form-select form-select-sm">
                    <option value="cash">Paid in Cash</option>
                    <option value="fuel_card">Fuel Card</option>
                    <option value="company_online">Company Online Transfer</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fs-10 mb-1">Receipt / Slip Photo</label>
                <input type="file" name="receipt" accept="image/*,application/pdf" capture="environment" class="form-control form-control-sm">
            </div>
            <button type="submit" class="btn btn-warning btn-sm w-100 text-dark fw-semi-bold">
                <span class="fas fa-upload me-1"></span>Submit Expense Slip
            </button>
        </form>
    </div>
</div>

<!-- ACTION 5: COMPLETE TRIP -->
@if(in_array($trip->trip_status, ['in_transit', 'arrived']))
    <div class="card border-danger mb-3">
        <div class="card-header bg-danger-subtle py-2">
            <h6 class="mb-0 text-danger"><span class="fas fa-flag-checkered me-2"></span>Complete Trip</h6>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('mobile.driver.trip.complete', $trip->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fs-10 mb-1">Arrival Odometer (KM)</label>
                    <input type="number" name="arrival_odometer_km" required min="{{ (int)$trip->departure_odometer_km }}" placeholder="Must be &ge; {{ (int)$trip->departure_odometer_km }}" class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-danger btn-sm w-100">
                    Mark Trip Operationally Completed
                </button>
            </form>
        </div>
    </div>
@endif

<!-- RECENT TRIP LOGS -->
<div class="card mb-3">
    <div class="card-header bg-body-tertiary py-2">
        <h6 class="mb-0 fs-10 text-uppercase">En-Route History</h6>
    </div>
    <div class="list-group list-group-flush fs-10">
        @forelse($trip->checkpoints as $cp)
            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                <span class="fw-medium">{{ $cp->location_name }}</span>
                <span class="fs-11 text-500">{{ \Carbon\Carbon::parse($cp->arrival_time)->format('h:i A') }}</span>
            </div>
        @empty
            <div class="list-group-item text-500 fs-11 py-3 text-center">No checkpoints recorded yet.</div>
        @endforelse
    </div>
</div>

<script>
    function populateCheckpointCoords() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                document.getElementById('checkpoint_lat').value = pos.coords.latitude;
                document.getElementById('checkpoint_lng').value = pos.coords.longitude;
            });
        }
    }
</script>
@endsection
