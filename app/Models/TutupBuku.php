<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutupBuku extends Model
{
    protected $table = 'tutup_bukus';

    protected $fillable = [
        'periode_bulan',
        'total_pendapatan',
        'total_gaji_dokter',
        'total_gaji_admin',
        'total_pengeluaran_operasional',
        'pendapatan_bersih',
        'ditutup_oleh',
        'tanggal_tutup',
    ];

    protected function casts(): array
    {
        return [
            'periode_bulan' => 'date',
            'total_pendapatan' => 'decimal:2',
            'total_gaji_dokter' => 'decimal:2',
            'total_gaji_admin' => 'decimal:2',
            'total_pengeluaran_operasional' => 'decimal:2',
            'pendapatan_bersih' => 'decimal:2',
            'tanggal_tutup' => 'datetime',
        ];
    }

    public function penutup(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditutup_oleh');
    }
}
