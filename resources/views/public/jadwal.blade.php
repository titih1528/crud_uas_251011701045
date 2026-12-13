@extends('layouts.app')
@section('title', 'Jadwal Kereta')
@section('content')
<div class="container mt-4">
    <h2>Jadwal Kereta</h2>
    <form class="kotak row g-2 mb-4 mx-0">
        <div class="col-md-3"><input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nama kereta"></div>
        @foreach(['stasiun_awal' => ['Stasiun awal', $awal], 'stasiun_tujuan' => ['Stasiun tujuan', $tujuan], 'kelas' => ['Kelas', \App\Models\JadwalKereta::KELAS]] as $nama => [$label, $opsi])
            <div class="col-md"><select name="{{ $nama }}" class="form-select"><option value="">{{ $label }}</option>@foreach($opsi as $o)<option @selected(request($nama) === $o)>{{ $o }}</option>@endforeach</select></div>
        @endforeach
        <div class="col-md-auto"><button class="btn btn-amber">Filter</button> <a href="{{ route('jadwal') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
    <div class="row g-4">@forelse($jadwal as $j) @include('public.kartu') @empty <p class="text-center">Jadwal tidak ditemukan.</p> @endforelse</div>
    <div class="mt-4">{{ $jadwal->links() }}</div>
</div>
@endsection
