@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container mt-4">
    <h2>Dashboard</h2>
    <div class="row g-3">
        <div class="col-6 col-md-3"><div class="papan p-3">Total Jadwal<div class="display-6">{{ $total }}</div></div></div>
        @foreach(\App\Models\JadwalKereta::KELAS as $k)
            <div class="col-6 col-md-3"><div class="kotak p-3">{{ $k }}<div class="display-6">{{ $perKelas[$k] ?? 0 }}</div></div></div>
        @endforeach
    </div>
    <div class="kotak mt-4">
        <h5>Jadwal Terbaru</h5>
        <div class="table-responsive"><table class="table">
            @foreach($terbaru as $j)<tr><td>{{ $j->kode }}</td><td>{{ $j->nama_kereta }}</td><td>{{ $j->stasiun_awal }} - {{ $j->stasiun_tujuan }}</td><td>{{ $j->berangkat }}</td></tr>@endforeach
        </table></div>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-amber">Tambah Jadwal</a>
    </div>
</div>
@endsection
