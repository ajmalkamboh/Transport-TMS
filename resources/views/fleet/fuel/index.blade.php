@extends('layouts.app')

@section('title', 'Fuel Management & Fleet Efficiency')

@section('content')
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 fs-10">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Fuel Control & Cards</li>
    </ol>
</nav>

@livewire('fleet.fuel-manager')
@endsection
