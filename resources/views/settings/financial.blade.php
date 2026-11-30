@extends('layouts.app')

@section('title', 'Financial Configuration & Fiscal Periods')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-l me-3">
                            <div class="avatar-name rounded-circle bg-primary-subtle text-primary"><span class="fas fa-calendar-alt"></span></div>
                        </div>
                        <div>
                            <h5 class="fw-bolder mb-0 text-primary">Financial Configuration & Accounting Periods</h5>
                            <div class="fs-10 text-muted">Govern fiscal calendar years, monthly accounting periods, and ledger posting lock rules.</div>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('settings.company') }}" class="btn btn-falcon-default btn-sm me-1">
                            <i class="fas fa-building me-1"></i> Company Profile
                        </a>
                        <a href="{{ route('settings.branches') }}" class="btn btn-falcon-default btn-sm me-1">
                            <i class="fas fa-code-branch me-1"></i> Branches
                        </a>
                        <a href="{{ route('settings.master-data') }}" class="btn btn-falcon-default btn-sm">
                            <i class="fas fa-database me-1"></i> Master Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12">
        @livewire('settings.financial-settings-manager')
    </div>
</div>
@endsection

