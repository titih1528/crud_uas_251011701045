@extends('layouts.app')
@section('title', $jadwal->exists ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('content')
<div class="container mt-4" style="max-width:760px">
    <div class="kotak">
        <h3>{{ $jadwal->exists ? 'Edit Jadwal ' . $jadwal->kode : 'Tambah Jadwal' }}</h3>
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form method="POST" enctype="multipart/form-data" novalidate action="{{ $jadwal->exists ? route('admin.jadwal.update', $jadwal) : route('admin.jadwal.store') }}" class="row g-3">
            @csrf
            @if($jadwal->exists) @method('PUT') @endif
            @foreach(['nama_kereta' => ['Nama Kereta', 'text', 12], 'stasiun_awal' => ['Stasiun Awal', 'text', 6], 'stasiun_tujuan' => ['Stasiun Tujuan', 'text', 6], 'waktu_keberangkatan' => ['Waktu Keberangkatan', 'time', 6], 'waktu_kedatangan' => ['Waktu Kedatangan', 'time', 6]] as $nama => [$label, $tipe, $lebar])
                <div class="col-md-{{ $lebar }}">
                    <label class="form-label">{{ $label }}</label>
                    <input type="{{ $tipe }}" name="{{ $nama }}" value="{{ old($nama, $tipe === 'time' ? substr((string) $jadwal->$nama, 0, 5) : $jadwal->$nama) }}" class="form-control @error($nama) is-invalid @enderror">
                </div>
            @endforeach
            <div class="col-md-6"><label class="form-label">Kelas</label><select name="kelas" class="form-select">@foreach(\App\Models\JadwalKereta::KELAS as $k)<option @selected(old('kelas', $jadwal->kelas) === $k)>{{ $k }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Gambar (JPG/PNG, maks 5 MB)</label><input type="file" name="gambar" accept="image/png,image/jpeg" class="form-control @error('gambar') is-invalid @enderror">@if($jadwal->exists)<img src="{{ $jadwal->foto }}" class="thumb mt-2" alt="">@endif</div>
            <div class="col-12"><button class="btn btn-amber">Simpan</button> <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a></div>
        </form>
    </div>
</div>
@endsection
