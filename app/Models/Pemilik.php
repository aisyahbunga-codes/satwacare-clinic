<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pasien;

class Pemilik extends Model
{
    protected $fillable = [
        'nama',
        'no_telepon',
        'alamat',
    ];

    public function pasiens()
    {
        return $this->hasMany(Pasien::class);
    }
}