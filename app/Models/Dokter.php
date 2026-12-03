<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'spesialis', 'no_sip'])]
class Dokter extends BaseKlinikModel
{
    protected $table = 'dokter';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<JadwalDokter, $this>
     */
    public function jadwalDokter(): HasMany
    {
        return $this->hasMany(JadwalDokter::class, 'dokter_id');
    }

    /**
     * @return HasMany<JanjiTemu, $this>
     */
    public function janjiTemu(): HasMany
    {
        return $this->hasMany(JanjiTemu::class, 'dokter_id');
    }

    /**
     * Mengambil daftar jadwal praktik dokter ini.
     *
     * @return Collection<int, JadwalDokter>
     */
    public function lihatJadwal(): Collection
    {
        return $this->jadwalDokter()->orderBy('hari')->orderBy('jam_mulai')->get();
    }

    public function ringkasanLabel(): string
    {
        $nama = $this->user?->nama ?? 'Dokter';

        return "{$nama} ({$this->spesialis})";
    }
}
