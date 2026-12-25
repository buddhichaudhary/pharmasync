@extends('layouts.app')
@section('title', 'Log in')
@section('bodyClass', 'login-page')
@section('mainClass', 'container-fluid p-0')

@section('content')
<div class="hero hero-login">
    <div class="card glass login-card">
        <div class="text-center">
            <div class="login-logo"><i class="bi bi-capsule-pill"></i></div>
            <h1 class="h3 login-title">PharmaSync</h1>
            <p class="login-sub">Smart pharmacy stock management</p>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}</div>
        @endif
        <form method="post" action="{{ url('/login') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <div class="input-icon">
                    <i class="bi bi-person"></i>
                    <input class="form-control" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <div class="input-icon">
                    <i class="bi bi-lock"></i>
                    <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
            </div>
            <button class="btn btn-primary w-100 py-2" type="submit">Log in <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
    </div>
</div>
@endsection
