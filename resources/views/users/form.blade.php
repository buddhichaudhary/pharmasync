@extends('layouts.app')
@php $editing = $user->exists; @endphp
@section('title', $editing ? 'Edit user' : 'Add user')

@section('content')
<h1 class="h3 mb-3">{{ $editing ? 'Edit user' : 'Add user' }}</h1>
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" enctype="multipart/form-data" class="card card-body shadow-sm" style="max-width: 560px" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="full_name">Full name</label>
        <input class="form-control" id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="role">Role</label>
        <select class="form-select" id="role" name="role">
            @foreach (\App\Models\User::ROLES as $r)
                <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="pharmacy_id">Pharmacy <small class="text-muted">(not needed for Admin)</small></label>
        <select class="form-select" id="pharmacy_id" name="pharmacy_id">
            <option value="">-- none --</option>
            @foreach ($pharmacies as $p)
                <option value="{{ $p->pharmacy_id }}" @selected((string) old('pharmacy_id', $user->pharmacy_id) === (string) $p->pharmacy_id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="photo">Photo <small class="text-muted">(optional: PNG, JPG or WebP, max 2 MB)</small></label>
        <div class="d-flex align-items-center gap-3">
            @if ($editing && $user->photoUrl())
                <img class="avatar-lg" src="{{ $user->photoUrl() }}" alt="">
            @else
                <span class="avatar-lg">{{ $editing ? $user->initials() : '?' }}</span>
            @endif
            <input class="form-control" type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp">
        </div>
        @if ($editing && $user->photoUrl())
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1">
                <label class="form-check-label" for="remove_photo">Remove the current photo</label>
            </div>
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Password @if ($editing)<small class="text-muted">(leave empty to keep the current one)</small>@endif</label>
        <input class="form-control" id="password" type="password" name="password" autocomplete="new-password">
        <div class="form-text">At least 8 characters.</div>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-link" href="{{ route('users.index') }}">Cancel</a>
    </div>
</form>
@endsection
