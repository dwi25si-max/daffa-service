<!-- Partial View: Navbar Guest -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger d-flex align-items-center" href="{{ url('/') }}">
            <i class="fa fa-car me-2"></i> Daffa Service
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#guestNav" aria-controls="guestNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="guestNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-bold text-white' : '' }}" href="{{ url('/') }}">
                        <i class="fa fa-home me-1"></i> Home
                    </a>
                </li>

                @auth
                    {{-- Jika sudah login: tampilkan nama, role, dan tombol logout --}}
                    <li class="nav-item">
                        <span class="nav-link text-white-50">
                            <i class="fa fa-user-circle me-1"></i>
                            {{ Auth::user()->name }}
                            <span class="badge bg-danger ms-1" style="font-size: 0.7rem;">{{ Auth::user()->role_label }}</span>
                        </span>
                    </li>
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-danger btn-sm" href="{{ route('admin.dashboard') }}">
                                <i class="fa fa-tachometer-alt me-1"></i> Dashboard Admin
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-info btn-sm" href="{{ route('pelanggan.home') }}">
                                <i class="fa fa-home me-1"></i> Dashboard Pelanggan
                            </a>
                        </li>
                    @endif
                    <li class="nav-item ms-lg-2">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="fa fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    {{-- Jika belum login: tampilkan Login, Register, Lupa Password --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('login*', 'auth*') ? 'active fw-bold text-white' : '' }}" href="{{ route('login') }}">
                            <i class="fa fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('register*') ? 'active fw-bold text-white' : '' }}" href="{{ route('register') }}">
                            <i class="fa fa-user-plus me-1"></i> Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('lupa-password*', 'forgot-password*') ? 'active fw-bold text-white' : '' }}" href="{{ route('password.forgot') }}">
                            <i class="fa fa-key me-1"></i> Lupa Password
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
