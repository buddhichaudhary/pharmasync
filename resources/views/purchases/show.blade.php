@extends('layouts.app')
@section('title', 'Purchase #'.$purchase->purchase_id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Purchase #{{ $purchase->purchase_id }}</h1>
    <a class="btn btn-outline-primary" href="{{ route('purchases.index', ['pharmacy_id' => $purchase->pharmacy_id]) }}">Back</a>
</div>
<p class="text-muted">{{ $purchase->pharmacy->name }} &middot; {{ $purchase->supplier->name }} &middot; {{ $purchase->purchase_date->format('Y-m-d') }}</p>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Medicine</th><th>Batch</th><th class="text-end">Quantity</th><th class="text-end">Cost price</th><th>Expiry</th><th class="text-end">Line total</th></tr></thead>
    <tbody>
    @php $total = 0; @endphp
    @foreach ($purchase->items as $it)
        @php $line = $it->quantity * $it->cost_price; $total += $line; @endphp
        <tr>
            <td>{{ $it->medicine->name }} {{ $it->medicine->strength }}</td><td>{{ $it->batch_no }}</td>
            <td class="text-end">{{ $it->quantity }}</td><td class="text-end">{{ number_format($it->cost_price, 2) }}</td>
            <td>{{ $it->expiry_date->format('Y-m-d') }}</td><td class="text-end">{{ number_format($line, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="5" class="text-end">Total</th><th class="text-end">{{ number_format($total, 2) }}</th></tr></tfoot>
</table>
</div>
@endsection
