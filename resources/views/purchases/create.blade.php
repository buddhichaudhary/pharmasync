@extends('layouts.app')
@section('title', 'Record purchase')

@section('content')
<h1 class="h3 mb-3">Record purchase</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
@php $labels = $medicines->mapWithKeys(fn ($m) => [$m->medicine_id => trim($m->name.' '.$m->strength.' ('.$m->dosage_form.')')])->all(); @endphp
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
                    <div class="ac">
                        <input type="text" class="form-control ac-input" placeholder="Type medicine name..." autocomplete="off"
                               value="{{ ! empty($it['medicine_id']) && isset($labels[$it['medicine_id']]) ? $labels[$it['medicine_id']] : '' }}">
                        <input type="hidden" class="ac-id" name="items[{{ $i }}][medicine_id]" value="{{ $it['medicine_id'] ?? '' }}">
                        <div class="ac-list"></div>
                    </div>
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
    var searchUrl = @json(route('purchases.medicines'));

    // ---- add / remove lines ----
    document.getElementById('add-row').addEventListener('click', function () {
        var row = body.rows[0].cloneNode(true);
        row.querySelectorAll('input').forEach(function (el) {
            if (el.name) { el.name = el.name.replace(/items\[\d+\]/, 'items[' + next + ']'); }
            el.value = '';
        });
        row.querySelector('.ac-list').innerHTML = '';
        row.querySelector('.ac-list').classList.remove('open');
        next++;
        body.appendChild(row);
    });
    body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row') && body.rows.length > 1) {
            e.target.closest('tr').remove();
        }
    });

    // ---- medicine autocomplete: suggestions appear while typing ----
    var timer = null, controller = null;

    function render(box, items) {
        box.innerHTML = '';
        if (!items.length) {
            var none = document.createElement('div');
            none.className = 'ac-empty';
            none.textContent = 'No medicine found';
            box.appendChild(none);
        }
        items.forEach(function (m) {
            var d = document.createElement('div');
            d.className = 'ac-item';
            d.textContent = m.label;           // textContent, so a name can never inject HTML
            d.dataset.id = m.id;
            box.appendChild(d);
        });
        box.classList.add('open');
    }

    function search(wrap) {
        var q = wrap.querySelector('.ac-input').value.trim();
        if (controller) { controller.abort(); }
        controller = new AbortController();
        fetch(searchUrl + '?q=' + encodeURIComponent(q), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin', signal: controller.signal
        }).then(function (r) { return r.json(); })
          .then(function (items) { render(wrap.querySelector('.ac-list'), items); })
          .catch(function () {});
    }

    function choose(wrap, item) {
        wrap.querySelector('.ac-input').value = item.textContent;
        wrap.querySelector('.ac-id').value = item.dataset.id;
        wrap.querySelector('.ac-list').classList.remove('open');
    }

    body.addEventListener('input', function (e) {
        if (!e.target.classList.contains('ac-input')) { return; }
        var wrap = e.target.closest('.ac');
        wrap.querySelector('.ac-id').value = '';      // typing again clears the earlier choice
        clearTimeout(timer);
        timer = setTimeout(function () { search(wrap); }, 200);
    });
    body.addEventListener('focusin', function (e) {
        if (e.target.classList.contains('ac-input')) { search(e.target.closest('.ac')); }
    });
    body.addEventListener('mousedown', function (e) {
        var item = e.target.closest('.ac-item');
        if (item) { e.preventDefault(); choose(item.closest('.ac'), item); }
    });
    body.addEventListener('keydown', function (e) {
        if (!e.target.classList.contains('ac-input')) { return; }
        var wrap = e.target.closest('.ac'), list = wrap.querySelector('.ac-list');
        var items = Array.prototype.slice.call(list.querySelectorAll('.ac-item'));
        var cur = items.findIndex(function (x) { return x.classList.contains('active'); });
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            if (!items.length) { return; }
            if (cur >= 0) { items[cur].classList.remove('active'); }
            cur = e.key === 'ArrowDown' ? (cur + 1) % items.length : (cur - 1 + items.length) % items.length;
            items[cur].classList.add('active');
            items[cur].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && list.classList.contains('open') && items.length) {
            e.preventDefault();
            choose(wrap, items[cur >= 0 ? cur : 0]);
        } else if (e.key === 'Escape') {
            list.classList.remove('open');
        }
    });
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.ac')) {
            document.querySelectorAll('.ac-list.open').forEach(function (l) { l.classList.remove('open'); });
        }
    });
})();
</script>
@endsection
