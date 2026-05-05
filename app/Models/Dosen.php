<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $fillable = ['nip', 'nama_dosen', 'gelar'];

    // Relasi sebagai Pembimbing
    public function bimbinganSidang(): HasMany
    {
        return $this->hasMany(Sidang::class, 'pembimbing_id');
    }

    // Relasi sebagai Penguji Utama
    public function ujiSidang1(): HasMany
    {
        return $this->hasMany(Sidang::class, 'penguji_1_id');
    }

    // Relasi sebagai Sekretaris
    public function sekretarisSidang(): HasMany
    {
        return $this->hasMany(Sidang::class, 'sekretaris_id');
    }
}