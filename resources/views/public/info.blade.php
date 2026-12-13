@extends('layouts.app')
@section('title', 'Info Penumpang')
@section('content')
<div class="container mt-4">
    <h2>Info Penumpang</h2>
    <div class="row g-4 mt-1">
        @foreach(['Sebelum berangkat' => ['Cek ulang jam dan stasiun keberangkatan.', 'Siapkan tiket dan kartu identitas.', 'Datang lebih awal.'], 'Di stasiun' => ['Perhatikan papan informasi dan pengumuman.', 'Tunggu di belakang garis aman peron.', 'Jaga barang bawaan.'], 'Di dalam kereta' => ['Duduk sesuai nomor kursi.', 'Jaga kebersihan dan ketenangan.', 'Bersiap sebelum stasiun tujuan.']] as $judul => $isi)
            <div class="col-md-4"><div class="kotak h-100"><h5>{{ $judul }}</h5><ul class="mb-0">@foreach($isi as $i)<li>{{ $i }}</li>@endforeach</ul></div></div>
        @endforeach
    </div>
</div>
@endsection
