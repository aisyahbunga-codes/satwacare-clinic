<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'foto'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /**
     * @use HasFactory<UserFactory>
     */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // URL foto profil jika tersedia
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return asset('storage/' . $this->foto);
    }

     // Relasi tarif jasa dokter
    public function tarifJasaDokter(): HasOne
    {
        return $this->hasOne(TarifJasaDokter::class, 'dokter_id');
    }

    // Relasi pengaturan gaji admin
    public function pengaturanGajiAdmin(): HasOne
    {
        return $this->hasOne(PengaturanGajiAdmin::class, 'admin_id');
    }

    // Relasi riwayat gaji dokter
    public function detailGajiDokters(): HasMany
    {
        return $this->hasMany(DetailGajiDokter::class, 'dokter_id');
    }

    // Relasi riwayat gaji admin
    public function detailGajiAdmins(): HasMany
    {
        return $this->hasMany(DetailGajiAdmin::class, 'admin_id');
    }

    // Relasi tutup buku oleh Owner
    public function tutupBuku(): HasMany
    {
        return $this->hasMany(TutupBuku::class, 'ditutup_oleh');
    }

}