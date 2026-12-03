<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['rekam_medis_id', 'tanggal'])]
class Resep extends BaseKlinikModel
{
    protected $table = 'resep';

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
     * @return BelongsTo<RekamMedis, $this>
     */
    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    /**
     * @return HasMany<DetailResep, $this>
     */
    public function detailResep(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'resep_id');
    }

    /**
     * Menambahkan obat ke resep sekaligus mengurangi stok obat terkait.
     */
    public function tambahObat(Obat $obat, string $dosis, int $jumlah, string $aturanPakai): DetailResep
    {
        $obat->kurangiStok($jumlah);

        return $this->detailResep()->create([
            'obat_id' => $obat->id,
            'dosis' => $dosis,
            'jumlah' => $jumlah,
            'aturan_pakai' => $aturanPakai,
        ]);
    }

    public function ringkasanLabel(): string
    {
        $tanggal = $this->tanggal?->format('Y-m-d') ?? '-';

        return "Resep #{$this->id} ({$tanggal})";
    }
}
