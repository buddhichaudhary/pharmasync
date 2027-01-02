@extends('layouts.app')
@section('title', 'Suppliers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Suppliers</h1>
    <div>
        <a class="btn btn-primary" href="{{ route('medicines.index') }}">Medicines</a>
        <a class="btn btn-primary" href="{{ route('suppliers.create') }}">Add supplier</a>
    </div>
</div>
<form method="get" class="row g-2 mb-3" data-live>
    <div class="col-md-8"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Start typing a name or contact..." autocomplete="off" autofocus></div>
    <div class="col-md-2"><button class="btn btn-primary btn-search w-100" type="submit">Search</button></div>
</form>
<div id="live-results">
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Name</th><th>Contact</th><th>Address</th><th></th></tr></thead>
    <tbody>
    @forelse ($suppliers as $s)
        <tr>
            <td>{{ $s->name }}</td><td>{{ $s->contact }}</td><td>{{ $s->address }}</td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('suppliers.edit', $s) }}">Edit</a></td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-4">No suppliers found.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $suppliers->links('pagination::bootstrap-5') }}
</div>
@endsection
