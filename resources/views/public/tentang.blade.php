@extends('layouts.app')
@section('title', 'Tentang')
@section('content')
<div class="container mt-4">
    <div class="kotak">
        <h2>Tentang LintasRel</h2>
        <p>LintasRel adalah portal informasi jadwal kereta api.</p>
        <p>Pengunjung dapat mencari jadwal berdasarkan stasiun, kelas, dan nama kereta tanpa perlu login.</p>
        <p class="mb-0 text-muted">Data yang ditampilkan adalah data contoh untuk tugas kuliah, bukan jadwal resmi operator kereta api.</p>
    </div>
    <div class="row g-3 mt-2">
        @foreach(['Cari' => 'Pilih stasiun awal dan tujuan.', 'Bandingkan' => 'Lihat jam berangkat, tiba, dan kelas.', 'Berangkat' => 'Datang lebih awal di stasiun keberangkatan.'] as $judul => $isi)
            <div class="col-md-4"><div class="kotak h-100"><h5>{{ $judul }}</h5><p class="mb-0">{{ $isi }}</p></div></div>
        @endforeach
    </div>
</div>
@endsection
