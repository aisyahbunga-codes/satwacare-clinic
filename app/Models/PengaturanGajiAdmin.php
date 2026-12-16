<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaturanGajiAdmin extends Model
{
    protected $table = 'pengaturan_gaji_admins';

    protected $fillable = [
        'admin_id',
        'gaji_bulanan',
    ];

    protected function casts(): array
    {
        return [
            'gaji_bulanan' => 'decimal:2',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
