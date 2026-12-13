@extends('layouts.guest')

@section('title', 'Daffa Service | Halaman Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-custom">
            <div class="card-header card-header-custom text-center">
                <h4 class="mb-0 fw-bold heading-font text-white">
                    <i class="fa fa-sign-in-alt me-2 text-danger"></i> Halaman Login
                </h4>
                <small class="text-white-50">Silakan masukkan email dan password Anda</small>
            </div>
            <div class="card-body p-4">

                {{-- Alert Pesan Error Login --}}
                @if(session('alert'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa fa-exclamation-triangle me-2"></i> {{ session('alert') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert Pesan Sukses --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    {{-- Input: Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control"
                                   placeholder="Masukkan Email" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    {{-- Input: Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="Masukkan Password" required>
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label text-muted small" for="remember">Ingat saya</label>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-danger-custom py-2 fw-bold">
                            <i class="fa fa-sign-in-alt me-1"></i> Login
                        </button>
                    </div>
                </form>

                <hr class="my-3">

                <div class="text-center small">
                    <a href="{{ route('password.forgot') }}" class="text-muted text-decoration-none">
                        <i class="fa fa-key me-1"></i> Lupa Password?
                    </a>
                </div>

                <div class="text-center small mt-2">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-danger fw-bold text-decoration-none">Register di sini</a>
                </div>

                {{-- Info Akun Demo --}}
                <div class="alert alert-light border mt-3 py-2 px-3 small text-muted">
                    <i class="fa fa-info-circle text-primary me-1"></i>
                    <strong>Akun Demo:</strong><br>
                    Admin: <code>admin@daffaservice.com</code> / <code>admin123</code><br>
                    Pelanggan: <code>pelanggan@daffaservice.com</code> / <code>pelanggan123</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
