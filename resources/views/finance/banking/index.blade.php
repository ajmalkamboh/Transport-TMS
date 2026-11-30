@extends('layouts.app')

@section('title', 'Bank & Cash Management')

@section('content')
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 fs-10">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Bank & Cash Management</li>
    </ol>
</nav>

@livewire('finance.bank-manager')
@endsection
