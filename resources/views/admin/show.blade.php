@extends('layouts.app')
@section('title', 'Detail ' . $jadwal->kode)
@section('content')
<div class="container mt-4" style="max-width:760px">
    <div class="kotak">
        <h3>Detail Jadwal</h3>
        <img src="{{ $jadwal->foto }}" class="img-fluid rounded mb-3" style="max-height:260px" alt="">
        <table class="table">
            @foreach(['ID Jadwal' => $jadwal->kode, 'Nama Kereta' => $jadwal->nama_kereta, 'Stasiun Awal' => $jadwal->stasiun_awal, 'Stasiun Tujuan' => $jadwal->stasiun_tujuan, 'Waktu Keberangkatan' => $jadwal->berangkat, 'Waktu Kedatangan' => $jadwal->tiba, 'Durasi' => $jadwal->durasi, 'Kelas' => $jadwal->kelas] as $k => $v)
                <tr><th>{{ $k }}</th><td>{{ $v }}</td></tr>
            @endforeach
        </table>
        <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-warning">Edit</a> <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
@endsection
