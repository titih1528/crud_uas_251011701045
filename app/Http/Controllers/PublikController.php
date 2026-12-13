<?php
namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Illuminate\Http\Request;

class PublikController extends Controller
{
    public function beranda()
    {
        return view('public.beranda', [
            'jadwal' => JadwalKereta::orderBy('waktu_keberangkatan')->get()->sortByDesc(fn ($j) => $j->posisi($this->kini())['jalan'])->take(4),
            'kini' => $this->kini(),
            'totalJadwal' => JadwalKereta::count(),
            'totalStasiun' => JadwalKereta::pluck('stasiun_awal')->merge(JadwalKereta::pluck('stasiun_tujuan'))->unique()->count(),
            'awal' => JadwalKereta::distinct()->orderBy('stasiun_awal')->pluck('stasiun_awal'),
            'tujuan' => JadwalKereta::distinct()->orderBy('stasiun_tujuan')->pluck('stasiun_tujuan'),
        ]);
    }

    public function jadwal(Request $request)
    {
        $query = JadwalKereta::orderBy('waktu_keberangkatan');
        foreach (['stasiun_awal', 'stasiun_tujuan', 'kelas'] as $kolom) {
            if ($request->filled($kolom)) $query->where($kolom, $request->string($kolom));
        }
        if ($request->filled('cari')) {
            $query->where('nama_kereta', 'like', '%' . $request->string('cari') . '%');
        }

        return view('public.jadwal', [
            'jadwal' => $query->paginate(6)->withQueryString(),
            'awal' => JadwalKereta::distinct()->orderBy('stasiun_awal')->pluck('stasiun_awal'),
            'tujuan' => JadwalKereta::distinct()->orderBy('stasiun_tujuan')->pluck('stasiun_tujuan'),
        ]);
    }

    // Jam simulasi bisa diatur lewat ?jam=HH:MM
    private function kini(): int
    {
        $jam = request('jam');
        return JadwalKereta::menit(is_string($jam) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $jam) ? $jam : now()->format('H:i'));
    }

    public function peta()
    {
        $kini = $this->kini();
        return view('public.peta', ['jadwal' => JadwalKereta::all(), 'kini' => $kini]);
    }

    public function stasiun(Request $request)
    {
        $semua = JadwalKereta::all();
        $daftar = $semua->pluck('stasiun_awal')->merge($semua->pluck('stasiun_tujuan'))->unique()->sort()->values();
        $nama = $request->string('nama')->toString() ?: $daftar->first();
        $waktu = $request->string('waktu')->toString();
        $rentang = ['pagi' => [0, 659], 'siang' => [660, 1079], 'malam' => [1080, 1439]][$waktu] ?? [0, 1439];
        $papan = function ($kolomStasiun, $kolomJam) use ($semua, $nama, $rentang) {
            return $semua->where($kolomStasiun, $nama)
                ->filter(fn ($j) => JadwalKereta::menit($j->$kolomJam) >= $rentang[0] && JadwalKereta::menit($j->$kolomJam) <= $rentang[1])
                ->sortBy($kolomJam);
        };
        return view('public.stasiun', [
            'daftar' => $daftar, 'nama' => $nama, 'waktu' => $waktu,
            'berangkat' => $papan('stasiun_awal', 'waktu_keberangkatan'),
            'tiba' => $papan('stasiun_tujuan', 'waktu_kedatangan'),
        ]);
    }

    public function detail(JadwalKereta $jadwal) { return view('public.detail', compact('jadwal')); }
    public function galeri() { return view('public.galeri', ['jadwal' => JadwalKereta::all()]); }
    public function tentang() { return view('public.tentang'); }
}
