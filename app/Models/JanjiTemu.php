<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['pasien_id', 'dokter_id', 'tanggal', 'jam', 'keluhan', 'status'])]
class JanjiTemu extends BaseKlinikModel
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_BATAL = 'batal';

    protected $table = 'janji_temu';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Pasien, $this>
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    /**
     * @return BelongsTo<Dokter, $this>
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    /**
     * @return HasOne<Pembayaran, $this>
     */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'janji_temu_id');
    }

    /**
     * @return HasOne<RekamMedis, $this>
     */
    public function rekamMedis(): HasOne
    {
        return $this->hasOne(RekamMedis::class, 'janji_temu_id');
    }

    public function konfirmasi(): bool
    {
        if ($this->status !== self::STATUS_MENUNGGU) {
            throw new DomainException('Hanya janji temu berstatus menunggu yang dapat dikonfirmasi.');
        }

        return $this->update(['status' => self::STATUS_DIKONFIRMASI]);
    }

    public function batalkan(): bool
    {
        if ($this->status === self::STATUS_BATAL) {
            throw new DomainException('Janji temu ini sudah dibatalkan sebelumnya.');
        }

        if ($this->status === self::STATUS_SELESAI) {
            throw new DomainException('Janji temu yang sudah selesai tidak dapat dibatalkan.');
        }

        return $this->update(['status' => self::STATUS_BATAL]);
    }

    public function selesaikan(): bool
    {
        return $this->update(['status' => self::STATUS_SELESAI]);
    }

    public function ringkasanLabel(): string
    {
        $tanggal = $this->tanggal?->format('Y-m-d') ?? '-';

        return "Janji #{$this->id} ({$tanggal} {$this->jam}) - {$this->status}";
    }
}
