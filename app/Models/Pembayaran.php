<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['janji_temu_id', 'total', 'metode', 'status', 'tgl_bayar'])]
class Pembayaran extends BaseKlinikModel
{
    public const STATUS_BELUM_BAYAR = 'belum_bayar';

    public const STATUS_LUNAS = 'lunas';

    protected $table = 'pembayaran';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'tgl_bayar' => 'date',
        ];
    }

    /**
     * @return BelongsTo<JanjiTemu, $this>
     */
    public function janjiTemu(): BelongsTo
    {
        return $this->belongsTo(JanjiTemu::class, 'janji_temu_id');
    }

    /**
     * Menghitung total biaya obat pada resep terkait ditambah biaya jasa konsultasi.
     */
    public function hitungTotal(float $biayaKonsultasi = 0.0): float
    {
        $biayaObat = 0.0;
        $detailResep = $this->janjiTemu?->rekamMedis?->resep?->detailResep ?? collect();

        foreach ($detailResep as $item) {
            $biayaObat += $item->subtotal();
        }

        return $biayaKonsultasi + $biayaObat;
    }

    /**
     * Menandai pembayaran sebagai lunas.
     */
    public function bayar(string $metode, ?string $tanggalBayar = null): bool
    {
        return $this->update([
            'metode' => $metode,
            'status' => self::STATUS_LUNAS,
            'tgl_bayar' => $tanggalBayar ?? now()->toDateString(),
        ]);
    }

    public function ringkasanLabel(): string
    {
        return "Pembayaran #{$this->id} - Rp".number_format((float) $this->total, 0, ',', '.')." ({$this->status})";
    }
}
