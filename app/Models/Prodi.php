<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prodi extends Model
{
    protected $fillable = ['nama_prodi', 'kode_prodi'];

    public function sidangs(): HasMany
    {
        return $this->hasMany(Sidang::class);
    }
}
