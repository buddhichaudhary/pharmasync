@extends('layouts.app')
@section('title', 'Medicines')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Medicines</h1>
    <div>
        <a class="btn btn-primary" href="{{ route('suppliers.index') }}">Suppliers</a>
        <a class="btn btn-primary" href="{{ route('medicines.create') }}">Add medicine</a>
    </div>
</div>

<form method="get" class="row g-2 mb-3" data-live>
    <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Start typing a name or generic name..." autocomplete="off" autofocus></div>
    <div class="col-md-3">
        <select class="form-select" name="category">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->category_id }}" @selected(request('category') == $c->category_id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="status">
            <option value="">All</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary btn-search w-100" type="submit">Search</button></div>
</form>

<div id="live-results">
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Name</th><th>Generic</th><th>Category</th><th>Form</th><th>Strength</th><th>Unit</th><th class="text-end">Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($medicines as $m)
        <tr>
            <td>{{ $m->name }}</td>
            <td>{{ $m->generic_name }}</td>
            <td>{{ $m->category->name }}</td>
            <td>{{ $m->dosage_form }}</td>
            <td>{{ $m->strength }}</td>
            <td>{{ $m->unit }}</td>
            <td class="text-end">{{ number_format($m->selling_price, 2) }}</td>
            <td><span class="badge bg-{{ $m->is_active ? 'success' : 'secondary' }}">{{ $m->is_active ? 'active' : 'inactive' }}</span></td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('medicines.edit', $m) }}">Edit</a>
                <form method="post" action="{{ route('medicines.toggle', $m) }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $m->is_active ? 'Deactivate' : 'Activate' }}</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">No medicines found.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $medicines->links('pagination::bootstrap-5') }}
</div>
@endsection
