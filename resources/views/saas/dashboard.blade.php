@extends('layouts.app')

@section('title', 'Super Admin & SaaS Governance')

@section('content')
<!-- Falcon SaaS Governance Banner -->
<div class="card mb-3 overflow-hidden">
    <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-4.png') }});"></div>
    <div class="card-body position-relative py-3">
        <div class="row flex-between-center g-3">
            <div class="col-md-auto">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-xl me-3">
                        <div class="avatar-name rounded-circle bg-warning-subtle text-warning"><span class="fas fa-crown fs-7"></span></div>
                    </div>
                    <div>
                        <h4 class="text-primary fw-bold mb-0">Platform SaaS Governance Console</h4>
                        <div class="fs-10 text-600">Governance of multi-tenant transport companies, subscription tiers, MRR analytics, and platform billing.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-auto d-flex flex-wrap gap-2">
                <a href="{{ route('saas.tenants') }}" class="btn btn-primary btn-sm">
                    <span class="fas fa-plus-circle me-1"></span> Provision Tenant
                </a>
                <a href="{{ route('saas.plans') }}" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-layer-group me-1"></span> Subscription Plans
                </a>
                <a href="{{ route('saas.billing') }}" class="btn btn-falcon-default btn-sm">
                    <span class="fas fa-file-invoice-dollar me-1"></span> SaaS Billing
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Platform KPI Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="fs-11 text-600 text-uppercase fw-semi-bold">Total Tenants</div>
                <h3 class="fw-bold text-primary mb-0 mt-1">{{ $totalCompanies }}</h3>
                <div class="fs-11 text-500 mt-1">Registered Logistics Companies</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="fs-11 text-success text-uppercase fw-semi-bold">Active Tenants</div>
                <h3 class="fw-bold text-success mb-0 mt-1">{{ $activeTenants }}</h3>
                <div class="fs-11 text-500 mt-1">Operational &amp; Compliant</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="fs-11 text-danger text-uppercase fw-semi-bold">Suspended</div>
                <h3 class="fw-bold text-danger mb-0 mt-1">{{ $suspendedTenants }}</h3>
                <div class="fs-11 text-500 mt-1">Locked / Past Due</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="fs-11 text-info text-uppercase fw-semi-bold">Free Trials</div>
                <h3 class="fw-bold text-info mb-0 mt-1">{{ $trialTenants }}</h3>
                <div class="fs-11 text-500 mt-1">Evaluating Platform</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="fs-11 text-700 text-uppercase fw-semi-bold">Active Subs</div>
                <h3 class="fw-bold text-900 mb-0 mt-1">{{ $activeSubscriptions }}</h3>
                <div class="fs-11 text-500 mt-1">Current Active Plans</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-4 col-xl-2">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="fs-11 text-warning text-uppercase fw-semi-bold">Expired Subs</div>
                <h3 class="fw-bold text-warning mb-0 mt-1">{{ $expiredSubscriptions }}</h3>
                <div class="fs-11 text-500 mt-1">Requires Renewal</div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue & Billing Row -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-1.png') }});"></div>
            <div class="card-body position-relative p-3">
                <h6 class="text-600 mb-1">Monthly Recurring Revenue (MRR)</h6>
                <div class="display-4 fs-6 fw-bold text-primary mb-1">PKR {{ number_format($mrr, 0) }}</div>
                <div class="fs-11 text-600">Normalized monthly subscription rate</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-2.png') }});"></div>
            <div class="card-body position-relative p-3">
                <h6 class="text-600 mb-1">Total Collected Revenue</h6>
                <div class="display-4 fs-6 fw-bold text-success mb-1">PKR {{ number_format($totalRevenue, 0) }}</div>
                <div class="fs-11 text-600">Verified subscription receipts</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-3.png') }});"></div>
            <div class="card-body position-relative p-3">
                <h6 class="text-600 mb-1">Pending Invoices Amount</h6>
                <div class="display-4 fs-6 fw-bold text-danger mb-1">PKR {{ number_format($pendingInvoicesAmount, 0) }}</div>
                <div class="fs-11 text-600">Unpaid platform billing</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 overflow-hidden">
            <div class="bg-holder bg-card" style="background-image:url({{ asset('assets/img/icons/spot-illustrations/corner-4.png') }});"></div>
            <div class="card-body position-relative p-3">
                <h6 class="text-600 mb-1">Pending Payment Verifications</h6>
                <div class="display-4 fs-6 fw-bold text-warning mb-1">{{ $pendingPayments }}</div>
                <div class="fs-11 text-600">Bank transfer receipts to review</div>
            </div>
        </div>
    </div>
</div>

<!-- Main Feed: Recent Tenants and Recent Platform Invoices -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0"><span class="fas fa-building me-2 text-primary"></span>Transport Companies Feed</h6>
                <a href="{{ route('saas.tenants') }}" class="btn btn-link btn-sm px-0">View All Tenants <span class="fas fa-chevron-right ms-1 fs-11"></span></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200">
                            <tr>
                                <th class="text-900">Company</th>
                                <th class="text-900">Plan</th>
                                <th class="text-900">Owner</th>
                                <th class="text-900">Status</th>
                                <th class="text-900">Expiry</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTenants as $t)
                            <tr class="align-middle">
                                <td>
                                    <div class="fw-semi-bold text-primary">{{ $t->name }}</div>
                                    <div class="fs-11 text-500">Code: {{ $t->code }} | Slug: {{ $t->slug }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-subtle-info">{{ $t->plan?->name ?? 'Custom' }}</span>
                                </td>
                                <td>
                                    <div class="text-800">{{ $t->owner?->name ?? 'Unassigned' }}</div>
                                    <div class="fs-11 text-500">{{ $t->owner?->email }}</div>
                                </td>
                                <td>
                                    @if($t->status === 'active')
                                        <span class="badge badge-subtle-success rounded-pill">Active</span>
                                    @elseif($t->status === 'suspended')
                                        <span class="badge badge-subtle-danger rounded-pill">Suspended</span>
                                    @elseif($t->status === 'trial')
                                        <span class="badge badge-subtle-info rounded-pill">Trial</span>
                                    @else
                                        <span class="badge badge-subtle-secondary rounded-pill">{{ ucfirst($t->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    {{ $t->subscription_expires_at ? $t->subscription_expires_at->format('d M Y') : 'N/A' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-500">No transport companies provisioned yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-body-tertiary d-flex flex-between-center py-2">
                <h6 class="mb-0"><span class="fas fa-receipt me-2 text-success"></span>Recent SaaS Subscription Payments</h6>
                <a href="{{ route('saas.billing') }}" class="btn btn-link btn-sm px-0">Billing Console <span class="fas fa-chevron-right ms-1 fs-11"></span></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0 overflow-hidden">
                        <thead class="bg-200">
                            <tr>
                                <th class="text-900">Payment #</th>
                                <th class="text-900">Company</th>
                                <th class="text-900">Amount</th>
                                <th class="text-900">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPayments as $p)
                            <tr class="align-middle">
                                <td>
                                    <div class="fw-semi-bold text-900">{{ $p->payment_number }}</div>
                                    <div class="fs-11 text-500">{{ $p->payment_date->format('d M Y') }} &bull; {{ strtoupper($p->payment_method) }}</div>
                                </td>
                                <td class="text-primary fw-medium">{{ $p->company?->name }}</td>
                                <td class="fw-bold text-success text-nowrap">PKR {{ number_format($p->amount, 2) }}</td>
                                <td>
                                    @if($p->status === 'verified')
                                        <span class="badge badge-subtle-success rounded-pill">Verified</span>
                                    @elseif($p->status === 'pending_verification')
                                        <span class="badge badge-subtle-warning rounded-pill">Pending</span>
                                    @else
                                        <span class="badge badge-subtle-danger rounded-pill">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-500">No subscription payments logged yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
