<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGajiDokter extends Model
{
    protected $table = 'detail_gaji_dokters';

    protected $fillable = [
        'dokter_id',
        'nama_dokter_snapshot',
        'periode_bulan',
        'jumlah_kunjungan',
        'tarif_per_kunjungan',
        'total_gaji',
    ];

    protected function casts(): array
    {
        return [
            'periode_bulan' => 'date',
            'jumlah_kunjungan' => 'integer',
            'tarif_per_kunjungan' => 'decimal:2',
            'total_gaji' => 'decimal:2',
        ];
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }
}
