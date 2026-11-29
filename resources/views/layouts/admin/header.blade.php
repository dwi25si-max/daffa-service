<div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom flex-wrap gap-2">
    <div class="d-flex align-items-center">
        <img src="{{ asset('img/carousel-1.png') }}" alt="Mobil Daffa Service" style="height: 48px;" class="me-3 d-none d-sm-block">
        <div>
            <h2 class="h4 heading-font fw-bold mb-0 text-dark">@yield('page_title', 'Daffa Service')</h2>
            <small class="text-muted">@yield('page_subtitle', 'Panel Pengelolaan Bengkel Daffa Service')</small>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
        @auth
        <div class="d-flex align-items-center bg-white border rounded px-3 py-1 shadow-sm">
            <i class="fa fa-user-circle text-danger me-2"></i>
            <span class="fw-semibold small text-dark me-2">{{ Auth::user()->name }}</span>
            <span class="badge bg-danger">{{ Auth::user()->role_label }}</span>
        </div>
        @endauth
        @yield('header_action')
    </div>
</div>
