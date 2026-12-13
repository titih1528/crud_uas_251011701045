<?php
namespace Database\Seeders;

use App\Models\JadwalKereta;
use Illuminate\Database\Seeder;

// Menambah data tanpa menghapus atau mengubah data yang sudah ada
class TambahJadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Lodaya', 'Bandung', 'Solo Balapan', '07:20', '15:40', 'Bisnis', 9],
            ['Bima', 'Gambir', 'Surabaya Gubeng', '17:00', '03:30', 'Eksekutif', 10],
            ['Tawang Jaya', 'Pasar Senen', 'Semarang Tawang', '23:10', '05:30', 'Ekonomi', 11],
            ['Commuter Line Bogor', 'Jakarta Kota', 'Bogor', '06:00', '07:30', 'Ekonomi', 12],
        ];
        foreach ($data as [$nama, $awal, $tujuan, $berangkat, $tiba, $kelas, $foto]) {
            JadwalKereta::firstOrCreate(['nama_kereta' => $nama], [
                'gambar' => "img/kereta$foto.jpg", 'stasiun_awal' => $awal, 'stasiun_tujuan' => $tujuan,
                'waktu_keberangkatan' => $berangkat, 'waktu_kedatangan' => $tiba, 'kelas' => $kelas,
            ]);
        }
    }
}
