@extends('layouts.app')
@section('title', 'Data Jadwal')
@section('content')
<div class="container mt-4">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <h2 class="mb-0">Data Jadwal Kereta Api</h2>
        <div><a href="{{ route('admin.jadwal.pdf') }}" class="btn btn-danger">Export PDF</a> <a href="{{ route('admin.jadwal.create') }}" class="btn btn-amber">Tambah Jadwal</a></div>
    </div>
    <div class="kotak table-responsive">
        <table id="tabel" class="table table-striped align-middle w-100">
            <thead><tr><th>ID Jadwal</th><th>Gambar</th><th>Nama Kereta</th><th>Stasiun Awal</th><th>Stasiun Tujuan</th><th>Berangkat</th><th>Tiba</th><th>Kelas</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($jadwal as $j)
                <tr>
                    <td>{{ $j->kode }}</td><td><img src="{{ $j->foto }}" class="thumb" alt=""></td><td>{{ $j->nama_kereta }}</td>
                    <td>{{ $j->stasiun_awal }}</td><td>{{ $j->stasiun_tujuan }}</td><td>{{ $j->berangkat }}</td><td>{{ $j->tiba }}</td><td>{{ $j->kelas }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.jadwal.show', $j) }}" class="btn btn-sm btn-info">Lihat</a>
                        <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" class="d-inline hapus">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('script')
<script>
new DataTable('#tabel', {language: {search: 'Cari:', lengthMenu: '_MENU_ data', info: '_START_-_END_ dari _TOTAL_ data', emptyTable: 'Belum ada data'}});
$(document).on('submit', '.hapus', () => confirm('Yakin hapus jadwal ini?'));
</script>
@endpush
