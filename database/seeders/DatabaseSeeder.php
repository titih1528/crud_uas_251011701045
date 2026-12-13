<?php
namespace Database\Seeders;

use App\Models\JadwalKereta;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Titi Haryanti', 'email' => 'lintasrel@admin.com', 'password' => 'rel#12345',
        ]);

        // Data contoh (bukan jadwal resmi)
        $data = [
            ['Argo Parahyangan', 'Gambir', 'Bandung', '06:30', '09:25', 'Eksekutif', 1],
            ['Taksaka Pagi', 'Gambir', 'Yogyakarta', '08:50', '15:05', 'Eksekutif', 2],
            ['Fajar Utama', 'Pasar Senen', 'Semarang Tawang', '07:00', '13:10', 'Bisnis', 3],
            ['Bengawan', 'Pasar Senen', 'Solo Balapan', '10:15', '19:30', 'Ekonomi', 4],
            ['Sancaka', 'Surabaya Gubeng', 'Yogyakarta', '14:00', '18:05', 'Eksekutif', 1],
            ['Matarmaja', 'Malang', 'Pasar Senen', '17:35', '08:20', 'Ekonomi', 2],
            ['Kamandaka', 'Semarang Tawang', 'Purwokerto', '12:40', '17:20', 'Bisnis', 3],
            ['Gajayana', 'Malang', 'Gambir', '15:30', '05:10', 'Eksekutif', 4],
        ];
        foreach ($data as [$nama, $awal, $tujuan, $berangkat, $tiba, $kelas, $foto]) {
            JadwalKereta::updateOrCreate(['nama_kereta' => $nama], [
                'gambar' => "img/kereta$foto.jpg", 'stasiun_awal' => $awal, 'stasiun_tujuan' => $tujuan,
                'waktu_keberangkatan' => $berangkat, 'waktu_kedatangan' => $tiba, 'kelas' => $kelas,
            ]);
        }
    }
}
