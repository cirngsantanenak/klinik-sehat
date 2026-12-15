<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('pemeriksaan')]
#[Fillable(['pasien_id', 'dokter_id', 'tanggal_periksa', 'keluhan', 'diagnosa'])]
class Pemeriksaan extends Model
{
    public function pasien(): BelongsTo {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }
    public function dokter(): BelongsTo {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }
}