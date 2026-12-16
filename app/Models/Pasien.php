<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'no_rm',
        'pemilik_id',
        'nama_hewan',
        'jenis',
        'ras',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pasien $pasien) {
            if (empty($pasien->no_rm)) {
                $nextNumber = ((int) static::max('id')) + 1;
                $candidate = 'RM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

                while (static::where('no_rm', $candidate)->exists()) {
                    $nextNumber++;
                    $candidate = 'RM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
                }

                $pasien->no_rm = $candidate;
            }
        });
    }

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class);
    }

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
