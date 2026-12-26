@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="hero hero-banner mb-4" style="min-height: 230px;">
    <div class="hero-text">
        <span class="role-chip"><i class="bi bi-shield-check me-1"></i>{{ ucfirst(auth()->user()->role) }}</span>
        <h1 class="h2">Welcome back, {{ auth()->user()->full_name }}</h1>
        <p>Everything you need to run your pharmacy, in one place.</p>
    </div>
</section>

@if ($lowStock > 0)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <span><i class="bi bi-exclamation-triangle me-1"></i><strong>{{ $lowStock }}</strong> low-stock {{ $lowStock === 1 ? 'alert' : 'alerts' }}.</span>
        <a class="btn btn-sm btn-warning" href="{{ route('stock.index', ['filter' => 'low']) }}">View</a>
    </div>
@endif

<div class="row g-4">
    @foreach ($tiles as [$icon, $name, $desc, $route, $color])
        <div class="col-sm-6 col-lg-4">
            @if ($route !== null)
                <a class="tile {{ $color }}" href="{{ route($route) }}">
            @else
                <div class="tile soon {{ $color }}">
                    <span class="soon-badge">Coming soon</span>
            @endif
                    <div class="tile-icon"><i class="bi {{ $icon }}"></i></div>
                    <h3>{{ $name }}</h3>
                    <p>{{ $desc }}</p>
            @if ($route !== null)
                </a>
            @else
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
