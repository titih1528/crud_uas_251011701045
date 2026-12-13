@extends('layouts.app')
@section('title', $jadwal->nama_kereta)
@section('content')
<div class="container mt-4">
    <div class="row g-4">
        <div class="col-lg-6"><img src="{{ $jadwal->foto }}" class="img-fluid rounded-4" alt="{{ $jadwal->nama_kereta }}"></div>
        <div class="col-lg-6">
            <div class="papan p-4">
                <div>{{ $jadwal->kode }} &middot; KELAS {{ strtoupper($jadwal->kelas) }}</div>
                <h2 class="my-2">{{ $jadwal->nama_kereta }}</h2>
                <hr>
                <p class="fs-4 mb-1">{{ $jadwal->berangkat }} &rarr; {{ $jadwal->stasiun_awal }}</p>
                <p class="fs-4 mb-1">{{ $jadwal->tiba }} &rarr; {{ $jadwal->stasiun_tujuan }}</p>
                <p class="mb-0">Durasi: {{ $jadwal->durasi }}</p>
            </div>
            <a href="{{ route('jadwal') }}" class="btn btn-outline-dark mt-3">Kembali</a> <button class="btn btn-amber mt-3" onclick="navigator.clipboard.writeText(location.href).then(() => this.textContent = 'Link tersalin')">Bagikan Perjalanan</button>
        </div>
    </div>
</div>
@endsection
