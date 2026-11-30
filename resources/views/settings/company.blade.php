@extends('layouts.app')

@section('title', 'Company Profile & System Settings')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-l me-3">
                            <div class="avatar-name rounded-circle bg-primary-subtle text-primary"><span class="fas fa-building"></span></div>
                        </div>
                        <div>
                            <h5 class="fw-bolder mb-0 text-primary">Transport Company Profile & Settings</h5>
                            <div class="fs-10 text-muted">Manage legal registration, tax configuration, operating currency, and localization parameters.</div>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('settings.branches') }}" class="btn btn-falcon-primary btn-sm me-1">
                            <i class="fas fa-code-branch me-1"></i> Branches
                        </a>
                        <a href="{{ route('settings.financial') }}" class="btn btn-falcon-default btn-sm me-1">
                            <i class="fas fa-calendar-alt me-1"></i> Fiscal Years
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
        @livewire('settings.company-profile-manager')
    </div>
</div>
@endsection

