<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table('pasien')]
#[Fillable(['nik', 'nama', 'tanggal_lahir', 'no_hp'])]
class Pasien extends Model
{
    public function kartuBerobat(): HasOne {
        return $this->hasOne(KartuBerobat::class, 'pasien_id');
    }
    public function pemeriksaans(): HasMany {
        return $this->hasMany(Pemeriksaan::class, 'pasien_id');
    }
    public function dokters(): BelongsToMany {
        return $this->belongsToMany(
            Dokter::class, 'pemeriksaan', 'pasien_id', 'dokter_id'
        )->withPivot(['id', 'tanggal_periksa', 'keluhan', 'diagnosa']);
    }
}