@extends('layouts.app')
@section('title', 'Record purchase')

@section('content')
<h1 class="h3 mb-3">Record purchase</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
@php $oldItems = old('items', [['medicine_id' => '', 'batch_no' => '', 'quantity' => '', 'cost_price' => '', 'expiry_date' => '']]); @endphp
<form method="post" action="{{ route('purchases.store') }}" class="card card-body shadow-sm" novalidate>
    @csrf
    <div class="row g-3 mb-3">
        @if ($pharmacies->isNotEmpty())
        <div class="col-md-4">
            <label class="form-label" for="pharmacy_id">Pharmacy</label>
            <select class="form-select" id="pharmacy_id" name="pharmacy_id">
                @foreach ($pharmacies as $ph)
                    <option value="{{ $ph->pharmacy_id }}" @selected(old('pharmacy_id', $pharmacyId) == $ph->pharmacy_id)>{{ $ph->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="col-md-5">
            <label class="form-label" for="supplier_id">Supplier</label>
            <select class="form-select" id="supplier_id" name="supplier_id" required>
                <option value="">Choose...</option>
                @foreach ($suppliers as $s)
                    <option value="{{ $s->supplier_id }}" @selected(old('supplier_id') == $s->supplier_id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="purchase_date">Date received</label>
            <input class="form-control" type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
        </div>
    </div>

    <div class="table-responsive">
    <table class="table align-middle" id="items">
        <thead><tr><th style="min-width:220px">Medicine</th><th>Batch no.</th><th>Quantity</th><th>Cost price</th><th>Expiry date</th><th></th></tr></thead>
        <tbody>
        @foreach ($oldItems as $i => $it)
            <tr>
                <td>
                    <select class="form-select" name="items[{{ $i }}][medicine_id]" required>
                        <option value="">Choose...</option>
                        @foreach ($medicines as $m)
                            <option value="{{ $m->medicine_id }}" @selected(($it['medicine_id'] ?? '') == $m->medicine_id)>{{ $m->name }} {{ $m->strength }} ({{ $m->dosage_form }})</option>
                        @endforeach
                    </select>
                </td>
                <td><input class="form-control" name="items[{{ $i }}][batch_no]" value="{{ $it['batch_no'] ?? '' }}" required></td>
                <td><input class="form-control" type="number" min="1" name="items[{{ $i }}][quantity]" value="{{ $it['quantity'] ?? '' }}" required></td>
                <td><input class="form-control" type="number" min="0" step="0.01" name="items[{{ $i }}][cost_price]" value="{{ $it['cost_price'] ?? '' }}" required></td>
                <td><input class="form-control" type="date" name="items[{{ $i }}][expiry_date]" value="{{ $it['expiry_date'] ?? '' }}" required></td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">Remove</button></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <div class="mb-3"><button type="button" class="btn btn-outline-primary btn-sm" id="add-row">+ Add line</button></div>
    <div>
        <button class="btn btn-primary" type="submit">Save purchase</button>
        <a class="btn btn-link" href="{{ route('purchases.index', ['pharmacy_id' => $pharmacyId]) }}">Cancel</a>
    </div>
</form>

<script>
(function () {
    var body = document.querySelector('#items tbody');
    var next = body.rows.length;
    document.getElementById('add-row').addEventListener('click', function () {
        var row = body.rows[0].cloneNode(true);
        row.querySelectorAll('input, select').forEach(function (el) {
            el.name = el.name.replace(/items\[\d+\]/, 'items[' + next + ']');
            el.value = '';
        });
        next++;
        body.appendChild(row);
    });
    body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row') && body.rows.length > 1) {
            e.target.closest('tr').remove();
        }
    });
})();
</script>
@endsection
