<style>body{font-family:sans-serif;font-size:11px}h2{margin:0;color:#35164a}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{border:1px solid #888;padding:5px;text-align:left}th{background:#35164a;color:#fff}img{width:70px}</style>
<h2>Laporan Data Jadwal Kereta Api - LintasRel</h2>
<div>Dicetak: {{ now()->format('d-m-Y H:i') }} WIB | Total: {{ $jadwal->count() }} jadwal</div>
<table>
    <tr><th>ID Jadwal</th><th>Gambar</th><th>Nama Kereta</th><th>Stasiun Awal</th><th>Stasiun Tujuan</th><th>Berangkat</th><th>Tiba</th><th>Kelas</th></tr>
    @foreach($jadwal as $j)
        @php($src = str_starts_with($j->gambar, 'data:') ? $j->gambar : (is_file(public_path($j->berkas)) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents(public_path($j->berkas))) : null))
        <tr><td>{{ $j->kode }}</td><td>@if($src && (extension_loaded('gd') || str_starts_with($src, 'data:image/jpeg')))<img src="{{ $src }}">@else - @endif</td><td>{{ $j->nama_kereta }}</td><td>{{ $j->stasiun_awal }}</td><td>{{ $j->stasiun_tujuan }}</td><td>{{ $j->berangkat }}</td><td>{{ $j->tiba }}</td><td>{{ $j->kelas }}</td></tr>
    @endforeach
</table>
