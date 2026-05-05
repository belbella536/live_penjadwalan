<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sidangs', function (Blueprint $table) {
            $table->id();
            // Data Mahasiswa & Skripsi
            $table->string('nim')->index(); // Index untuk pencarian cepat tanpa login
            $table->string('nama_mahasiswa');
            $table->foreignId('prodi_id')->constrained();
            $table->text('judul_skripsi');
            
            // Status Alur (Progress)
            // Gunakan enum atau string untuk memantau tahapan
            $table->enum('status_penjadwalan', [
                'pendaftaran', 
                'validasi_berkas', 
                'pengajuan_penguji', 
                'terjadwal', 
                'selesai'
            ])->default('pendaftaran');

            // Tim Penguji & Pembimbing (Relasi ke Tabel Dosens)
            $table->foreignId('pembimbing_id')->constrained('dosens');
            $table->foreignId('penguji_1_id')->nullable()->constrained('dosens');
            $table->foreignId('penguji_2_id')->nullable()->constrained('dosens');
            $table->foreignId('sekretaris_id')->nullable()->constrained('dosens');

            // Detail Waktu & Tempat
            $table->date('tanggal_sidang')->nullable();
            $table->time('jam_sidang')->nullable();
            $table->foreignId('ruangan_id')->constrained();
            $table->string('semester'); // Contoh: Genap 2025/2026
            $table->string('tahun_akademik');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
