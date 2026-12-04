<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'no_rekam_medis', 'alamat', 'no_hp', 'tgl_lahir'])]
class Pasien extends BaseKlinikModel
{
    protected $table = 'pasien';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<JanjiTemu, $this>
     */
    public function janjiTemu(): HasMany
    {
        return $this->hasMany(JanjiTemu::class, 'pasien_id');
    }

    /**
     * Mendaftarkan janji temu baru untuk pasien ini.
     */
    public function daftarJanji(int $dokterId, string $tanggal, string $jam, string $keluhan): JanjiTemu
    {
        return $this->janjiTemu()->create([
            'dokter_id' => $dokterId,
            'tanggal' => $tanggal,
            'jam' => $jam,
            'keluhan' => $keluhan,
            'status' => JanjiTemu::STATUS_MENUNGGU,
        ]);
    }

    /**
     * Mengambil riwayat berobat pasien beserta rekam medis dan resepnya.
     *
     * @return Collection<int, JanjiTemu>
     */
    public function lihatRiwayat(): Collection
    {
        return $this->janjiTemu()
            ->with(['dokter.user', 'rekamMedis.resep.detailResep.obat', 'pembayaran'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->get();
    }

    public static function generateNoRekamMedis(int $userId): string
    {
        return 'RM-'.str_pad((string) $userId, 4, '0', STR_PAD_LEFT);
    }

    public function ringkasanLabel(): string
    {
        $nama = $this->user?->nama ?? 'Pasien';

        return "{$this->no_rekam_medis} - {$nama}";
    }
}
