<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PharmaSync') - PharmaSync</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet">
</head>
<body class="@yield('bodyClass', 'app-bg')">
@auth
<nav class="navbar navbar-expand-xl navbar-dark ps-navbar mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-capsule-pill"></i></span> PharmaSync
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto ms-xl-3 gap-xl-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2 me-1"></i>Dashboard</a></li>
                @php $u = auth()->user(); @endphp
                @if ($u->hasPermission('users.manage'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-people me-1"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}"><i class="bi bi-shield-lock me-1"></i>Roles</a></li>
                @endif
                @if ($u->hasPermission('pharmacies.manage'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pharmacies.*') ? 'active' : '' }}" href="{{ route('pharmacies.index') }}"><i class="bi bi-shop me-1"></i>Pharmacies</a></li>
                @endif
                @if ($u->hasPermission('medicines.manage'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}" href="{{ route('medicines.index') }}"><i class="bi bi-capsule me-1"></i>Medicines</a></li>
                @endif
                @if ($u->hasPermission('suppliers.manage'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}"><i class="bi bi-truck me-1"></i>Suppliers</a></li>
                @endif
                @if ($u->hasPermission('stock.manage'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}"><i class="bi bi-boxes me-1"></i>Inventory</a></li>
                @endif
                @if ($u->hasPermission('purchases.manage'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}"><i class="bi bi-cart-plus me-1"></i>Purchases</a></li>
                @endif
            </ul>
            <span class="user-chip me-xl-3 my-2 my-xl-0" title="{{ $u->full_name }} ({{ ucfirst($u->role) }})">
                @if ($u->photoUrl())
                    <img class="avatar" src="{{ $u->photoUrl() }}" alt="">
                @else
                    <span class="avatar">{{ $u->initials() }}</span>
                @endif
                <span class="user-short">{{ $u->initials() }}</span><span class="user-role">{{ ucfirst($u->role) }}</span>
            </span>
            <form method="post" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button class="btn btn-light btn-sm btn-logout" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Log out</button>
            </form>
        </div>
    </div>
</nav>
@endauth
<main class="@yield('mainClass', 'container pb-5')">
    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/live-search.js') }}"></script>
</body>
</html>
