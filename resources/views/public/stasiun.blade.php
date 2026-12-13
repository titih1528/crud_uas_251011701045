@extends('layouts.app')
@section('title', 'Papan Stasiun')
@section('content')
<div class="container mt-4">
    <h2>Papan Stasiun <span class="amber">{{ $nama }}</span></h2>
    <div>@foreach($daftar as $s)<a class="chip {{ $s === $nama ? 'aktif' : '' }}" href="{{ route('stasiun', ['nama' => $s, 'waktu' => $waktu]) }}">{{ $s }}</a>@endforeach</div>
    <div class="mb-3">@foreach(['' => 'Semua', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam'] as $k => $v)<a class="chip {{ $waktu === $k ? 'aktif' : '' }}" href="{{ route('stasiun', ['nama' => $nama, 'waktu' => $k]) }}">{{ $v }}</a>@endforeach</div>
    <div class="row g-4">
        @foreach(['Keberangkatan' => [$berangkat, 'berangkat', 'stasiun_tujuan', 'ke'], 'Kedatangan' => [$tiba, 'tiba', 'stasiun_awal', 'dari']] as $judul => [$list, $jam, $lawan, $kata])
            <div class="col-md-6"><div class="papan p-4 h-100">
                <h4>{{ $judul }} ({{ $list->count() }})</h4>
                @forelse($list as $j)
                    <a href="{{ route('jadwal.detail', $j) }}" class="d-flex gap-3 border-top border-secondary py-2 text-decoration-none text-white">
                        <span class="fs-4 amber">{{ $j->$jam }}</span><span><b>{{ $j->nama_kereta }}</b><br><small>{{ $kata }} {{ $j->$lawan }}</small></span>
                    </a>
                @empty <p class="text-white">Tidak ada jadwal.</p> @endforelse
            </div></div>
        @endforeach
    </div>
</div>
@endsection
