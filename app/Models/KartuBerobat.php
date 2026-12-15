<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('kartu_berobat')]
#[Fillable(['pasien_id', 'no_rm', 'golongan_darah', 'foto_pasien'])]
class KartuBerobat extends Model
{
    public function pasien(): BelongsTo {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }
}