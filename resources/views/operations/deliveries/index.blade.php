@extends('layouts.app')

@section('title', 'Deliveries & Proof of Delivery (POD)')

@section('content')
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 fs-10">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Deliveries & POD</li>
    </ol>
</nav>

@livewire('operations.delivery-manager')
@endsection
