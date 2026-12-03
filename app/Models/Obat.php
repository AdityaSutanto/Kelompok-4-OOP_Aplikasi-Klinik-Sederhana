<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

#[Fillable(['nama', 'satuan', 'stok', 'harga'])]
class Obat extends BaseKlinikModel
{
    protected $table = 'obat';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'harga' => 'decimal:2',
        ];
    }

    /**
     * @return HasMany<DetailResep, $this>
     */
    public function detailResep(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'obat_id');
    }

    /**
     * Mengurangi stok obat dengan validasi jumlah dan ketersediaan stok.
     */
    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah pengurangan stok harus lebih dari nol.');
        }

        if ($this->stok < $jumlah) {
            throw new InvalidArgumentException("Stok obat {$this->nama} tidak mencukupi.");
        }

        $this->decrement('stok', $jumlah);
    }

    public function ringkasanLabel(): string
    {
        return "{$this->nama} (Stok: {$this->stok} {$this->satuan})";
    }
}
