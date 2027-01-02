@extends('layouts.app')
@section('title', 'Inventory')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Inventory</h1>
    <div>
        <a class="btn btn-primary" href="{{ route('purchases.index', ['pharmacy_id' => $pharmacyId]) }}">Purchases</a>
        <a class="btn btn-primary" href="{{ route('purchases.create', ['pharmacy_id' => $pharmacyId]) }}">Record purchase</a>
    </div>
</div>

@if ($lowCount > 0)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <span><i class="bi bi-exclamation-triangle me-1"></i><strong>{{ $lowCount }}</strong> {{ $lowCount === 1 ? 'medicine is' : 'medicines are' }} low on stock.</span>
        <a class="btn btn-sm btn-warning" href="{{ route('stock.index', ['pharmacy_id' => $pharmacyId, 'filter' => 'low']) }}">Show low stock</a>
    </div>
@endif

@include('partials.pharmacy-picker')

<form method="get" class="row g-2 mb-3" data-live>
    <input type="hidden" name="pharmacy_id" value="{{ $pharmacyId }}">
    <div class="col-md-6"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Start typing a medicine name..." autocomplete="off" autofocus></div>
    <div class="col-md-3">
        <select class="form-select" name="filter">
            <option value="">All medicines</option>
            <option value="low" @selected($filter === 'low')>Low stock only</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary btn-search w-100" type="submit">Filter</button></div>
</form>

<div id="live-results">
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Medicine</th><th>Category</th><th class="text-end">In stock</th><th class="text-end">Min</th><th class="text-end">Max</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($rows as $r)
        <tr>
            <td>{{ $r->medicine->name }} {{ $r->medicine->strength }} <small class="text-muted">{{ $r->medicine->dosage_form }}</small></td>
            <td>{{ $r->medicine->category->name }}</td>
            <td class="text-end">{{ $r->current }}</td>
            <td class="text-end">{{ $r->min ?? '-' }}</td>
            <td class="text-end">{{ $r->max ?? '-' }}</td>
            <td>
                @switch($r->status)
                    @case('low')  <span class="badge bg-danger">Low stock</span> @break
                    @case('over') <span class="badge bg-info text-dark">Over stock</span> @break
                    @case('ok')   <span class="badge bg-success">OK</span> @break
                    @default      <span class="badge bg-secondary">No levels set</span>
                @endswitch
            </td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('stock.edit', [$r->medicine, 'pharmacy_id' => $pharmacyId]) }}">Set levels</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Nothing to show.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<p class="text-muted small">In stock counts only batches that have not expired. Low stock means in stock is equal to or below the minimum level.</p>
</div>
@endsection
