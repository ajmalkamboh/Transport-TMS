@extends('layouts.app')

@section('title', 'Driver Voyage Settlements')

@section('content')
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 fs-10">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Driver Voyage Settlements</li>
    </ol>
</nav>

@livewire('finance.driver-settlement-manager')
@endsection
