<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TMS') | Goods Transport Management System</title>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicons/favicon-16x16.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicons/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('assets/img/favicons/manifest.json') }}">
    <meta name="msapplication-TileImage" content="{{ asset('assets/img/favicons/mstile-150x150.png') }}">
    <meta name="theme-color" content="#ffffff">
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('vendors/simplebar/simplebar.min.js') }}"></script>

    <!-- Falcon v3.25.0 Stylesheets -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="{{ asset('vendors/simplebar/simplebar.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/theme-rtl.min.css') }}" rel="stylesheet" id="style-rtl">
    <link href="{{ asset('assets/css/theme.min.css') }}" rel="stylesheet" id="style-default">
    <link href="{{ asset('assets/css/user-rtl.min.css') }}" rel="stylesheet" id="user-style-rtl">
    <link href="{{ asset('assets/css/user.min.css') }}" rel="stylesheet" id="user-style-default">
    <script>
        var isRTL = JSON.parse(localStorage.getItem('isRTL'));
        if (isRTL) {
            var linkDefault = document.getElementById('style-default');
            var userLinkDefault = document.getElementById('user-style-default');
            linkDefault.setAttribute('disabled', true);
            userLinkDefault.setAttribute('disabled', true);
            document.querySelector('html').setAttribute('dir', 'rtl');
        } else {
            var linkRTL = document.getElementById('style-rtl');
            var userLinkRTL = document.getElementById('user-style-rtl');
            linkRTL.setAttribute('disabled', true);
            userLinkRTL.setAttribute('disabled', true);
        }
    </script>

    @livewireStyles
    @stack('styles')
</head>

<body>
    <main class="main" id="top">
        <div class="container-fluid" data-layout="container">
            <script>
                var isFluid = JSON.parse(localStorage.getItem('isFluid'));
                if (isFluid === false) {
                    var container = document.querySelector('[data-layout]');
                    container.classList.remove('container-fluid');
                    container.classList.add('container');
                }
            </script>

            <!-- Falcon Vertical Sidebar Navigation -->
            <nav class="navbar navbar-light navbar-vertical navbar-expand-xl">
                <script>
                    var navbarStyle = localStorage.getItem("navbarStyle");
                    if (navbarStyle && navbarStyle !== 'transparent') {
                        document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
                    }
                </script>
                <div class="d-flex align-items-center">
                    <div class="toggle-icon-wrapper">
                        <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Toggle Navigation">
                            <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
                        </button>
                    </div>
                    <a class="navbar-brand" href="{{ auth()->user()->isSuperAdmin() ? route('saas.dashboard') : route('dashboard') }}">
                        <div class="d-flex align-items-center py-3">
                            <img class="me-2" src="{{ asset('assets/img/icons/spot-illustrations/falcon.png') }}" alt="TMS" width="36" />
                            <span class="font-sans-serif text-primary fw-bolder">TMS</span>
                        </div>
                    </a>
                </div>

                <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
                    <div class="navbar-vertical-content scrollbar">
                        <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Logistics Operations</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" role="button">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-chart-pie"></span></span>
                                        <span class="nav-link-text ps-1">Dashboard</span>
                                    </div>
                                </a>
                            </li>

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_fleet') || auth()->user()->hasPermission('manage_fleet'))
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Fleet &amp; Drivers</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link dropdown-indicator" href="#nav-fleet" role="button" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('fleet.*') ? 'true' : 'false' }}" aria-controls="nav-fleet">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-truck-moving"></span></span>
                                        <span class="nav-link-text ps-1">Fleet Management</span>
                                    </div>
                                </a>
                                <ul class="nav collapse {{ request()->routeIs('fleet.*') ? 'show' : '' }}" id="nav-fleet">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('fleet.vehicles*') ? 'active' : '' }}" href="{{ route('fleet.vehicles') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Fleet Vehicles</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('fleet.owners*') ? 'active' : '' }}" href="{{ route('fleet.owners') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Vehicle Owners</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('fleet.drivers*') ? 'active' : '' }}" href="{{ route('fleet.drivers') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Commercial Drivers</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('fleet.alerts*') ? 'active' : '' }}" href="{{ route('fleet.alerts') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Document Expiries</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('fleet.fuel*') ? 'active' : '' }}" href="{{ route('fleet.fuel') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Fuel Control &amp; Cards</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('fleet.workshop*') ? 'active' : '' }}" href="{{ route('fleet.workshop') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Workshop &amp; Repairs</span></div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_customers') || auth()->user()->hasPermission('view_bookings') || auth()->user()->hasPermission('view_consignments'))
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Commercial &amp; Dispatch</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link dropdown-indicator" href="#nav-commercial" role="button" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('commercial.*') ? 'true' : 'false' }}" aria-controls="nav-commercial">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-briefcase"></span></span>
                                        <span class="nav-link-text ps-1">Commercial Booking</span>
                                    </div>
                                </a>
                                <ul class="nav collapse {{ request()->routeIs('commercial.*') ? 'show' : '' }}" id="nav-commercial">
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_customers'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('commercial.customers*') ? 'active' : '' }}" href="{{ route('commercial.customers') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Customers &amp; Contracts</span></div>
                                        </a>
                                    </li>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_quotations'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('commercial.quotations*') ? 'active' : '' }}" href="{{ route('commercial.quotations') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Freight Quotations</span></div>
                                        </a>
                                    </li>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_bookings'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('commercial.bookings*') ? 'active' : '' }}" href="{{ route('commercial.bookings') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Cargo Bookings</span></div>
                                        </a>
                                    </li>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_consignments'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('commercial.consignments*') ? 'active' : '' }}" href="{{ route('commercial.consignments') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Consignments (Bilties)</span></div>
                                        </a>
                                    </li>
                                    @endif
                                </ul>

                                <a class="nav-link dropdown-indicator" href="#nav-operations" role="button" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('operations.*') ? 'true' : 'false' }}" aria-controls="nav-operations">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-route"></span></span>
                                        <span class="nav-link-text ps-1">Trip &amp; POD Operations</span>
                                    </div>
                                </a>
                                <ul class="nav collapse {{ request()->routeIs('operations.*') ? 'show' : '' }}" id="nav-operations">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('operations.trips*') ? 'active' : '' }}" href="{{ route('operations.trips') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Trips &amp; Dispatch</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('operations.deliveries*') ? 'active' : '' }}" href="{{ route('operations.deliveries') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Deliveries &amp; POD</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('operations.expenses*') ? 'active' : '' }}" href="{{ route('operations.expenses') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Trip Expenses</span></div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @elseif(auth()->user()->hasPermission('view_trips'))
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Trip &amp; Delivery Operations</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link {{ request()->routeIs('operations.trips*') ? 'active' : '' }}" href="{{ route('operations.trips') }}">
                                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-route"></span></span><span class="nav-link-text ps-1">Trips &amp; Dispatch</span></div>
                                </a>
                                <a class="nav-link {{ request()->routeIs('operations.deliveries*') ? 'active' : '' }}" href="{{ route('operations.deliveries') }}">
                                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-clipboard-check"></span></span><span class="nav-link-text ps-1">Deliveries &amp; POD</span></div>
                                </a>
                                <a class="nav-link {{ request()->routeIs('operations.expenses*') ? 'active' : '' }}" href="{{ route('operations.expenses') }}">
                                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-money-bill-wave"></span></span><span class="nav-link-text ps-1">Trip Expenses</span></div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_ledger') || auth()->user()->hasPermission('view_invoices'))
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Finance &amp; Inventory</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link dropdown-indicator" href="#nav-finance" role="button" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('finance.*') ? 'true' : 'false' }}" aria-controls="nav-finance">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-coins"></span></span>
                                        <span class="nav-link-text ps-1">Finance &amp; Ledger</span>
                                    </div>
                                </a>
                                <ul class="nav collapse {{ request()->routeIs('finance.*') ? 'show' : '' }}" id="nav-finance">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.chart-of-accounts*') ? 'active' : '' }}" href="{{ route('finance.chart-of-accounts') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Chart of Accounts</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.vouchers*') ? 'active' : '' }}" href="{{ route('finance.vouchers') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Vouchers &amp; GL</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.invoices*') ? 'active' : '' }}" href="{{ route('finance.invoices') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Customer Invoicing</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.banking*') ? 'active' : '' }}" href="{{ route('finance.banking') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Bank &amp; Cashbook</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.driver-settlements*') ? 'active' : '' }}" href="{{ route('finance.driver-settlements') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Driver Settlements</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.settlements*') ? 'active' : '' }}" href="{{ route('finance.settlements') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Owner Settlements</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('finance.reports*') ? 'active' : '' }}" href="{{ route('finance.reports') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Financial Statements</span></div>
                                        </a>
                                    </li>
                                </ul>

                                <a class="nav-link dropdown-indicator" href="#nav-inventory" role="button" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('inventory.*') ? 'true' : 'false' }}" aria-controls="nav-inventory">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-boxes"></span></span>
                                        <span class="nav-link-text ps-1">Inventory &amp; Stores</span>
                                    </div>
                                </a>
                                <ul class="nav collapse {{ request()->routeIs('inventory.*') ? 'show' : '' }}" id="nav-inventory">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('inventory.items*') ? 'active' : '' }}" href="{{ route('inventory.items') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Inventory Masters</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('inventory.stocks*') ? 'active' : '' }}" href="{{ route('inventory.stocks') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Warehouse Stocks</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('inventory.procurement*') ? 'active' : '' }}" href="{{ route('inventory.procurement') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Procurement &amp; Bills</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('inventory.ledger*') ? 'active' : '' }}" href="{{ route('inventory.ledger') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Stock Ledger</span></div>
                                        </a>
                                    </li>
                                </ul>

                                <a class="nav-link {{ request()->routeIs('reports*') ? 'active' : '' }}" href="{{ route('reports.index') }}" role="button">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-chart-line"></span></span>
                                        <span class="nav-link-text ps-1">BI Reports Center</span>
                                        <span class="badge rounded-pill ms-2 badge-subtle-primary">BI</span>
                                    </div>
                                </a>
                            </li>
                            @endif

                            <!-- Stakeholder Portals & Mobile Driver App -->
                            @if(auth()->user()->customer_id || auth()->user()->vehicle_owner_id || auth()->user()->driver_id || auth()->user()->isTenantAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Portals &amp; Field App</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                @if(auth()->user()->customer_id || auth()->user()->isTenantAdmin() || auth()->user()->isSuperAdmin())
                                <a class="nav-link {{ request()->routeIs('portal.customer.*') ? 'active' : '' }}" href="{{ route('portal.customer.dashboard') }}">
                                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-shipping-fast"></span></span><span class="nav-link-text ps-1">Customer Portal</span></div>
                                </a>
                                @endif
                                @if(auth()->user()->vehicle_owner_id || auth()->user()->isTenantAdmin() || auth()->user()->isSuperAdmin())
                                <a class="nav-link {{ request()->routeIs('portal.owner.*') ? 'active' : '' }}" href="{{ route('portal.owner.dashboard') }}">
                                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-user-tie"></span></span><span class="nav-link-text ps-1">Owner Portal</span></div>
                                </a>
                                @endif
                                @if(auth()->user()->driver_id || auth()->user()->isTenantAdmin() || auth()->user()->isSuperAdmin())
                                <a class="nav-link {{ request()->routeIs('mobile.driver.*') ? 'active' : '' }}" href="{{ route('mobile.driver.dashboard') }}">
                                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-mobile-alt"></span></span><span class="nav-link-text ps-1">Driver Mobile App</span></div>
                                </a>
                                @endif
                            </li>
                            @endif

                            @if(auth()->user()->isSuperAdmin())
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">SaaS Platform Governance</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link {{ request()->routeIs('saas.dashboard') ? 'active' : '' }}" href="{{ route('saas.dashboard') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-crown text-warning"></span></span>
                                        <span class="nav-link-text ps-1">Platform Dashboard</span>
                                    </div>
                                </a>
                                <a class="nav-link {{ request()->routeIs('saas.tenants') ? 'active' : '' }}" href="{{ route('saas.tenants') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-building"></span></span>
                                        <span class="nav-link-text ps-1">Transport Companies</span>
                                    </div>
                                </a>
                                <a class="nav-link {{ request()->routeIs('saas.plans') ? 'active' : '' }}" href="{{ route('saas.plans') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-layer-group"></span></span>
                                        <span class="nav-link-text ps-1">Subscription Plans</span>
                                    </div>
                                </a>
                                <a class="nav-link {{ request()->routeIs('saas.billing') ? 'active' : '' }}" href="{{ route('saas.billing') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-file-invoice-dollar"></span></span>
                                        <span class="nav-link-text ps-1">SaaS Billing &amp; Receipts</span>
                                    </div>
                                </a>
                            </li>
                            @endif

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('view_users'))
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Administration</div>
                                    <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
                                </div>
                                <a class="nav-link dropdown-indicator" href="#nav-settings" role="button" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('admin.*', 'settings.*', 'onboarding') ? 'true' : 'false' }}" aria-controls="nav-settings">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-icon"><span class="fas fa-cog"></span></span>
                                        <span class="nav-link-text ps-1">Settings &amp; Access</span>
                                    </div>
                                </a>
                                <ul class="nav collapse {{ request()->routeIs('admin.*', 'settings.*', 'onboarding') ? 'show' : '' }}" id="nav-settings">
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">User &amp; Role Management</span></div>
                                        </a>
                                    </li>
                                    @if(auth()->user()->company_id || auth()->user()->isSuperAdmin())
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('settings.company') ? 'active' : '' }}" href="{{ route('settings.company') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Company Profile</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('settings.branches') ? 'active' : '' }}" href="{{ route('settings.branches') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Branch Management</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('settings.financial') ? 'active' : '' }}" href="{{ route('settings.financial') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Fiscal Periods</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('settings.master-data') ? 'active' : '' }}" href="{{ route('settings.master-data') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Master Data Lookups</span></div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('onboarding') ? 'active' : '' }}" href="{{ route('onboarding') }}">
                                            <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Setup Wizard</span></div>
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="content">
                <!-- Falcon Top Glass Navbar -->
                <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand">
                    <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation">
                        <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
                    </button>
                    <a class="navbar-brand me-1 me-sm-3" href="{{ auth()->user()->isSuperAdmin() ? route('saas.dashboard') : route('dashboard') }}">
                        <div class="d-flex align-items-center">
                            <img class="me-2" src="{{ asset('assets/img/icons/spot-illustrations/falcon.png') }}" alt="TMS" width="32" />
                            <span class="font-sans-serif text-primary fw-bolder">TMS</span>
                        </div>
                    </a>

                    <!-- Active Tenant & Branch Context -->
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        @if(auth()->user()->company)
                            <span class="badge badge-subtle-primary px-3 py-2 fs-10">
                                <span class="fas fa-building me-1"></span> {{ auth()->user()->company->name }}
                            </span>
                        @elseif(auth()->user()->isSuperAdmin())
                            <span class="badge badge-subtle-warning px-3 py-2 fs-10">
                                <span class="fas fa-crown me-1"></span> Platform Super Administrator
                            </span>
                            @php
                                $allTenantCompanies = \App\Models\Company::orderBy('name')->get();
                                $activeScopedCompanyId = app(\App\Services\TenantContextService::class)->getCompanyId() ?? session('scoped_company_id') ?? $allTenantCompanies->first()?->id;
                            @endphp
                            @if($allTenantCompanies->isNotEmpty())
                                <form action="{{ route('tenant.switch') }}" method="POST" class="d-inline-flex align-items-center">
                                    @csrf
                                    <label class="fs-10 text-600 mb-0 me-1 d-none d-md-inline"><span class="fas fa-building me-1"></span>Tenant:</label>
                                    <select name="company_id" class="form-select form-select-sm" onchange="this.form.submit()" style="max-width: 240px;">
                                        @foreach($allTenantCompanies as $tc)
                                            <option value="{{ $tc->id }}" {{ $activeScopedCompanyId == $tc->id ? 'selected' : '' }}>
                                                {{ $tc->name }} ({{ $tc->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        @endif

                        @if(!auth()->user()->isSuperAdmin() && isset($accessibleBranches) && $accessibleBranches->count() > 1)
                            <form action="{{ route('branch.switch') }}" method="POST" class="d-inline-flex align-items-center">
                                @csrf
                                <label class="fs-10 text-600 mb-0 me-1 d-none d-md-inline"><span class="fas fa-map-marker-alt me-1"></span>Hub:</label>
                                <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()" style="max-width: 210px;">
                                    @foreach($accessibleBranches as $b)
                                        <option value="{{ $b->id }}" {{ (session('active_branch_id', auth()->user()->branch_id) == $b->id) ? 'selected' : '' }}>
                                            {{ $b->city }} ({{ $b->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @elseif(auth()->user()->branch)
                            <span class="badge badge-subtle-secondary px-2 py-1 fs-10">
                                <span class="fas fa-code-branch me-1"></span> {{ auth()->user()->branch->name }}
                            </span>
                        @endif
                    </div>

                    <!-- Right Topbar Icons: Theme Switcher, Settings Customizer, User Menu -->
                    <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
                        <li class="nav-item ps-2 pe-0">
                            <div class="dropdown theme-control-dropdown">
                                <a class="nav-link d-flex align-items-center dropdown-toggle fa-icon-wait fs-9 pe-1 py-0" href="#" role="button" id="themeSwitchDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="fas fa-sun fs-7" data-fa-transform="shrink-2" data-theme-dropdown-toggle-icon="light"></span>
                                    <span class="fas fa-moon fs-7" data-fa-transform="shrink-3" data-theme-dropdown-toggle-icon="dark"></span>
                                    <span class="fas fa-adjust fs-7" data-fa-transform="shrink-2" data-theme-dropdown-toggle-icon="auto"></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-caret border py-0 mt-3" aria-labelledby="themeSwitchDropdown">
                                    <div class="bg-white dark__bg-1000 rounded-2 py-2">
                                        <button class="dropdown-item d-flex align-items-center gap-2" type="button" value="light" data-theme-control="theme"><span class="fas fa-sun"></span>Light<span class="fas fa-check dropdown-check-icon ms-auto text-600"></span></button>
                                        <button class="dropdown-item d-flex align-items-center gap-2" type="button" value="dark" data-theme-control="theme"><span class="fas fa-moon"></span>Dark<span class="fas fa-check dropdown-check-icon ms-auto text-600"></span></button>
                                        <button class="dropdown-item d-flex align-items-center gap-2" type="button" value="auto" data-theme-control="theme"><span class="fas fa-adjust"></span>Auto<span class="fas fa-check dropdown-check-icon ms-auto text-600"></span></button>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item d-none d-sm-block">
                            <a class="nav-link px-2" href="#settings-offcanvas" data-bs-toggle="offcanvas" title="Customize Theme">
                                <span class="fas fa-palette fs-8 text-primary"></span>
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="avatar avatar-xl">
                                    <div class="avatar-name rounded-circle">
                                        <span>{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-caret dropdown-menu-end py-0" aria-labelledby="navbarDropdownUser">
                                <div class="bg-white dark__bg-1000 rounded-2 py-2">
                                    <div class="px-3 py-2">
                                        <div class="fw-semi-bold text-900">{{ auth()->user()->name }}</div>
                                        <div class="fs-11 text-500">{{ auth()->user()->email }}</div>
                                        <span class="badge badge-subtle-info mt-1">{{ auth()->user()->role?->name ?? (auth()->user()->isSuperAdmin() ? 'Super Admin' : 'User') }}</span>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    @if(auth()->user()->company_id && (auth()->user()->isTenantAdmin() || auth()->user()->hasPermission('manage_company_profile')))
                                        <a class="dropdown-item" href="{{ route('settings.company') }}"><span class="fas fa-cog me-1 text-600"></span> Company Settings</a>
                                    @endif
                                    <a class="dropdown-item" href="#settings-offcanvas" data-bs-toggle="offcanvas"><span class="fas fa-palette me-1 text-600"></span> Theme Appearance</a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <span class="fas fa-sign-out-alt me-1"></span> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>

                <!-- Main Page Content -->
                <div class="pt-2">
                    @if(session('success') || session('status'))
                        <div class="alert alert-success border-0 d-flex align-items-center alert-dismissible fade show" role="alert">
                            <div class="bg-success me-3 icon-item"><span class="fas fa-check-circle text-white fs-6"></span></div>
                            <p class="mb-0 flex-1">{{ session('success') ?? session('status') }}</p>
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 d-flex align-items-center alert-dismissible fade show" role="alert">
                            <div class="bg-danger me-3 icon-item"><span class="fas fa-times-circle text-white fs-6"></span></div>
                            <p class="mb-0 flex-1">{{ session('error') }}</p>
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{ $slot ?? '' }}
                    @yield('content')
                </div>

                <!-- Falcon Footer -->
                <footer class="footer">
                    <div class="row g-0 justify-content-between fs-10 mt-4 mb-3">
                        <div class="col-12 col-sm-auto text-center">
                            <p class="mb-0 text-600">Goods Transport Management System <span class="d-none d-sm-inline-block">| </span><br class="d-sm-none" /> {{ date('Y') }} &copy; Enterprise Logistics ERP</p>
                        </div>
                        <div class="col-12 col-sm-auto text-center">
                            <p class="mb-0 text-600">Falcon UI v3.25.0</p>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </main>

    <!-- Falcon v3.25.0 Theme Settings Offcanvas -->
    <div class="offcanvas offcanvas-end settings-panel border-0" id="settings-offcanvas" tabindex="-1" aria-labelledby="settings-offcanvas">
        <div class="offcanvas-header settings-panel-header justify-content-between bg-shape">
            <div class="z-1 py-1">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="text-white mb-0 me-2"><span class="fas fa-palette me-2 fs-9"></span>Theme Settings</h5>
                    <button class="btn btn-primary btn-sm rounded-pill mt-0 mb-0" data-theme-control="reset" style="font-size:12px">
                        <span class="fas fa-redo-alt me-1" data-fa-transform="shrink-3"></span>Reset
                    </button>
                </div>
                <p class="mb-0 fs-10 text-white opacity-75">Customize your workspace appearance</p>
            </div>
            <div class="z-1" data-bs-theme="dark">
                <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
        </div>
        <div class="offcanvas-body scrollbar-overlay px-x1 h-100" id="themeController">
            <h5 class="fs-9">Color Scheme</h5>
            <p class="fs-10">Choose the perfect color mode for your app.</p>
            <div class="btn-group d-block w-100 btn-group-navbar-style">
                <div class="row gx-2">
                    <div class="col-4">
                        <input class="btn-check" id="themeSwitcherLight" name="theme-color" type="radio" value="light" data-theme-control="theme" />
                        <label class="btn d-inline-block btn-navbar-style fs-10" for="themeSwitcherLight">
                            <span class="hover-overlay mb-2 rounded d-block"><img class="img-fluid img-prototype mb-0" src="{{ asset('assets/img/generic/falcon-mode-default.jpg') }}" alt="" /></span>
                            <span class="label-text">Light</span>
                        </label>
                    </div>
                    <div class="col-4">
                        <input class="btn-check" id="themeSwitcherDark" name="theme-color" type="radio" value="dark" data-theme-control="theme" />
                        <label class="btn d-inline-block btn-navbar-style fs-10" for="themeSwitcherDark">
                            <span class="hover-overlay mb-2 rounded d-block"><img class="img-fluid img-prototype mb-0" src="{{ asset('assets/img/generic/falcon-mode-dark.jpg') }}" alt="" /></span>
                            <span class="label-text">Dark</span>
                        </label>
                    </div>
                    <div class="col-4">
                        <input class="btn-check" id="themeSwitcherAuto" name="theme-color" type="radio" value="auto" data-theme-control="theme" />
                        <label class="btn d-inline-block btn-navbar-style fs-10" for="themeSwitcherAuto">
                            <span class="hover-overlay mb-2 rounded d-block"><img class="img-fluid img-prototype mb-0" src="{{ asset('assets/img/generic/falcon-mode-auto.jpg') }}" alt="" /></span>
                            <span class="label-text">Auto</span>
                        </label>
                    </div>
                </div>
            </div>
            <hr />
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-start">
                    <img class="me-2" src="{{ asset('assets/img/icons/left-arrow-from-left.svg') }}" width="20" alt="" />
                    <div class="flex-1">
                        <h5 class="fs-9">RTL Mode</h5>
                        <p class="fs-10 mb-0">Switch your language direction</p>
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input ms-0" id="mode-rtl" type="checkbox" data-theme-control="isRTL" />
                </div>
            </div>
            <hr />
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-start">
                    <img class="me-2" src="{{ asset('assets/img/icons/arrows-h.svg') }}" width="20" alt="" />
                    <div class="flex-1">
                        <h5 class="fs-9">Fluid Layout</h5>
                        <p class="fs-10 mb-0">Toggle full-width container layout</p>
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input ms-0" id="mode-fluid" type="checkbox" data-theme-control="isFluid" />
                </div>
            </div>
            <hr />
            <h5 class="fs-9 d-flex align-items-center">Vertical Navbar Style</h5>
            <p class="fs-10 mb-2">Switch between styles for your vertical navbar</p>
            <div class="btn-group d-block w-100 btn-group-navbar-style">
                <div class="row gx-2">
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-transparent" type="radio" name="navbarStyle" value="transparent" data-theme-control="navbarStyle" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-transparent"><img class="img-fluid img-prototype" src="{{ asset('assets/img/generic/default.png') }}" alt="" /><span class="label-text">Transparent</span></label>
                    </div>
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-inverted" type="radio" name="navbarStyle" value="inverted" data-theme-control="navbarStyle" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-inverted"><img class="img-fluid img-prototype" src="{{ asset('assets/img/generic/inverted.png') }}" alt="" /><span class="label-text">Inverted</span></label>
                    </div>
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-card" type="radio" name="navbarStyle" value="card" data-theme-control="navbarStyle" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-card"><img class="img-fluid img-prototype" src="{{ asset('assets/img/generic/card.png') }}" alt="" /><span class="label-text">Card</span></label>
                    </div>
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-vibrant" type="radio" name="navbarStyle" value="vibrant" data-theme-control="navbarStyle" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-vibrant"><img class="img-fluid img-prototype" src="{{ asset('assets/img/generic/vibrant.png') }}" alt="" /><span class="label-text">Vibrant</span></label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Falcon & Bootstrap JavaScripts -->
    <script src="{{ asset('vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendors/anchorjs/anchor.min.js') }}"></script>
    <script src="{{ asset('vendors/is/is.min.js') }}"></script>
    <script src="{{ asset('vendors/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('vendors/fontawesome/all.min.js') }}"></script>
    <script src="{{ asset('vendors/lodash/lodash.min.js') }}"></script>
    <script src="{{ asset('vendors/list.js/list.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme.min.js') }}"></script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
