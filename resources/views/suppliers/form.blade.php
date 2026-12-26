@extends('layouts.app')
@php $editing = $supplier->exists; @endphp
@section('title', $editing ? 'Edit supplier' : 'Add supplier')

@section('content')
<h1 class="h3 mb-3">{{ $editing ? 'Edit supplier' : 'Add supplier' }}</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ $editing ? route('suppliers.update', $supplier) : route('suppliers.store') }}" class="card card-body shadow-sm" style="max-width: 560px" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="mb-3"><label class="form-label" for="name">Supplier name</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $supplier->name) }}" required></div>
    <div class="mb-3"><label class="form-label" for="contact">Contact (phone or email)</label>
        <input class="form-control" id="contact" name="contact" value="{{ old('contact', $supplier->contact) }}" required></div>
    <div class="mb-3"><label class="form-label" for="address">Address</label>
        <input class="form-control" id="address" name="address" value="{{ old('address', $supplier->address) }}"></div>
    <div>
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-link" href="{{ route('suppliers.index') }}">Cancel</a>
    </div>
</form>
@endsection
