<?php

namespace App\Services;

use App\Contracts\PemeriksaanServiceInterface;
use App\Models\Dokter;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\RekamMedis;
use App\Models\Resep;
use DomainException;
use Illuminate\Support\Facades\DB;

class PemeriksaanService implements PemeriksaanServiceInterface
{
    public function __construct(
        private readonly string $defaultTanggalFormat = 'Y-m-d',
    ) {}

    public function validasiUntukPemeriksaan(Dokter $dokter, JanjiTemu $janjiTemu): void
    {
        if ($janjiTemu->dokter_id !== $dokter->id) {
            throw new DomainException('Anda tidak memiliki akses untuk memeriksa janji temu ini.');
        }

        if ($janjiTemu->rekamMedis()->exists()) {
            throw new DomainException('Janji temu ini sudah memiliki rekam medis.');
        }

        if ($janjiTemu->status !== JanjiTemu::STATUS_DIKONFIRMASI) {
            throw new DomainException('Hanya janji temu berstatus dikonfirmasi yang dapat diperiksa.');
        }
    }

    /**
     * @param  array{diagnosa: string, tindakan: string, catatan?: string|null, obat_items?: array<int, array{obat_id: int, dosis: string, jumlah: int, aturan_pakai: string}>}  $data
     */
    public function simpanPemeriksaan(Dokter $dokter, JanjiTemu $janjiTemu, array $data): RekamMedis
    {
        $this->validasiUntukPemeriksaan($dokter, $janjiTemu);

        return DB::transaction(function () use ($janjiTemu, $data): RekamMedis {
            $rekamMedis = RekamMedis::create([
                'janji_temu_id' => $janjiTemu->id,
                'diagnosa' => $data['diagnosa'],
                'tindakan' => $data['tindakan'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            $obatItems = array_values(array_filter(
                $data['obat_items'] ?? [],
                static fn (array $item): bool => ! empty($item['obat_id']) && ! empty($item['jumlah'])
            ));

            if ($obatItems !== []) {
                $resep = Resep::create([
                    'rekam_medis_id' => $rekamMedis->id,
                    'tanggal' => now()->format($this->defaultTanggalFormat),
                ]);

                foreach ($obatItems as $item) {
                    $obat = Obat::query()->lockForUpdate()->findOrFail((int) $item['obat_id']);

                    $resep->tambahObat(
                        $obat,
                        (string) $item['dosis'],
                        (int) $item['jumlah'],
                        (string) $item['aturan_pakai'],
                    );
                }
            }

            $janjiTemu->selesaikan();

            return $rekamMedis;
        });
    }
}
