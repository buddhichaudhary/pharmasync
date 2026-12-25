@extends('layouts.app')
@php $editing = $pharmacy->exists; @endphp
@section('title', $editing ? 'Edit pharmacy' : 'Add pharmacy')

@section('content')
<h1 class="h3 mb-3">{{ $editing ? 'Edit pharmacy' : 'Add pharmacy' }}</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ $editing ? route('pharmacies.update', $pharmacy) : route('pharmacies.store') }}" class="card card-body shadow-sm" style="max-width: 560px" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="name">Pharmacy name</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $pharmacy->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="address">Address</label>
        <input class="form-control" id="address" name="address" value="{{ old('address', $pharmacy->address) }}">
    </div>
    <div class="mb-3">
        <label class="form-label" for="phone">Phone</label>
        <input class="form-control" id="phone" name="phone" value="{{ old('phone', $pharmacy->phone) }}">
    </div>
    @php $postBack = $errors->any(); @endphp
    <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked($postBack ? old('is_active') : $pharmacy->is_active)>
        <label class="form-check-label" for="is_active">Active</label>
    </div>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="in_redistribution" name="in_redistribution" value="1" @checked($postBack ? old('in_redistribution') : $pharmacy->in_redistribution)>
        <label class="form-check-label" for="in_redistribution">Takes part in stock redistribution</label>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-link" href="{{ route('pharmacies.index') }}">Cancel</a>
    </div>
</form>
@endsection
