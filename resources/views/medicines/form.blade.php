@extends('layouts.app')
@php $editing = $medicine->exists; @endphp
@section('title', $editing ? 'Edit medicine' : 'Add medicine')

@section('content')
<h1 class="h3 mb-3">{{ $editing ? 'Edit medicine' : 'Add medicine' }}</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ $editing ? route('medicines.update', $medicine) : route('medicines.store') }}" class="card card-body shadow-sm" style="max-width: 640px" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="name">Name</label>
            <input class="form-control" id="name" name="name" value="{{ old('name', $medicine->name) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="category_id">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Choose...</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->category_id }}" @selected(old('category_id', $medicine->category_id) == $c->category_id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="generic_name">Generic name (optional)</label>
            <input class="form-control" id="generic_name" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="dosage_form">Dosage form</label>
            <input class="form-control" id="dosage_form" name="dosage_form" list="forms" value="{{ old('dosage_form', $medicine->dosage_form) }}" placeholder="Tablet" required>
            <datalist id="forms"><option>Tablet</option><option>Capsule</option><option>Syrup</option><option>Injection</option><option>Ointment</option><option>Drops</option></datalist>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="strength">Strength</label>
            <input class="form-control" id="strength" name="strength" value="{{ old('strength', $medicine->strength) }}" placeholder="500 mg" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="unit">Unit</label>
            <input class="form-control" id="unit" name="unit" value="{{ old('unit', $medicine->unit) }}" placeholder="strip" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="selling_price">Selling price (per unit)</label>
            <input class="form-control" id="selling_price" name="selling_price" type="number" step="0.01" min="0" value="{{ old('selling_price', $medicine->selling_price) }}" required>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-link" href="{{ route('medicines.index') }}">Cancel</a>
    </div>
</form>
@endsection
