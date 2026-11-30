@extends('layouts.app')

@section('title', 'Executive Logistics Dashboard')

@section('content')
<!-- Falcon Greetings Banner -->
<div class="card bg-100 shadow-none border mb-3">
    <div class="row gx-0 flex-between-center">
        <div class="col-sm-auto d-flex align-items-center">
            <img class="ms-n2" src="{{ asset('assets/img/illustrations/crm-bar-chart.png') }}" alt="" width="90" />
            <div>
                <h6 class="text-primary fs-10 mb-0">Welcome back, {{ $user->name }}!</h6>
                <h4 class="text-primary fw-bold mb-0">
                    {{ $company->name ?? 'Platform Administrator' }}
                    <span class="text-info fw-medium">Logistics Control</span>
                </h4>
                <div class="fs-10 text-600 mt-1">
                    @if($activeBranch)
                        Active Operational Hub: <span class="badge badge-subtle-info">{{ $activeBranch->name }} ({{ $activeBranch->city }})</span>
                    @else
                        Scope: <span class="badge badge-subtle-primary">All Accessible Hubs (Consolidated)</span>
                    @endif
                </div>
            </div>
            <img class="ms-n4 d-md-none d-lg-block" src="{{ asset('assets/img/illustrations/crm-line-chart.png') }}" alt="" width="150" />
        </div>
        <div class="col-md-auto p-3">
            <a href="{{ route('reports.index') }}" class="btn btn-falcon-primary btn-sm">
                <span class="fas fa-chart-line me-1"></span> Reports &amp; Analytics Center
            </a>
        </div>
    </div>
</div>

@if($company && !$company->isOnboarded())
<div class="card bg-warning-subtle border border-warning mb-3">
    <div class="card-body py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                <div class="avatar avatar-l me-3">
                    <div class="avatar-name rounded-circle bg-warning text-dark"><span class="fas fa-magic"></span></div>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-900">Initial Setup Incomplete ({{ $company->getOnboardingProgressPercentage() }}% Done)</h6>
                    <div class="fs-10 text-700">Complete guided configuration of company details, branches, financial periods and master data.</div>
                </div>
            </div>
            <div>
                <a href="{{ route('onboarding') }}" class="btn btn-warning btn-sm text-dark fw-semi-bold">
                    <span class="fas fa-arrow-right me-1"></span> Continue Setup Wizard
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<!-- SECTION 1: EXECUTIVE FINANCIAL SUMMARY WIDGETS (Falcon Spot-Illustration Cards) -->
<div class="row g-3 mb-3">
    <!-- Freight Revenue -->
    <div class="col-sm-6 col-md-3">
        <div class="card overflow-hidden" style="min-width: 12rem">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
            <div class="card-body position-relative">
                <h6>Monthly Freight Revenue <span class="badge badge-subtle-primary rounded-pill ms-1">MTD</span></h6>
                <div class="display-4 fs-6 mb-2 fw-normal font-sans-serif text-primary">PKR {{ number_format($kpis['monthly_freight_revenue'] ?? 0, 0) }}</div>
                <span class="fs-10 text-600">Billed freight voyages (MTD)</span>
            </div>
        </div>
    </div>

    <!-- Trip Expenses -->
    <div class="col-sm-6 col-md-3">
        <div class="card overflow-hidden" style="min-width: 12rem">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-2.png') }});"></div>
            <div class="card-body position-relative">
                <h6>Trip Expenses &amp; Fuel <span class="badge badge-subtle-warning rounded-pill ms-1">Direct</span></h6>
                <div class="display-4 fs-6 mb-2 fw-normal font-sans-serif text-warning">PKR {{ number_format($kpis['trip_expenses'] ?? 0, 0) }}</div>
                <span class="fs-10 text-600">Diesel refuels &amp; en-route tolls</span>
            </div>
        </div>
    </div>

    <!-- Outstanding Receivables -->
    <div class="col-sm-6 col-md-3">
        <div class="card overflow-hidden" style="min-width: 12rem">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-3.png') }});"></div>
            <div class="card-body position-relative">
                <h6>Customer Receivables <span class="badge badge-subtle-danger rounded-pill ms-1">AR</span></h6>
                <div class="display-4 fs-6 mb-2 fw-normal font-sans-serif text-danger">PKR {{ number_format($kpis['outstanding_receivables'] ?? 0, 0) }}</div>
                <a class="fw-semi-bold fs-10 text-nowrap" href="{{ route('finance.invoices') }}">Unpaid freight invoices <span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
            </div>
        </div>
    </div>

    <!-- Net Profit (Finalized & Estimated) -->
    <div class="col-sm-6 col-md-3">
        <div class="card overflow-hidden" style="min-width: 12rem">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-4.png') }});"></div>
            <div class="card-body position-relative">
                <h6>Finalized Net Profit <span class="badge badge-subtle-success rounded-pill ms-1">Net</span></h6>
                <div class="display-4 fs-6 mb-2 fw-normal font-sans-serif text-success">PKR {{ number_format($kpis['finalized_profit'] ?? 0, 0) }}</div>
                <span class="fs-10 text-600">Estimated Op: PKR {{ number_format($kpis['estimated_profit'] ?? 0, 0) }}</span>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 2: FLEET STATUS & VOYAGE DISPATCH COUNTERS -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-2">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div class="avatar avatar-l mb-2">
                    <div class="avatar-name rounded-circle bg-secondary-subtle text-secondary"><span class="fas fa-truck fs-8"></span></div>
                </div>
                <h4 class="mb-0 fw-bold">{{ $kpis['total_fleet'] ?? 0 }}</h4>
                <div class="fs-11 text-600 text-uppercase fw-semi-bold mt-1">Total Fleet</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div class="avatar avatar-l mb-2">
                    <div class="avatar-name rounded-circle bg-primary-subtle text-primary"><span class="fas fa-route fs-8"></span></div>
                </div>
                <h4 class="mb-0 fw-bold text-primary">{{ $kpis['vehicles_on_trips'] ?? 0 }}</h4>
                <div class="fs-11 text-600 text-uppercase fw-semi-bold mt-1">On Voyage / Trip</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div class="avatar avatar-l mb-2">
                    <div class="avatar-name rounded-circle bg-success-subtle text-success"><span class="fas fa-check-circle fs-8"></span></div>
                </div>
                <h4 class="mb-0 fw-bold text-success">{{ $kpis['available_vehicles'] ?? 0 }}</h4>
                <div class="fs-11 text-600 text-uppercase fw-semi-bold mt-1">Available Dispatch</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div class="avatar avatar-l mb-2">
                    <div class="avatar-name rounded-circle bg-warning-subtle text-warning"><span class="fas fa-tools fs-8"></span></div>
                </div>
                <h4 class="mb-0 fw-bold text-warning">{{ $kpis['vehicles_under_maintenance'] ?? 0 }}</h4>
                <div class="fs-11 text-600 text-uppercase fw-semi-bold mt-1">In Maintenance</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div class="avatar avatar-l mb-2">
                    <div class="avatar-name rounded-circle bg-info-subtle text-info"><span class="fas fa-shipping-fast fs-8"></span></div>
                </div>
                <h4 class="mb-0 fw-bold text-info">{{ $kpis['trips_in_progress'] ?? 0 }}</h4>
                <div class="fs-11 text-600 text-uppercase fw-semi-bold mt-1">Trips In Transit</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-2">
        <div class="card text-center h-100">
            <div class="card-body py-3">
                <div class="avatar avatar-l mb-2">
                    <div class="avatar-name rounded-circle bg-danger-subtle text-danger"><span class="fas fa-clipboard-list fs-8"></span></div>
                </div>
                <h4 class="mb-0 fw-bold text-danger">{{ $kpis['pending_deliveries'] ?? 0 }}</h4>
                <div class="fs-11 text-600 text-uppercase fw-semi-bold mt-1">Pending POD / Deliv</div>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 3: OPERATIONAL MONITORING & SHORTCUTS -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0"><span class="fas fa-tachometer-alt me-2 text-primary"></span>Fleet &amp; Driver Operational Health</h6>
                <span class="badge badge-subtle-info rounded-pill">Live Fleet Sync</span>
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-md-4 border-end-md">
                        <div class="fs-10 text-600 text-uppercase fw-semi-bold">Active Commercial Drivers</div>
                        <div class="fs-5 fw-bold text-900 mt-1">{{ $kpis['active_drivers'] ?? 0 }}</div>
                        <div class="fs-11 text-success mt-1"><span class="fas fa-id-badge me-1"></span>Authorized &amp; Assigned</div>
                    </div>
                    <div class="col-md-4 border-end-md">
                        <div class="fs-10 text-600 text-uppercase fw-semi-bold">Completed Trips (MTD)</div>
                        <div class="fs-5 fw-bold text-primary mt-1">{{ $kpis['completed_trips'] ?? 0 }}</div>
                        <div class="fs-11 text-primary mt-1"><span class="fas fa-flag-checkered me-1"></span>Successfully Closed</div>
                    </div>
                    <div class="col-md-4">
                        <div class="fs-10 text-600 text-uppercase fw-semi-bold">Pending Owner Payables</div>
                        <div class="fs-5 fw-bold text-danger mt-1">PKR {{ number_format($kpis['outstanding_owner_payables'] ?? 0, 0) }}</div>
                        <div class="fs-11 text-600 mt-1"><span class="fas fa-user-tie me-1"></span>Attached Truck Settlements</div>
                    </div>
                </div>

                <hr class="my-3">

                <div class="row g-2">
                    <div class="col-sm-6 col-md-3">
                        <a href="{{ route('operations.trips') }}" class="btn btn-falcon-primary btn-sm w-100 py-2">
                            <span class="fas fa-route me-1"></span> Trips &amp; Dispatch
                        </a>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <a href="{{ route('operations.deliveries') }}" class="btn btn-falcon-info btn-sm w-100 py-2">
                            <span class="fas fa-clipboard-check me-1"></span> POD Deliveries
                        </a>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <a href="{{ route('inventory.stocks') }}" class="btn btn-falcon-success btn-sm w-100 py-2">
                            <span class="fas fa-warehouse me-1"></span> Warehouse Stocks
                        </a>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <a href="{{ route('finance.invoices') }}" class="btn btn-falcon-danger btn-sm w-100 py-2">
                            <span class="fas fa-file-invoice-dollar me-1"></span> Billing &amp; Invoices
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0"><span class="fas fa-chart-pie me-2 text-success"></span>BI Reports Quick Access</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('reports.index', ['tab' => 'fleet']) }}" class="btn btn-falcon-default btn-sm text-start py-2">
                        <span class="fas fa-truck-moving me-2 text-primary"></span> Fleet Utilization &amp; Fuel Efficiency
                    </a>
                    <a href="{{ route('reports.index', ['tab' => 'customer']) }}" class="btn btn-falcon-default btn-sm text-start py-2">
                        <span class="fas fa-users me-2 text-success"></span> Customer Receivables &amp; Aging (0-90+)
                    </a>
                    <a href="{{ route('reports.index', ['tab' => 'trip']) }}" class="btn btn-falcon-default btn-sm text-start py-2">
                        <span class="fas fa-map-marked-alt me-2 text-info"></span> Route Performance &amp; Profitability
                    </a>
                    <a href="{{ route('reports.index', ['tab' => 'financial']) }}" class="btn btn-falcon-default btn-sm text-start py-2">
                        <span class="fas fa-coins me-2 text-warning"></span> General Ledger &amp; Cash Flow
                    </a>
                    <a href="{{ route('reports.index', ['tab' => 'inventory']) }}" class="btn btn-falcon-default btn-sm text-start py-2">
                        <span class="fas fa-boxes me-2 text-secondary"></span> Stock Valuation &amp; Spares
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
