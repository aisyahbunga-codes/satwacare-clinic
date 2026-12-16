<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';

    protected $fillable = [
        'kunjungan_id',
        'berat_badan',
        'suhu',
        'keluhan',
        'diagnosa',
        'layanan',
        'catatan',
        'tanggal_kontrol',
        'catatan_kontrol',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kontrol' => 'date',
        ];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function layanans(): BelongsToMany
    {
        return $this->belongsToMany(Layanan::class, 'rekam_medis_layanan')
            ->withTimestamps();
    }
}
