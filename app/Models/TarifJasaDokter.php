<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarifJasaDokter extends Model
{
     protected $table = 'tarif_jasa_dokters';

    protected $fillable = [
        'dokter_id',
        'tarif_per_kunjungan',
    ];

    protected function casts(): array
    {
        return [
            'tarif_per_kunjungan' => 'decimal:2',
        ];
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }
}
