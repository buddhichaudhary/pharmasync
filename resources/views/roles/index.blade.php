@extends('layouts.app')
@section('title', 'Roles and permissions')

@section('content')
<h1 class="h3 mb-3">Roles and permissions (RBAC)</h1>
<p class="text-muted">Each user has one role. The role decides what the user can open. A role without the right gets 403 Forbidden, even if the URL is typed. Rules live in <code>config/rbac.php</code>.</p>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Function</th>@foreach ($roles as $role => $desc)<th class="text-center" title="{{ $desc }}">{{ ucfirst($role) }}</th>@endforeach<th>Screen</th></tr></thead>
    <tbody>
    @foreach ($permissions as $key => [$label, $allowed, $status])
        <tr>
            <td>{{ $label }}</td>
            @foreach ($roles as $role => $desc)
                <td class="text-center">{!! in_array($role, $allowed, true) ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x text-muted"></i>' !!}</td>
            @endforeach
            <td><span class="badge bg-{{ $status === 'Built' ? 'success' : 'secondary' }}">{{ $status }}</span></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<ul class="text-muted small">
    @foreach ($roles as $role => $desc)<li><strong>{{ ucfirst($role) }}</strong>: {{ $desc }}</li>@endforeach
</ul>
@endsection
