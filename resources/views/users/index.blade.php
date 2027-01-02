@extends('layouts.app')
@section('title', 'Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Users</h1>
    <a class="btn btn-primary" href="{{ route('users.create') }}">Add user</a>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th></th><th>Username</th><th>Full name</th><th>Role</th><th>Pharmacy</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach ($users as $row)
        <tr>
            <td style="width: 56px">
                @if ($row->photoUrl())
                    <img class="avatar-sm" src="{{ $row->photoUrl() }}" alt="">
                @else
                    <span class="avatar-sm">{{ $row->initials() }}</span>
                @endif
            </td>
            <td>{{ $row->username }}</td>
            <td>{{ $row->full_name }}</td>
            <td>{{ ucfirst($row->role) }}</td>
            <td>{{ $row->pharmacy->name ?? 'All pharmacies' }}</td>
            <td><span class="badge bg-{{ $row->isActive() ? 'success' : 'secondary' }}">{{ $row->status }}</span></td>
            <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $row) }}">Edit</a>
                @if (!$row->is(auth()->user()))
                    <form method="post" action="{{ route('users.toggle', $row) }}" class="d-inline">
                        @csrf
                        @if ($row->isActive())
                            <button class="btn btn-sm btn-outline-danger" type="submit">Deactivate</button>
                        @else
                            <button class="btn btn-sm btn-outline-success" type="submit">Activate</button>
                        @endif
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
