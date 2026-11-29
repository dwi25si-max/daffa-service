<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Daffa Service | Portal Pelanggan')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    @include('layouts.admin.css')
    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Pelanggan -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3 text-white">
                <div class="d-flex align-items-center pb-3 mb-3 border-bottom border-secondary">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" height="40" class="me-2" style="border-radius: 6px;">
                    <span class="fs-5 fw-bold heading-font">Daffa Service</span>
                </div>

                @auth
                <div class="mb-3 p-2 rounded" style="background: rgba(255,255,255,0.08);">
                    <div class="d-flex align-items-center">
                        <div style="width: 36px; height: 36px; background: #dc2626; border-radius: 50%; display:flex; align-items:center; justify-content:center;" class="me-2 flex-shrink-0">
                            <i class="fa fa-user text-white" style="font-size: 0.85rem;"></i>
                        </div>
                        <div style="min-width: 0;">
                            <div class="fw-semibold text-white text-truncate" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                            <span class="badge bg-danger" style="font-size: 0.65rem;">
                                <i class="fa fa-id-badge me-1"></i>{{ Auth::user()->role_label }}
                            </span>
                        </div>
                    </div>
                </div>
                @endauth

                <div class="mb-2">
                    <small class="text-uppercase text-secondary fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Menu Pelanggan</small>
                </div>
                <ul class="nav flex-column mb-3">
                    <li class="nav-item">
                        <a href="{{ route('pelanggan.home') }}" class="nav-link {{ request()->routeIs('pelanggan.home') ? 'active' : '' }}">
                            <i class="fa fa-home me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/') }}" class="nav-link" target="_blank">
                            <i class="fa fa-wrench me-2"></i> Lihat Layanan
                        </a>
                    </li>
                </ul>

                <hr class="border-secondary my-3">

                @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="fa fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
                @endauth
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @include('layouts.admin.header')

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')

                @include('layouts.admin.footer')
            </main>
        </div>
    </div>

    @include('layouts.admin.js')
    @stack('scripts')
</body>

</html>
