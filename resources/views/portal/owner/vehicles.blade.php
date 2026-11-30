@extends('layouts.app')

@section('title', 'Attached Vehicles - Owner Portal')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-truck-moving me-2"></span>Attached Vehicles</h5>
                <p class="mb-0 fs-10 text-600">Fleet details, odometer readings, and statutory compliance status.</p>
            </div>
            <div class="col-sm-auto">
                <a href="{{ route('portal.owner.dashboard') }}" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-arrow-left me-1"></span>Back to Dashboard
                </a>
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
                        <th>Reg # / Fleet #</th>
                        <th>Make / Model / Year</th>
                        <th>Chassis / Engine</th>
                        <th class="text-end">Capacity (Tons)</th>
                        <th class="text-end">Odometer (KM)</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse($vehicles as $veh)
                        <tr>
                            <td class="font-monospace fw-bold text-primary">
                                {{ $veh->registration_number }}
                                <div class="fs-11 text-500 fw-normal">{{ $veh->fleet_number ?? '-' }}</div>
                            </td>
                            <td>{{ $veh->make }} {{ $veh->model }} ({{ $veh->manufacturing_year }})</td>
                            <td class="text-600 font-monospace fs-11">
                                CH: {{ $veh->chassis_number }}<br>
                                ENG: {{ $veh->engine_number }}
                            </td>
                            <td class="text-end fw-medium">{{ number_format($veh->payload_capacity_tons, 1) }}</td>
                            <td class="text-end font-monospace">{{ number_format($veh->current_odometer_km) }}</td>
                            <td class="text-center">
                                <span class="badge badge-subtle-secondary rounded-pill">{{ strtoupper($veh->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-500">No attached vehicles registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($vehicles->hasPages())
        <div class="card-footer bg-body-tertiary py-2">
            {{ $vehicles->links() }}
        </div>
    @endif
</div>
@endsection
