<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $primaryKey = 'id_anggota';
    
    protected $fillable = ['nama', 'alamat', 'no_telepon'];

    public function simpanans(): HasMany
    {
        return $this->hasMany(Simpanan::class, 'anggota_id', 'id_anggota');
    }

    public function pinjamans(): HasMany
    {
        return $this->hasMany(Pinjaman::class, 'anggota_id', 'id_anggota');
    }

    public function angsurans(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'anggota_id', 'id_anggota');
    }
}