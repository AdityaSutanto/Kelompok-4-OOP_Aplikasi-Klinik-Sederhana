<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['resep_id', 'obat_id', 'dosis', 'jumlah', 'aturan_pakai'])]
class DetailResep extends BaseKlinikModel
{
    protected $table = 'detail_resep';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Resep, $this>
     */
    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    /**
     * @return BelongsTo<Obat, $this>
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    public function subtotal(): float
    {
        $harga = (float) ($this->obat?->harga ?? 0);

        return $harga * $this->jumlah;
    }

    public function ringkasanLabel(): string
    {
        $namaObat = $this->obat?->nama ?? 'Obat';

        return "{$namaObat} {$this->dosis} x{$this->jumlah}";
    }
}
