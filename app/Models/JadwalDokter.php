<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['dokter_id', 'hari', 'jam_mulai', 'jam_selesai'])]
class JadwalDokter extends BaseKlinikModel
{
    /** @var list<string> */
    public const HARI_LIST = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    protected $table = 'jadwal_dokter';

    /**
     * @return BelongsTo<Dokter, $this>
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    /**
     * Mengecek apakah jam berada dalam rentang jadwal praktik dokter.
     */
    public function cekKetersediaan(string $jam): bool
    {
        return $jam >= $this->jam_mulai && $jam <= $this->jam_selesai;
    }

    public function ringkasanLabel(): string
    {
        return "{$this->hari} ({$this->jam_mulai} - {$this->jam_selesai})";
    }
}
