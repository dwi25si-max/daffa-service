@extends('layouts.guest')

@section('title', 'Daffa Service | Lupa Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-custom">
            <div class="card-header card-header-custom text-center">
                <h4 class="mb-0 fw-bold heading-font text-white">
                    <i class="fa fa-key me-2 text-danger"></i> Lupa Password
                </h4>
                <small class="text-white-50">Reset password Anda dengan password baru</small>
            </div>
            <div class="card-body p-4">

                {{-- Alert Error Validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <strong><i class="fa fa-exclamation-triangle me-1"></i> Periksa kembali data form:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert Sukses --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('password.reset.process') }}" method="POST">
                    @csrf

                    {{-- Input: Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email Terdaftar <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                            <input type="email" id="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Masukkan email yang terdaftar"
                                   value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input: Password Baru --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input: Konfirmasi Password Baru --}}
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-check-circle"></i></span>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password baru" required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-danger-custom py-2 fw-bold">
                            <i class="fa fa-save me-1"></i> Reset Password
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <div class="text-center small">
                    Sudah ingat password? <a href="{{ route('login') }}" class="text-danger fw-bold text-decoration-none">Login di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
