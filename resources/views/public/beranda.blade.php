@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <div class="container row align-items-center g-4 mx-auto">
    <div class="col-lg-7">
        <span class="badge rounded-pill text-bg-light mb-3">LintasRel · Portal Jadwal Kereta</span>
        <h1 class="display-5 fw-bold">Keretamu <span class="amber">sampai mana?</span></h1>
        <p class="lead">Informasi keberangkatan dan kedatangan kereta api antarkota.</p>
        <form action="{{ route('jadwal') }}" class="row g-2 mt-3">
            <div class="col-md-5"><select name="stasiun_awal" class="form-select form-select-lg"><option value="">Semua stasiun awal</option>@foreach($awal as $s)<option>{{ $s }}</option>@endforeach</select></div>
            <div class="col-md-5"><select name="stasiun_tujuan" class="form-select form-select-lg"><option value="">Semua stasiun tujuan</option>@foreach($tujuan as $s)<option>{{ $s }}</option>@endforeach</select></div>
            <div class="col-md-2"><button class="btn btn-amber btn-lg w-100">Cari</button></div>
        </form>
        <p class="mt-3 mb-0"><b class="amber">{{ $totalJadwal }}</b> jadwal &middot; <b class="amber">{{ $totalStasiun }}</b> stasiun</p>
    </div>
    <div class="col-lg-5"><img src="{{ asset('img/kereta1.jpg') }}" class="foto" alt="Kereta api"></div>
    </div>
</section>
<div class="container mt-5">
    <div class="mb-3">@foreach($awal as $s)<a class="chip" href="{{ route('stasiun', ['nama' => $s]) }}">{{ $s }}</a>@endforeach</div>
    <h3 class="mb-3">Pantauan Kereta</h3>
    <div class="row g-4">@forelse($jadwal as $j) @include('public.kartu') @empty <p>Belum ada jadwal.</p> @endforelse</div>
    <div class="text-center mt-4"><a href="{{ route('jadwal') }}" class="btn btn-amber">Semua Jadwal</a></div>

    <h3 class="mt-5 mb-3">Layanan LintasRel</h3>
    <div class="row g-4">
        @foreach(['jadwal' => ['Jadwal Kereta', 'Cari kereta menurut stasiun, kelas, dan nama.'], 'peta' => ['Peta Perjalanan', 'Lihat simulasi posisi kereta yang sedang jalan.'], 'stasiun' => ['Papan Stasiun', 'Keberangkatan dan kedatangan tiap stasiun.'], 'info' => ['Info Penumpang', 'Panduan sebelum naik kereta.']] as $r => [$judul, $isi])
            <div class="col-sm-6 col-lg-3"><div class="kotak h-100"><h5>{{ $judul }}</h5><p>{{ $isi }}</p><a href="{{ route($r) }}" class="btn btn-amber btn-sm">Buka</a></div></div>
        @endforeach
    </div>

    <h3 class="mt-5 mb-3">Kelas Kereta</h3>
    <div class="row g-4">
        @foreach(['Eksekutif' => 'Kursi lebih lega untuk perjalanan jauh.', 'Bisnis' => 'Nyaman dengan pilihan menengah.', 'Ekonomi' => 'Pilihan hemat untuk bepergian.'] as $k => $isi)
            <div class="col-md-4"><a href="{{ route('jadwal', ['kelas' => $k]) }}" class="papan p-4 d-block h-100 text-decoration-none"><h4>{{ $k }}</h4><span class="text-white">{{ $isi }}</span></a></div>
        @endforeach
    </div>

    <div class="hero text-center rounded-5 mt-5 px-3">
        <h3>Mau berangkat hari ini?</h3>
        <p>Cek jadwalnya dulu supaya tidak tertinggal.</p>
        <a href="{{ route('jadwal') }}" class="btn btn-amber">Lihat Jadwal</a> <a href="{{ route('info') }}" class="btn btn-outline-light rounded-pill">Info Penumpang</a>
    </div>
</div>
@endsection
