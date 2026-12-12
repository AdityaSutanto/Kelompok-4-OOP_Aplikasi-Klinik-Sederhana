<?php

namespace App\Contracts;

use App\Models\Dokter;
use App\Models\JanjiTemu;
use App\Models\RekamMedis;

interface PemeriksaanServiceInterface
{
    /**
     * Memastikan janji temu valid dan berhak diperiksa oleh dokter terkait.
     */
    public function validasiUntukPemeriksaan(Dokter $dokter, JanjiTemu $janjiTemu): void;

    /**
     * Menyimpan rekam medis, resep obat (opsional), mengurangi stok obat, dan menyelesaikan janji temu.
     *
     * @param  array{diagnosa: string, tindakan: string, catatan?: string|null, obat_items?: array<int, array{obat_id: int, dosis: string, jumlah: int, aturan_pakai: string}>}  $data
     */
    public function simpanPemeriksaan(Dokter $dokter, JanjiTemu $janjiTemu, array $data): RekamMedis;
}
