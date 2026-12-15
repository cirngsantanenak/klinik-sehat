<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table('dokter')]
#[Fillable(['kode_dokter', 'nama_dokter', 'spesialisasi', 'foto_dokter'])]
class Dokter extends Model
{
    public function pemeriksaans(): HasMany {
        return $this->hasMany(Pemeriksaan::class, 'dokter_id');
    }
    public function pasiens(): BelongsToMany {
        return $this->belongsToMany(
            Pasien::class, 'pemeriksaan', 'dokter_id', 'pasien_id'
        )->withPivot(['id', 'tanggal_periksa', 'keluhan', 'diagnosa']);
    }
}