@extends('layouts.app')

@section('title', 'Consignment Tracking')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row flex-between-center g-2">
            <div class="col-sm-auto">
                <h5 class="mb-0 text-primary fw-bold"><span class="fas fa-shipping-fast me-2"></span>Consignment Tracking</h5>
                <p class="mb-0 fs-10 text-600">Track real-time shipment progress, delivery milestones, and POD documents.</p>
            </div>
            <div class="col-sm-auto">
                <a href="{{ route('portal.customer.dashboard') }}" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-arrow-left me-1"></span>Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Form -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('portal.customer.consignments') }}" class="row g-2 align-items-center">
            <div class="col-sm-5 col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Consignment # or City..." class="form-control form-control-sm">
            </div>
            <div class="col-sm-4 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Booked</option>
                    <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <span class="fas fa-filter me-1"></span>Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('portal.customer.consignments') }}" class="btn btn-falcon-default btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Consignments Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                <thead class="bg-200 text-900">
                    <tr>
                        <th>Consignment #</th>
                        <th>Route</th>
                        <th>Packages / Weight</th>
                        <th class="text-center">Status</th>
                        <th>Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse($consignments as $cons)
                        <tr>
                            <td class="font-monospace fw-bold text-primary">{{ $cons->consignment_number }}</td>
                            <td>
                                <span class="fw-semi-bold">{{ $cons->origin_city }}</span> &rarr;
                                <span class="fw-semi-bold">{{ $cons->destination_city }}</span>
                            </td>
                            <td class="text-700">
                                {{ $cons->package_count }} pkgs &bull; {{ number_format($cons->weight_kg) }} kg
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ in_array($cons->delivery_status, ['delivered', 'delivered_full']) ? 'badge-subtle-success' : 'badge-subtle-info' }}">
                                    {{ strtoupper($cons->delivery_status ?? $cons->status ?? 'BOOKED') }}
                                </span>
                            </td>
                            <td class="text-600">{{ \Carbon\Carbon::parse($cons->created_at)->format('M d, Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('portal.customer.consignment.detail', $cons->id) }}" class="btn btn-falcon-primary btn-sm">
                                    View Tracking &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-500">No consignments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($consignments->hasPages())
        <div class="card-footer bg-body-tertiary py-2">
            {{ $consignments->links() }}
        </div>
    @endif
</div>
@endsection
