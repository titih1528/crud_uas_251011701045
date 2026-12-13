@extends('layouts.app')
@section('title', 'Peta Perjalanan')
@section('content')
@php
    $st = \App\Models\JadwalKereta::STASIUN;
    $xy = fn ($n) => [round(($st[$n][0] - 106.4) * 150 + 20), round((-$st[$n][1] - 5.8) * 150 + 20)];
    $ada = $jadwal->filter(fn ($j) => isset($st[$j->stasiun_awal], $st[$j->stasiun_tujuan]));
    $jalan = $ada->filter(fn ($j) => $j->posisi($kini)['jalan']);
    $teks = sprintf('%02d:%02d', intdiv($kini, 60), $kini % 60);
@endphp
<div class="container mt-4">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <h2 class="mb-0">Peta Perjalanan <span class="badge text-bg-danger">{{ $jalan->count() }} jalan</span></h2>
        <form class="d-flex gap-2"><input type="time" name="jam" value="{{ $teks }}" class="form-control"><button class="btn btn-amber">Atur Jam</button></form>
    </div>
    <svg class="peta" viewBox="0 0 1000 380">
        @foreach($ada as $j)
            @php([[$a, $b], [$c, $d]] = [$xy($j->stasiun_awal), $xy($j->stasiun_tujuan)])
            <line x1="{{ $a }}" y1="{{ $b }}" x2="{{ $c }}" y2="{{ $d }}" stroke="#8a5aa8" stroke-width="3" stroke-dasharray="8 6"/>
        @endforeach
        @foreach($st as $nama => $v)
            @php([$x, $y] = $xy($nama))
            <a href="{{ route('stasiun', ['nama' => $nama]) }}"><circle cx="{{ $x }}" cy="{{ $y }}" r="6" fill="#fff"/>
            @if($nama !== 'Pasar Senen')<text x="{{ $x }}" y="{{ $nama === 'Jakarta Kota' ? $y - 14 : $y + 22 }}" fill="#fff" font-size="13" text-anchor="middle">{{ $nama }}</text>@endif</a>
        @endforeach
        @foreach($jalan as $j)
            @php([[$a, $b], [$c, $d]] = [$xy($j->stasiun_awal), $xy($j->stasiun_tujuan)])
            @php($t = $j->posisi($kini)['persen'] / 100)
            @php([$x, $y] = [$a + ($c - $a) * $t, $b + ($d - $b) * $t])
            <a href="{{ route('jadwal.detail', $j) }}"><circle cx="{{ $x }}" cy="{{ $y }}" r="10" fill="#d4f53c" stroke="#ff6f59" stroke-width="4"/>
            <text x="{{ $j->stasiun_tujuan === 'Bogor' ? $x + 16 : $x }}" y="{{ $j->stasiun_tujuan === 'Bogor' ? $y + 24 : $y - 16 }}" fill="#d4f53c" font-size="14" font-weight="bold" text-anchor="{{ $j->stasiun_tujuan === 'Bogor' ? 'start' : 'middle' }}">{{ $j->nama_kereta }}</text></a>
        @endforeach
    </svg>
    <p class="small text-muted mt-2">Peta skematik. Posisi kereta adalah simulasi dari jam jadwal, bukan GPS.</p>
    <div class="row g-4">@foreach($jalan as $j) @include('public.kartu') @endforeach</div>
</div>
@endsection
