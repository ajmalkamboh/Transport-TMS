@extends('layouts.app')

@section('title', 'Trip History - Owner Portal')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-route me-2"></span>Trip History &amp; Operations</h5>
                <p class="mb-0 fs-10 text-600">Operational trips conducted by your attached vehicles with settlement tracking.</p>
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
                        <th>Trip #</th>
                        <th>Date</th>
                        <th>Route</th>
                        <th>Assigned Vehicle</th>
                        <th class="text-center">Operational Status</th>
                        <th class="text-end">Settlement #</th>
                        <th class="text-end">Owner Net Payable</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse($trips as $trip)
                        @php
                            $primaryVeh = $trip->resources->first()?->vehicle;
                            $settlement = $trip->latestOwnerSettlement;
                        @endphp
                        <tr>
                            <td class="font-monospace fw-bold text-primary">{{ $trip->trip_number }}</td>
                            <td class="text-600">{{ \Carbon\Carbon::parse($trip->trip_date)->format('M d, Y') }}</td>
                            <td class="fw-medium">{{ $trip->origin_city ?? 'Origin' }} &rarr; {{ $trip->destination_city ?? 'Destination' }}</td>
                            <td class="font-monospace">{{ $primaryVeh?->registration_number ?? 'Attached' }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $trip->trip_status === 'operationally_completed' || $trip->trip_status === 'closed' ? 'badge-subtle-success' : 'badge-subtle-info' }}">
                                    {{ strtoupper(str_replace('_', ' ', $trip->trip_status)) }}
                                </span>
                            </td>
                            <td class="text-end font-monospace">
                                @if($settlement)
                                    <a href="{{ route('portal.owner.settlement.detail', $settlement->id) }}" class="fw-semi-bold">
                                        {{ $settlement->settlement_number }}
                                    </a>
                                @else
                                    <span class="text-500">Pending</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">
                                @if($settlement)
                                    PKR {{ number_format($settlement->net_payable, 2) }}
                                @else
                                    <span class="text-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-500">No operational trips found for your attached fleet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($trips->hasPages())
        <div class="card-footer bg-body-tertiary py-2">
            {{ $trips->links() }}
        </div>
    @endif
</div>
@endsection
