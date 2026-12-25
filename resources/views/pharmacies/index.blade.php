@extends('layouts.app')
@section('title', 'Pharmacies')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pharmacies</h1>
    <a class="btn btn-primary" href="{{ route('pharmacies.create') }}">Add pharmacy</a>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Name</th><th>Address</th><th>Phone</th><th>Status</th><th>In redistribution</th><th></th></tr></thead>
    <tbody>
    @foreach ($pharmacies as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->address }}</td>
            <td>{{ $p->phone }}</td>
            <td><span class="badge bg-{{ $p->is_active ? 'success' : 'secondary' }}">{{ $p->is_active ? 'active' : 'inactive' }}</span></td>
            <td>{{ $p->in_redistribution ? 'Yes' : 'No' }}</td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('pharmacies.edit', $p) }}">Edit</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
