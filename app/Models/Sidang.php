<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sidang extends Model
{
    protected $fillable = [
        'nim', 
        'nama_mahasiswa', 
        'prodi_id', 
        'judul_skripsi', 
        'status_penjadwalan',
        'pembimbing_id', 
        'penguji_1_id', 
        'penguji_2_id', 
        'sekretaris_id',
        'tanggal_sidang', 
        'jam_sidang', 
        'ruangan_id', // Jika menggunakan tabel master ruangan
        // 'ruangan',  // Jika hanya string biasa
        'semester', 
        'tahun_akademik'
    ];

    // Relasi ke Prodi
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    // Relasi ke Ruangan
    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    // Relasi ke Dosen (Pembimbing)
    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'pembimbing_id');
    }

    // Relasi ke Dosen (Penguji 1)
    public function penguji1(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'penguji_1_id');
    }

    // Relasi ke Dosen (Penguji 2)
    public function penguji2(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'penguji_2_id');
    }

    // Relasi ke Dosen (Sekretaris)
    public function sekretaris(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'sekretaris_id');
    }
}
