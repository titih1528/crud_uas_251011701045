<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kereta', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->longText('gambar');
            $table->string('nama_kereta', 100);
            $table->string('stasiun_awal', 100);
            $table->string('stasiun_tujuan', 100);
            $table->time('waktu_keberangkatan');
            $table->time('waktu_kedatangan');
            $table->string('kelas', 20);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('jadwal_kereta'); }
};
