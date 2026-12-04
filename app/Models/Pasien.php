<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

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
     * Mendaftarkan janji temu baru untuk pasien ini setelah memvalidasi tanggal, jadwal dokter, dan ketersediaan slot.
     */
    public function daftarJanji(int $dokterId, string $tanggal, string $jam, string $keluhan): JanjiTemu
    {
        return DB::transaction(function () use ($dokterId, $tanggal, $jam, $keluhan): JanjiTemu {
            $tanggalCarbon = Carbon::parse($tanggal)->startOfDay();

            if ($tanggalCarbon->lt(Carbon::today())) {
                throw new InvalidArgumentException('Tanggal janji temu tidak boleh di masa lalu.');
            }

            $tanggalStr = $tanggalCarbon->toDateString();
            $jamNorm = JadwalDokter::normalisasiJam($jam);
            $hari = JadwalDokter::hariDariTanggal($tanggalCarbon);

            $jadwals = JadwalDokter::query()
                ->where('dokter_id', $dokterId)
                ->where('hari', $hari)
                ->lockForUpdate()
                ->get();

            // Kunci baris janji temu dokter pada tanggal terkait untuk mencegah double booking bersamaan.
            JanjiTemu::query()
                ->where('dokter_id', $dokterId)
                ->whereDate('tanggal', $tanggalStr)
                ->lockForUpdate()
                ->get();

            $jadwalJamCocok = $jadwals->first(
                fn (JadwalDokter $jadwal): bool => $jadwal->cekKetersediaan($jamNorm)
            );

            if (! $jadwalJamCocok) {
                throw new InvalidArgumentException('Dokter tidak memiliki jadwal praktik pada hari atau jam yang dipilih.');
            }

            if (! $jadwalJamCocok->cekKetersediaan($jamNorm, $tanggalStr)) {
                throw new InvalidArgumentException('Slot janji temu pada tanggal dan jam tersebut sudah terisi.');
            }

            return $this->janjiTemu()->create([
                'dokter_id' => $dokterId,
                'tanggal' => $tanggalStr,
                'jam' => $jamNorm,
                'keluhan' => $keluhan,
                'status' => JanjiTemu::STATUS_MENUNGGU,
            ]);
        });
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
