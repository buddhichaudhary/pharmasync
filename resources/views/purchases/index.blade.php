@extends('layouts.app')
@section('title', 'Purchases')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Purchases</h1>
    <div>
        <a class="btn btn-outline-primary" href="{{ route('stock.index', ['pharmacy_id' => $pharmacyId]) }}">Stock</a>
        <a class="btn btn-primary" href="{{ route('purchases.create', ['pharmacy_id' => $pharmacyId]) }}">Record purchase</a>
    </div>
</div>
@include('partials.pharmacy-picker')
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Date</th><th>Supplier</th><th>Lines</th><th></th></tr></thead>
    <tbody>
    @forelse ($purchases as $p)
        <tr>
            <td>{{ $p->purchase_id }}</td><td>{{ $p->purchase_date->format('Y-m-d') }}</td><td>{{ $p->supplier->name }}</td><td>{{ $p->items_count }}</td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('purchases.show', $p) }}">View</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">No purchases yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $purchases->links('pagination::bootstrap-5') }}
@endsection
