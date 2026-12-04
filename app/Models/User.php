<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_DOKTER = 'dokter';

    public const ROLE_PASIEN = 'pasien';

    public const ROLE_RESEPSIONIS = 'resepsionis';

    /** @var list<string> */
    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_DOKTER,
        self::ROLE_RESEPSIONIS,
        self::ROLE_PASIEN,
    ];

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

    /**
     * Relasi one-to-one ke profil pasien.
     *
     * @return HasOne<Pasien, $this>
     */
    public function pasien(): HasOne
    {
        return $this->hasOne(Pasien::class, 'user_id');
    }

    /**
     * Relasi one-to-one ke profil dokter.
     *
     * @return HasOne<Dokter, $this>
     */
    public function dokter(): HasOne
    {
        return $this->hasOne(Dokter::class, 'user_id');
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isDokter(): bool
    {
        return $this->hasRole(self::ROLE_DOKTER);
    }

    public function isPasien(): bool
    {
        return $this->hasRole(self::ROLE_PASIEN);
    }

    public function isResepsionis(): bool
    {
        return $this->hasRole(self::ROLE_RESEPSIONIS);
    }

    /**
     * Memperbarui data profil dasar pengguna sesuai method Class Diagram.
     *
     * @param  array{nama?: string, email?: string, password?: string}  $data
     */
    public function updateProfil(array $data): bool
    {
        return $this->update($data);
    }
}
