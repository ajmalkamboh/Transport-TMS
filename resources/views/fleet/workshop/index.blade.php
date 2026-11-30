@extends('layouts.app')

@section('title', 'Workshop Management & Vehicle Maintenance')

@section('content')
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 fs-10">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Workshop & Repairs</li>
    </ol>
</nav>

@livewire('fleet.workshop-manager')
@endsection
