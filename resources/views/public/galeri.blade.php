@extends('layouts.app')
@section('title', 'Galeri')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Galeri Kereta</h2>
    <div class="row g-4">
        @forelse($jadwal as $j)
            <div class="col-sm-6 col-lg-3"><a href="{{ route('jadwal.detail', $j) }}" class="text-decoration-none text-dark"><img src="{{ $j->foto }}" class="foto" alt="{{ $j->nama_kereta }}"><p class="fw-bold text-center mt-3">{{ $j->nama_kereta }}</p></a></div>
        @empty <p>Belum ada gambar.</p> @endforelse
    </div>
</div>
@endsection
