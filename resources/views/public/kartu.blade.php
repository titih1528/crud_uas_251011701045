@php($p = $j->posisi($kini ?? \App\Models\JadwalKereta::menit(now()->format('H:i'))))
<div class="col-lg-6">
    <div class="tiket h-100">
        <img src="{{ $j->foto }}" alt="{{ $j->nama_kereta }}" class="d-none d-sm-block">
        <div class="flex-grow-1">
            <span class="badge rounded-pill {{ $p['jalan'] ? 'text-bg-danger' : 'text-bg-dark' }}">{{ $p['info'] }}</span>
            <small class="text-muted">{{ $j->kode }} · {{ $j->kelas }}</small>
            <h5 class="mt-1 mb-0">{{ $j->nama_kereta }}</h5>
            <div class="d-flex align-items-center"><span class="jam">{{ $j->berangkat }}</span><span class="rel"></span><span class="jam">{{ $j->tiba }}</span></div>
            <div class="d-flex justify-content-between small"><span>{{ $j->stasiun_awal }}</span><span>{{ $j->stasiun_tujuan }}</span></div>
            @if($p['jalan'])<div class="lintas mt-2"><div style="width:{{ $p['persen'] }}%"></div></div>@endif
            <a href="{{ route('jadwal.detail', $j) }}" class="btn btn-amber btn-sm mt-2">Lihat Detail</a>
        </div>
    </div>
</div>
