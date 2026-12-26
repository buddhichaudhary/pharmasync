@extends('layouts.app')
@section('title', 'Stock levels')

@section('content')
<h1 class="h3 mb-1">Stock levels</h1>
<p class="text-muted">{{ $medicine->name }} {{ $medicine->strength }} &middot; {{ $pharmacy->name }} &middot; currently in stock: <strong>{{ $current }}</strong></p>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ route('stock.update', $medicine) }}" class="card card-body shadow-sm" style="max-width: 460px" novalidate>
    @csrf
    @method('PUT')
    <input type="hidden" name="pharmacy_id" value="{{ $pharmacy->pharmacy_id }}">
    <div class="mb-3"><label class="form-label" for="min_level">Minimum level (alert at or below)</label>
        <input class="form-control" type="number" min="0" id="min_level" name="min_level" value="{{ old('min_level', $level?->min_level) }}" required></div>
    <div class="mb-3"><label class="form-label" for="max_level">Maximum level (over stock above)</label>
        <input class="form-control" type="number" min="0" id="max_level" name="max_level" value="{{ old('max_level', $level?->max_level) }}" required></div>
    <div>
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-link" href="{{ route('stock.index', ['pharmacy_id' => $pharmacy->pharmacy_id]) }}">Cancel</a>
    </div>
</form>
@endsection
