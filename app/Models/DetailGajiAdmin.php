<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGajiAdmin extends Model
{
     protected $table = 'detail_gaji_admins';

    protected $fillable = [
        'admin_id',
        'nama_admin_snapshot',
        'periode_bulan',
        'gaji_bulanan',
    ];

    protected function casts(): array
    {
         return [
            'periode_bulan' => 'date',
            'gaji_bulanan' => 'decimal:2',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
