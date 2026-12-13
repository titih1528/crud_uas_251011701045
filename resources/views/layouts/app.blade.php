<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LintasRel') | LintasRel</title>
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor-js/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('img/style.css') }}">
</head>
<body>
@php($admin = request()->is('admin*'))
<nav class="navbar navbar-expand-lg navbar-dark bar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ $admin ? route('admin.dashboard') : route('beranda') }}">Lintas<span class="amber">Rel</span>{{ $admin ? ' Admin' : '' }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto align-items-md-center">
                @unless($admin)
                    @foreach(['beranda' => 'Beranda', 'tentang' => 'Tentang Kami', 'jadwal' => 'Jadwal', 'peta' => 'Peta', 'stasiun' => 'Stasiun', 'info' => 'Info Penumpang', 'galeri' => 'Galeri', 'kontak' => 'Kontak'] as $r => $t)
                        <a class="nav-link {{ request()->routeIs($r . '*') ? 'active' : '' }}" href="{{ route($r) }}">{{ $t }}</a>
                    @endforeach
                @endunless
                @if($admin)
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('admin.jadwal.index') }}">Data Jadwal</a>
                    <a class="nav-link" href="{{ route('beranda') }}">Lihat Website</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-amber btn-sm ms-md-2">Logout</button></form>
                @endif
            </div>
        </div>
    </div>
</nav>
<main>
    @if(session('success'))<div class="container mt-3"><div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
    @yield('content')
</main>
<footer class="bar text-white mt-5 pt-5 pb-3">
    @unless($admin)
    <div class="container row g-4 mx-auto">
        <div class="col-md-4"><h4>Lintas<span class="amber">Rel</span></h4><p>Informasi jadwal kereta api antarkota: cek jam, stasiun, dan kelas sebelum berangkat.</p></div>
        <div class="col-6 col-md-2"><h6 class="amber">Menu</h6>@foreach(['beranda' => 'Beranda', 'tentang' => 'Tentang Kami', 'galeri' => 'Galeri', 'kontak' => 'Kontak'] as $r => $t)<a class="d-block link-light text-decoration-none mb-1" href="{{ route($r) }}">{{ $t }}</a>@endforeach</div>
        <div class="col-6 col-md-3"><h6 class="amber">Layanan</h6>@foreach(['jadwal' => 'Jadwal Kereta', 'peta' => 'Peta Perjalanan', 'stasiun' => 'Papan Stasiun', 'info' => 'Info Penumpang'] as $r => $t)<a class="d-block link-light text-decoration-none mb-1" href="{{ route($r) }}">{{ $t }}</a>@endforeach</div>
        <div class="col-md-3"><h6 class="amber">Pengelola</h6><p>Titi Haryanti<br>251011701045<br>03SIFM003<br>Sistem Informasi<br>Universitas Pamulang</p></div>
    </div>
    <hr class="container">
    @endunless
    <p class="text-center small mb-0">&copy; 2026 LintasRel &middot; UAS Rekayasa Web &middot; Project Laravel</p>
</footer>
<script src="{{ asset('vendor-js/jquery.min.js') }}"></script>
<script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor-js/dataTables.min.js') }}"></script>
<script src="{{ asset('vendor-js/dataTables.bootstrap5.min.js') }}"></script>
@stack('script')
</body>
</html>
