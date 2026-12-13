<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKereta extends Model
{
    public const KELAS = ['Eksekutif', 'Bisnis', 'Ekonomi'];
    // Posisi stasiun pada peta skematik: [bujur, lintang]
    public const STASIUN = [
        'Gambir' => [106.83, -6.18], 'Pasar Senen' => [106.84, -6.17], 'Bandung' => [107.60, -6.91],
        'Purwokerto' => [109.22, -7.42], 'Yogyakarta' => [110.36, -7.79], 'Solo Balapan' => [110.82, -7.56],
        'Semarang Tawang' => [110.43, -6.96], 'Surabaya Gubeng' => [112.55, -7.27], 'Malang' => [112.64, -7.98],
        'Jakarta Kota' => [106.75, -5.95], 'Bogor' => [106.75, -6.75],
    ];

    public static function menit(string $jam): int { return (int) substr($jam, 0, 2) * 60 + (int) substr($jam, 3, 2); }

    // Simulasi posisi berdasarkan jam, bukan pelacakan GPS
    public function posisi(int $kini): array
    {
        $lama = (self::menit($this->waktu_kedatangan) - self::menit($this->waktu_keberangkatan) + 1440) % 1440;
        $lewat = ($kini - self::menit($this->waktu_keberangkatan) + 1440) % 1440;
        if ($lewat <= $lama) {
            return ['jalan' => true, 'persen' => (int) round($lewat / max($lama, 1) * 100), 'info' => 'Sedang jalan'];
        }
        $sisa = 1440 - $lewat;
        return ['jalan' => false, 'persen' => 0, 'info' => 'Berangkat ' . intdiv($sisa, 60) . ' j ' . ($sisa % 60) . ' m lagi'];
    }

    protected $table = 'jadwal_kereta';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = ['gambar', 'nama_kereta', 'stasiun_awal', 'stasiun_tujuan', 'waktu_keberangkatan', 'waktu_kedatangan', 'kelas'];

    public function getKodeAttribute(): string { return 'KA-' . str_pad($this->id_jadwal, 3, '0', STR_PAD_LEFT); }
    public function getBerangkatAttribute(): string { return substr($this->waktu_keberangkatan, 0, 5); }
    public function getTibaAttribute(): string { return substr($this->waktu_kedatangan, 0, 5); }

    // Gambar upload disimpan di database (base64) agar tidak hilang saat deploy ulang
    public function getFotoAttribute(): string
    {
        return str_starts_with($this->gambar, 'data:') ? $this->gambar : asset($this->berkas);
    }

    // 8 data awal (kereta1-4) dipetakan ke foto berbeda. Gambar lain tidak diubah.
    public function getBerkasAttribute(): string
    {
        if ($this->id_jadwal > 8 || ! preg_match('#^img/kereta[1-4]\.jpg$#', $this->gambar)) return $this->gambar;
        return 'img/kereta' . $this->id_jadwal . '.jpg';
    }

    public function getDurasiAttribute(): string
    {
        $menit = (int) ((strtotime($this->waktu_kedatangan) - strtotime($this->waktu_keberangkatan)) / 60);
        if ($menit <= 0) $menit += 1440; // tiba keesokan hari
        return intdiv($menit, 60) . ' j ' . ($menit % 60) . ' m';
    }
}
