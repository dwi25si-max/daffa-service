@extends('layouts.pelanggan')

@section('title', 'Daffa Service | Dashboard Pelanggan')

@section('page_title', 'Dashboard Pelanggan')
@section('page_subtitle', 'Selamat datang di portal pelanggan Daffa Service')

@section('content')
<div class="row g-4">
    {{-- Kartu Selamat Datang --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 14px; background: linear-gradient(135deg, #1f2937 0%, #dc2626 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex align-items-center">
                    <div class="me-4">
                        <div style="width: 64px; height: 64px; background: rgba(255,255,255,0.15); border-radius: 50%; display:flex; align-items:center; justify-content:center;">
                            <i class="fa fa-user fa-2x"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="fw-bold heading-font mb-1">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        <p class="mb-1 opacity-75">
                            <i class="fa fa-id-badge me-1"></i>
                            Role: <span class="badge bg-danger">{{ Auth::user()->role_label }}</span>
                        </p>
                        <small class="opacity-50">{{ Auth::user()->email }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Layanan --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-4">
                <h5 class="fw-bold heading-font mb-3">
                    <i class="fa fa-wrench me-2 text-danger"></i> Layanan Kami
                </h5>
                <p class="text-muted">Daffa Service menyediakan berbagai layanan perbaikan kendaraan berkualitas tinggi.</p>
                <a href="{{ url('/') }}" class="btn btn-outline-danger btn-sm mt-2" target="_blank">
                    <i class="fa fa-external-link-alt me-1"></i> Lihat Layanan
                </a>
            </div>
        </div>
    </div>

    {{-- Info Akun --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-4">
                <h5 class="fw-bold heading-font mb-3">
                    <i class="fa fa-user-circle me-2 text-danger"></i> Informasi Akun
                </h5>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width: 120px;">Nama</td>
                        <td class="fw-semibold">{{ Auth::user()->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td class="fw-semibold">{{ Auth::user()->email }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Role</td>
                        <td><span class="badge bg-danger">{{ Auth::user()->role_label }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Bergabung</td>
                        <td class="fw-semibold">{{ Auth::user()->created_at->format('d M Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
