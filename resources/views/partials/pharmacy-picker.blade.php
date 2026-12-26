{{-- Admin only: choose which pharmacy to look at. Other roles are fixed to their own pharmacy. --}}
@if ($pharmacies->isNotEmpty())
<form method="get" class="d-flex align-items-center gap-2 mb-3">
    @foreach (request()->except(['pharmacy_id', 'page']) as $k => $v)
        @if (is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
    @endforeach
    <label class="form-label mb-0" for="pharmacy_id">Pharmacy</label>
    <select class="form-select w-auto" id="pharmacy_id" name="pharmacy_id" onchange="this.form.submit()">
        @foreach ($pharmacies as $ph)
            <option value="{{ $ph->pharmacy_id }}" @selected($ph->pharmacy_id == $pharmacyId)>{{ $ph->name }}</option>
        @endforeach
    </select>
    <noscript><button class="btn btn-sm btn-outline-primary">Show</button></noscript>
</form>
@endif
