<?php
namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'total' => JadwalKereta::count(),
            'perKelas' => JadwalKereta::selectRaw('kelas, count(*) as jumlah')->groupBy('kelas')->pluck('jumlah', 'kelas'),
            'terbaru' => JadwalKereta::latest()->limit(5)->get(),
        ]);
    }

    public function index() { return view('admin.index', ['jadwal' => JadwalKereta::orderBy('id_jadwal')->get()]); }
    public function create() { return view('admin.form', ['jadwal' => new JadwalKereta]); }
    public function show(JadwalKereta $jadwal) { return view('admin.show', compact('jadwal')); }
    public function edit(JadwalKereta $jadwal) { return view('admin.form', compact('jadwal')); }

    public function store(Request $request)
    {
        JadwalKereta::create($this->validasi($request, true));
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalKereta $jadwal)
    {
        $jadwal->update($this->validasi($request, false));
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalKereta $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function pdf()
    {
        $jadwal = JadwalKereta::orderBy('waktu_keberangkatan')->get();
        return Pdf::loadView('admin.pdf', compact('jadwal'))->setPaper('a4', 'landscape')->download('laporan-jadwal-kereta.pdf');
    }

    private function validasi(Request $request, bool $baru): array
    {
        $data = $request->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'nama_kereta' => 'required|string|max:100',
            'stasiun_awal' => 'required|string|max:100',
            'stasiun_tujuan' => 'required|string|max:100|different:stasiun_awal',
            'waktu_keberangkatan' => 'required|date_format:H:i',
            'waktu_kedatangan' => 'required|date_format:H:i|different:waktu_keberangkatan',
            'kelas' => ['required', Rule::in(JadwalKereta::KELAS)],
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => 'File harus berupa gambar.',
            'mimes' => 'Gambar harus JPG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 5 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah, maksimal 5 MB.',
            'different' => ':attribute tidak boleh sama dengan :other.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $data['gambar'] = 'data:' . $file->getMimeType() . ';base64,' . base64_encode($file->get());
        } else {
            unset($data['gambar']);
        }
        return $data;
    }
}
