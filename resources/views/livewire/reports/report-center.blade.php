<div>
    <!-- Header & Action Controls -->
    <div class="card mb-3 overflow-hidden">
        <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
        <div class="card-body position-relative py-3">
            <div class="row flex-between-center g-2">
                <div class="col-md-auto">
                    <h4 class="mb-0 text-primary fw-bold"><span class="fas fa-chart-line me-2"></span>TMS Reports &amp; Business Intelligence</h4>
                    <p class="mb-0 fs-10 text-600">Comprehensive analytics across fleet operations, drivers, commercial clients, trips, finance, and inventory.</p>
                </div>
                <div class="col-md-auto d-flex flex-wrap gap-2">
                    <a href="{{ route('reports.export', ['tab' => $activeTab, 'branch_id' => $branchFilter, 'from_date' => $fromDate, 'to_date' => $toDate]) }}" class="btn btn-falcon-success btn-sm">
                        <span class="fas fa-file-csv me-1"></span>Export CSV / Excel
                    </a>
                    <a href="{{ route('reports.print', ['tab' => $activeTab, 'branch_id' => $branchFilter, 'from_date' => $fromDate, 'to_date' => $toDate]) }}" target="_blank" class="btn btn-falcon-default btn-sm">
                        <span class="fas fa-print me-1"></span>Printable Report / PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Filter Panel -->
    <div class="card mb-3">
        <div class="card-header bg-body-tertiary py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="fs-11 fw-bold text-700 text-uppercase"><span class="fas fa-calendar-alt me-1 text-primary"></span>Quick Date Presets:</span>
            <div class="d-flex flex-wrap gap-1">
                <button type="button" wire:click="setPreset('today')" class="btn btn-falcon-default btn-sm py-0 px-2 fs-11">Today</button>
                <button type="button" wire:click="setPreset('this_month')" class="btn btn-falcon-primary btn-sm py-0 px-2 fs-11">This Month</button>
                <button type="button" wire:click="setPreset('this_quarter')" class="btn btn-falcon-default btn-sm py-0 px-2 fs-11">This Quarter</button>
                <button type="button" wire:click="setPreset('this_year')" class="btn btn-falcon-default btn-sm py-0 px-2 fs-11">This Year</button>
                <button type="button" wire:click="resetFilters" class="btn btn-falcon-danger btn-sm py-0 px-2 fs-11 ms-1">Reset Filters</button>
            </div>
        </div>
        <div class="card-body py-3">
            <div class="row g-2">
                <div class="col-sm-6 col-md-2">
                    <label class="form-label fs-11 mb-1 text-600">From Date</label>
                    <input type="date" wire:model.live="fromDate" class="form-control form-control-sm">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label class="form-label fs-11 mb-1 text-600">To Date</label>
                    <input type="date" wire:model.live="toDate" class="form-control form-control-sm">
                </div>
                <div class="col-sm-6 col-md-3">
                    <label class="form-label fs-11 mb-1 text-600">Branch / Terminal</label>
                    <select wire:model.live="branchFilter" class="form-select form-select-sm">
                        <option value="">All Branches</option>
                        @foreach ($branches as $br)
                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($activeTab === 'fleet')
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label fs-11 mb-1 text-600">Vehicle</label>
                        <select wire:model.live="vehicleFilter" class="form-select form-select-sm">
                            <option value="">All Vehicles</option>
                            @foreach ($vehicles as $veh)
                                <option value="{{ $veh->id }}">{{ $veh->registration_number }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($activeTab === 'customer')
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label fs-11 mb-1 text-600">Customer</label>
                        <select wire:model.live="customerFilter" class="form-select form-select-sm">
                            <option value="">All Customers</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($activeTab === 'driver')
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label fs-11 mb-1 text-600">Driver</label>
                        <select wire:model.live="driverFilter" class="form-select form-select-sm">
                            <option value="">All Drivers</option>
                            @foreach ($drivers as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($activeTab === 'owner')
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label fs-11 mb-1 text-600">Vehicle Owner</label>
                        <select wire:model.live="ownerFilter" class="form-select form-select-sm">
                            <option value="">All Owners</option>
                            @foreach ($owners as $ow)
                                <option value="{{ $ow->id }}">{{ $ow->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($activeTab === 'inventory')
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label fs-11 mb-1 text-600">Warehouse</label>
                        <select wire:model.live="warehouseFilter" class="form-select form-select-sm">
                            <option value="">All Warehouses</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-sm-6 col-md-2">
                    <label class="form-label fs-11 mb-1 text-600">Status</label>
                    <select wire:model.live="statusFilter" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="completed">Completed</option>
                        <option value="in_transit">In Transit</option>
                        <option value="available">Available</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-3 fs-10 flex-nowrap overflow-auto">
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'executive')" class="nav-link text-nowrap {{ $activeTab === 'executive' ? 'active fw-semi-bold' : '' }}">
                1. Executive Dashboard
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'fleet')" class="nav-link text-nowrap {{ $activeTab === 'fleet' ? 'active fw-semi-bold' : '' }}">
                2. Fleet &amp; Utilization
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'driver')" class="nav-link text-nowrap {{ $activeTab === 'driver' ? 'active fw-semi-bold' : '' }}">
                3. Driver Operations
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'customer')" class="nav-link text-nowrap {{ $activeTab === 'customer' ? 'active fw-semi-bold' : '' }}">
                4. Customer Aging (0-90+)
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'trip')" class="nav-link text-nowrap {{ $activeTab === 'trip' ? 'active fw-semi-bold' : '' }}">
                5. Trips &amp; Routes
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'owner')" class="nav-link text-nowrap {{ $activeTab === 'owner' ? 'active fw-semi-bold' : '' }}">
                6. Owner Settlements
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'financial')" class="nav-link text-nowrap {{ $activeTab === 'financial' ? 'active fw-semi-bold' : '' }}">
                7. Financial &amp; Cash Flow
            </button>
        </li>
        <li class="nav-item">
            <button type="button" wire:click="$set('activeTab', 'inventory')" class="nav-link text-nowrap {{ $activeTab === 'inventory' ? 'active fw-semi-bold' : '' }}">
                8. Inventory &amp; Spares
            </button>
        </li>
    </ul>

    <!-- TAB 1: EXECUTIVE DASHBOARD REPORT -->
    @if ($activeTab === 'executive')
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-md-3">
                <div class="card h-100 overflow-hidden">
                    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
                    <div class="card-body position-relative">
                        <span class="fs-11 text-600 text-uppercase fw-semi-bold">Total Fleet Vehicles</span>
                        <h3 class="fw-bold text-primary mt-1 mb-1">{{ $reportData['total_fleet'] ?? 0 }}</h3>
                        <div class="fs-11 text-600">Available: {{ $reportData['available_vehicles'] ?? 0 }} &bull; Trips: {{ $reportData['vehicles_on_trips'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="card h-100 overflow-hidden">
                    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-2.png') }});"></div>
                    <div class="card-body position-relative">
                        <span class="fs-11 text-600 text-uppercase fw-semi-bold">Trips Completed in Period</span>
                        <h3 class="fw-bold text-info mt-1 mb-1">{{ $reportData['completed_trips'] ?? 0 }}</h3>
                        <div class="fs-11 text-600">In Transit: {{ $reportData['trips_in_progress'] ?? 0 }} trips</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="card h-100 overflow-hidden">
                    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-3.png') }});"></div>
                    <div class="card-body position-relative">
                        <span class="fs-11 text-600 text-uppercase fw-semi-bold">Freight Revenue</span>
                        <h3 class="fw-bold text-success mt-1 mb-1">PKR {{ number_format($reportData['monthly_freight_revenue'] ?? 0, 0) }}</h3>
                        <div class="fs-11 text-600">Net Op Margin: PKR {{ number_format($reportData['estimated_profit'] ?? 0, 0) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="card h-100 overflow-hidden">
                    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-4.png') }});"></div>
                    <div class="card-body position-relative">
                        <span class="fs-11 text-600 text-uppercase fw-semi-bold">Outstanding Receivables</span>
                        <h3 class="fw-bold text-danger mt-1 mb-1">PKR {{ number_format($reportData['outstanding_receivables'] ?? 0, 0) }}</h3>
                        <div class="fs-11 text-600">Pending Owner Payables: PKR {{ number_format($reportData['outstanding_owner_payables'] ?? 0, 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0">Operational Fleet Breakdown</h6>
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-body-tertiary rounded-2 border">
                            <div class="fs-11 text-600 text-uppercase">Active Drivers</div>
                            <div class="fs-6 fw-bold text-900 mt-1">{{ $reportData['active_drivers'] ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-body-tertiary rounded-2 border">
                            <div class="fs-11 text-600 text-uppercase">Under Maintenance</div>
                            <div class="fs-6 fw-bold text-warning mt-1">{{ $reportData['vehicles_under_maintenance'] ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-body-tertiary rounded-2 border">
                            <div class="fs-11 text-600 text-uppercase">Pending Deliveries (POD)</div>
                            <div class="fs-6 fw-bold text-danger mt-1">{{ $reportData['pending_deliveries'] ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-body-tertiary rounded-2 border">
                            <div class="fs-11 text-600 text-uppercase">Finalized Net Profit (GL)</div>
                            <div class="fs-6 fw-bold text-success mt-1">PKR {{ number_format($reportData['finalized_profit'] ?? 0, 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- TAB 2: FLEET REPORTS -->
    @elseif ($activeTab === 'fleet')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Reg # / Fleet #</th>
                                <th>Type / Owner</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Trips</th>
                                <th class="text-end">Distance (KM)</th>
                                <th class="text-end">Revenue (PKR)</th>
                                <th class="text-end">Fuel Cost</th>
                                <th class="text-end">Maint. Cost</th>
                                <th class="text-end">Total Running Cost</th>
                                <th class="text-end">Net Profit</th>
                                <th class="text-end">KM/L</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData as $row)
                                <tr>
                                    <td class="fw-bold">{{ $row['registration_number'] }} <span class="text-500 fw-normal">({{ $row['fleet_number'] }})</span></td>
                                    <td class="text-600 text-capitalize">{{ $row['ownership_type'] }} &bull; {{ $row['owner_name'] }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-secondary rounded-pill">{{ $row['status'] }}</span></td>
                                    <td class="text-end fw-bold">{{ $row['trip_count'] }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['distance_km'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold text-success">{{ number_format($row['freight_revenue'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['fuel_cost'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['maintenance_cost'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold text-danger">{{ number_format($row['total_running_cost'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold {{ $row['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($row['net_profit'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">{{ $row['fuel_efficiency_kml'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="11" class="text-center py-4 text-500">No vehicle records found for selected filters.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <!-- TAB 3: DRIVER REPORTS -->
    @elseif ($activeTab === 'driver')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Code &amp; Name</th>
                                <th>License &amp; Phone</th>
                                <th>Branch</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Total Trips</th>
                                <th class="text-end">Completed Trips</th>
                                <th class="text-end">Advances Received</th>
                                <th class="text-end">Approved Expenses</th>
                                <th class="text-end">Allowances Paid</th>
                                <th class="text-end">Net Settlement Balance</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData as $row)
                                <tr>
                                    <td class="fw-bold">{{ $row['name'] }} <span class="fs-11 text-500 fw-normal">({{ $row['employee_code'] }})</span></td>
                                    <td class="text-600">{{ $row['license_number'] }} &bull; {{ $row['phone'] }}</td>
                                    <td class="text-600">{{ $row['branch_name'] }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-success rounded-pill">{{ $row['status'] }}</span></td>
                                    <td class="text-end fw-bold">{{ $row['total_trips'] }}</td>
                                    <td class="text-end fw-bold text-success">{{ $row['completed_trips'] }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['total_advances'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['approved_expenses'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['allowances_paid'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">{{ number_format($row['net_settlement_payable'], 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="text-center py-4 text-500">No driver records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <!-- TAB 4: CUSTOMER REVENUE & AGING (0-90+) -->
    @elseif ($activeTab === 'customer')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Customer Code &amp; Name</th>
                                <th class="text-end">Credit Limit</th>
                                <th class="text-end">Total Billed</th>
                                <th class="text-end">Total Collected</th>
                                <th class="text-end text-danger">Total Outstanding</th>
                                <th class="text-end text-success">Current (0-30 Days)</th>
                                <th class="text-end text-warning">31 - 60 Days</th>
                                <th class="text-end text-warning">61 - 90 Days</th>
                                <th class="text-end text-danger">90+ Days Overdue</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData as $row)
                                <tr>
                                    <td class="fw-bold">{{ $row['name'] }} <span class="fs-11 text-500 font-monospace">({{ $row['code'] }})</span></td>
                                    <td class="text-end font-monospace text-600">{{ number_format($row['credit_limit'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['total_billed'], 0) }}</td>
                                    <td class="text-end font-monospace text-success">{{ number_format($row['total_collected'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold text-danger">{{ number_format($row['total_outstanding'], 0) }}</td>
                                    <td class="text-end font-monospace bg-success-subtle">{{ number_format($row['current_0_to_30'], 0) }}</td>
                                    <td class="text-end font-monospace bg-warning-subtle">{{ number_format($row['days_31_to_60'], 0) }}</td>
                                    <td class="text-end font-monospace bg-warning-subtle">{{ number_format($row['days_61_to_90'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold bg-danger-subtle text-danger">{{ number_format($row['days_90_plus'], 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center py-4 text-500">No customer balance records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <!-- TAB 5: TRIPS & ROUTE PERFORMANCE -->
    @elseif ($activeTab === 'trip')
        <div class="card mb-3">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0">Route-Wise Operational Performance</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Route (Origin &rarr; Destination)</th>
                                <th class="text-end">Total Trips</th>
                                <th class="text-end">Total Freight Revenue</th>
                                <th class="text-end">Average Freight / Trip</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData['routes'] ?? [] as $rt)
                                <tr>
                                    <td class="fw-bold">{{ $rt['route'] }}</td>
                                    <td class="text-end fw-bold">{{ $rt['total_trips'] }}</td>
                                    <td class="text-end font-monospace text-success fw-bold">PKR {{ number_format($rt['total_freight'], 0) }}</td>
                                    <td class="text-end font-monospace">PKR {{ number_format($rt['avg_freight_per_trip'], 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-3 text-500">No route statistics in selected period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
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
                                <th>Vehicle &amp; Driver</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Freight (PKR)</th>
                                <th class="text-end">Fuel Cost</th>
                                <th class="text-end">Expenses</th>
                                <th class="text-end">Net Margin</th>
                                <th class="text-center">POD Status</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData['trips'] ?? [] as $t)
                                <tr>
                                    <td class="fw-bold font-monospace text-primary">{{ $t['trip_number'] }}</td>
                                    <td class="text-600">{{ $t['trip_date'] }}</td>
                                    <td class="fw-medium">{{ $t['route'] }}</td>
                                    <td class="text-600">{{ $t['vehicle'] }} &bull; {{ $t['driver'] }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-info rounded-pill">{{ $t['status'] }}</span></td>
                                    <td class="text-end font-monospace fw-bold text-success">{{ number_format($t['freight_amount'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($t['fuel_cost'], 0) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($t['trip_expenses'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold {{ $t['net_margin'] >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($t['net_margin'], 0) }}</td>
                                    <td class="text-center"><span class="badge badge-subtle-secondary rounded-pill">{{ $t['pod_status'] }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="text-center py-4 text-500">No trips recorded for selected period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <!-- TAB 6: OWNER SETTLEMENTS -->
    @elseif ($activeTab === 'owner')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Owner Code &amp; Name</th>
                                <th>Phone</th>
                                <th class="text-center">Attached Vehicles</th>
                                <th class="text-end">Settlements</th>
                                <th class="text-end">Agreed Freight</th>
                                <th class="text-end">Deductions</th>
                                <th class="text-end">Advances</th>
                                <th class="text-end">Net Payable</th>
                                <th class="text-end">Paid Amount</th>
                                <th class="text-end text-danger">Pending Balance</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData as $row)
                                <tr>
                                    <td class="fw-bold">{{ $row['name'] }} <span class="fs-11 text-500 fw-normal">({{ $row['code'] }})</span></td>
                                    <td class="text-600">{{ $row['phone'] }}</td>
                                    <td class="text-center fw-bold">{{ $row['attached_vehicles'] }}</td>
                                    <td class="text-end fw-bold">{{ $row['settlements_count'] }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['agreed_freight'], 0) }}</td>
                                    <td class="text-end font-monospace text-danger">{{ number_format($row['deductions'], 0) }}</td>
                                    <td class="text-end font-monospace text-600">{{ number_format($row['advances'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold">{{ number_format($row['net_payable'], 0) }}</td>
                                    <td class="text-end font-monospace text-success">{{ number_format($row['paid_amount'], 0) }}</td>
                                    <td class="text-end font-monospace fw-bold text-danger">{{ number_format($row['pending_balance'], 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="text-center py-4 text-500">No owner settlement records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <!-- TAB 7: FINANCIAL REPORTS & CASH FLOW -->
    @elseif ($activeTab === 'financial')
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button type="button" wire:click="$set('financialSubReport', 'pnl')" class="btn btn-sm {{ $financialSubReport === 'pnl' ? 'btn-primary' : 'btn-falcon-default' }}">Profit &amp; Loss</button>
            <button type="button" wire:click="$set('financialSubReport', 'trial_balance')" class="btn btn-sm {{ $financialSubReport === 'trial_balance' ? 'btn-primary' : 'btn-falcon-default' }}">Trial Balance</button>
            <button type="button" wire:click="$set('financialSubReport', 'balance_sheet')" class="btn btn-sm {{ $financialSubReport === 'balance_sheet' ? 'btn-primary' : 'btn-falcon-default' }}">Balance Sheet</button>
            <button type="button" wire:click="$set('financialSubReport', 'cash_flow')" class="btn btn-sm {{ $financialSubReport === 'cash_flow' ? 'btn-primary' : 'btn-falcon-default' }}">Cash Flow Statement</button>
        </div>

        @if ($financialSubReport === 'cash_flow')
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-body-tertiary py-2">
                            <h6 class="mb-0">Statement of Cash Flows</h6>
                        </div>
                        <div class="card-body fs-10">
                            <h6 class="fs-11 text-uppercase text-600 mb-2">Operating Cash Inflows</h6>
                            <div class="d-flex justify-content-between ps-3 py-1">
                                <span>Collections from Commercial Customers</span>
                                <span class="font-monospace fw-bold text-success">PKR {{ number_format($reportData['inflows']['customer_collections'] ?? 0, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold border-top pt-2 mb-3">
                                <span>Total Operating Cash Inflows</span>
                                <span class="font-monospace text-success">PKR {{ number_format($reportData['inflows']['total_inflows'] ?? 0, 2) }}</span>
                            </div>

                            <h6 class="fs-11 text-uppercase text-600 mb-2">Operating Cash Outflows</h6>
                            <div class="d-flex justify-content-between ps-3 py-1">
                                <span>Diesel &amp; Fuel Refuel Payments</span>
                                <span class="font-monospace text-danger">(PKR {{ number_format($reportData['outflows']['diesel_fuel_payments'] ?? 0, 2) }})</span>
                            </div>
                            <div class="d-flex justify-content-between ps-3 py-1">
                                <span>En-Route Trip Expenses &amp; Toll Taxes</span>
                                <span class="font-monospace text-danger">(PKR {{ number_format($reportData['outflows']['trip_en_route_expenses'] ?? 0, 2) }})</span>
                            </div>
                            <div class="d-flex justify-content-between ps-3 py-1">
                                <span>Third-Party Vehicle Owner Settlements</span>
                                <span class="font-monospace text-danger">(PKR {{ number_format($reportData['outflows']['vehicle_owner_settlements'] ?? 0, 2) }})</span>
                            </div>
                            <div class="d-flex justify-content-between ps-3 py-1">
                                <span>Spare Parts &amp; Workshop Supplies</span>
                                <span class="font-monospace text-danger">(PKR {{ number_format($reportData['outflows']['parts_supplier_disbursements'] ?? 0, 2) }})</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold border-top pt-2 mb-3">
                                <span>Total Operating Cash Outflows</span>
                                <span class="font-monospace text-danger">(PKR {{ number_format($reportData['outflows']['total_outflows'] ?? 0, 2) }})</span>
                            </div>

                            <div class="d-flex justify-content-between fw-bold fs-9 border-top border-bottom py-2">
                                <span>Net Cash Generated / (Used)</span>
                                <span class="font-monospace {{ ($reportData['net_cash_flow'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                    PKR {{ number_format($reportData['net_cash_flow'] ?? 0, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($financialSubReport === 'trial_balance')
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive scrollbar">
                        <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                            <thead class="bg-200 text-900">
                                <tr>
                                    <th>Code</th>
                                    <th>Account Title</th>
                                    <th>Type</th>
                                    <th class="text-end">Debit (PKR)</th>
                                    <th class="text-end">Credit (PKR)</th>
                                </tr>
                            </thead>
                            <tbody class="align-middle">
                                @foreach ($reportData['accounts'] ?? [] as $acc)
                                    <tr>
                                        <td class="font-monospace fw-bold">{{ $acc['code'] }}</td>
                                        <td>{{ $acc['name'] }}</td>
                                        <td class="text-capitalize text-600">{{ $acc['type'] }}</td>
                                        <td class="text-end font-monospace fw-bold">{{ $acc['debit'] > 0 ? number_format($acc['debit'], 2) : '-' }}</td>
                                        <td class="text-end font-monospace fw-bold">{{ $acc['credit'] > 0 ? number_format($acc['credit'], 2) : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-body-tertiary fw-bold">
                                <tr>
                                    <td colspan="3" class="text-end text-uppercase">Total Balanced:</td>
                                    <td class="text-end font-monospace text-primary">PKR {{ number_format($reportData['total_debit'] ?? 0, 2) }}</td>
                                    <td class="text-end font-monospace text-primary">PKR {{ number_format($reportData['total_credit'] ?? 0, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body fs-10">
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="fw-bold">Total Operating Revenues:</span>
                                <span class="font-monospace fw-bold text-success">PKR {{ number_format($reportData['total_revenue'] ?? 0, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="fw-bold">Direct Operating Costs:</span>
                                <span class="font-monospace fw-bold text-danger">(PKR {{ number_format($reportData['total_direct_costs'] ?? 0, 2) }})</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span class="fw-bold">Administrative Overheads:</span>
                                <span class="font-monospace fw-bold text-danger">(PKR {{ number_format($reportData['total_operating_expenses'] ?? 0, 2) }})</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-9 pt-3">
                                <span>Net Accounting Profit / (Loss):</span>
                                <span class="font-monospace {{ ($reportData['net_income'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                    PKR {{ number_format($reportData['net_income'] ?? 0, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    <!-- TAB 8: INVENTORY & SPARES REPORTS -->
    @elseif ($activeTab === 'inventory')
        <div class="card mb-3">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0">Warehouse Stock Summary &amp; Valuation</h6>
                <span class="badge badge-subtle-primary font-monospace fs-10">Total Valuation: PKR {{ number_format($reportData['total_stock_valuation'] ?? 0, 2) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Warehouse</th>
                                <th>Item Code &amp; Name</th>
                                <th>Category</th>
                                <th class="text-end">On Hand</th>
                                <th class="text-end">Available</th>
                                <th class="text-end">Avg Cost</th>
                                <th class="text-end">Total Valuation</th>
                                <th class="text-center">Alert</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData['summary'] ?? [] as $row)
                                <tr>
                                    <td class="fw-bold">{{ $row['warehouse_name'] }}</td>
                                    <td>{{ $row['item_name'] }} <span class="font-monospace text-500">({{ $row['item_code'] }})</span></td>
                                    <td class="text-600">{{ $row['category'] }}</td>
                                    <td class="text-end fw-bold">{{ number_format($row['quantity_on_hand'], 2) }} {{ $row['uom'] }}</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($row['available_quantity'], 2) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($row['average_unit_cost'], 2) }}</td>
                                    <td class="text-end font-monospace fw-bold text-primary">{{ number_format($row['total_valuation'], 2) }}</td>
                                    <td class="text-center">
                                        @if ($row['is_low_stock'])
                                            <span class="badge badge-subtle-danger rounded-pill">Low Stock</span>
                                        @else
                                            <span class="badge badge-subtle-success rounded-pill">Normal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center py-4 text-500">No warehouse stock records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-body-tertiary py-2">
                <h6 class="mb-0">Spare Parts Issued &amp; Consumed in Maintenance (Job Cards)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th>Part Name &amp; Code</th>
                                <th>Vehicle Reg #</th>
                                <th>Job Card #</th>
                                <th>Date</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Cost</th>
                                <th class="text-end">Total Cost</th>
                            </tr>
                        </thead>
                        <tbody class="align-middle">
                            @forelse ($reportData['parts_consumption'] ?? [] as $pc)
                                <tr>
                                    <td class="fw-bold">{{ $pc['part_name'] }} <span class="font-monospace text-500">({{ $pc['part_number'] }})</span></td>
                                    <td class="text-primary fw-bold">{{ $pc['vehicle_registration'] ?? 'Fleet' }}</td>
                                    <td class="font-monospace">{{ $pc['job_card_number'] }}</td>
                                    <td>{{ $pc['scheduled_date'] }}</td>
                                    <td class="text-end fw-bold">{{ number_format($pc['quantity'], 2) }}</td>
                                    <td class="text-end font-monospace">{{ number_format($pc['unit_cost'], 2) }}</td>
                                    <td class="text-end font-monospace fw-bold text-danger">PKR {{ number_format($pc['total_cost'], 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-4 text-500">No spare parts consumed in maintenance during this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
