<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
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

    /** @var array<int, string> */
    private const HARI_INDONESIA_MAP = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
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
     * Mengonversi tanggal ke nama hari bahasa Indonesia (Senin-Minggu).
     */
    public static function hariDariTanggal(CarbonInterface|string $tanggal): string
    {
        $carbon = $tanggal instanceof CarbonInterface
            ? $tanggal
            : Carbon::parse($tanggal);

        return self::HARI_INDONESIA_MAP[$carbon->dayOfWeekIso];
    }

    /**
     * Menormalisasi format waktu menjadi H:i:s menggunakan Carbon.
     */
    public static function normalisasiJam(string $jam): string
    {
        $trimmed = trim($jam);

        if (preg_match('/^\d{2}:\d{2}$/', $trimmed) === 1) {
            return Carbon::createFromFormat('H:i', $trimmed)->format('H:i:s');
        }

        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $trimmed) === 1) {
            return Carbon::createFromFormat('H:i:s', $trimmed)->format('H:i:s');
        }

        return Carbon::parse($trimmed)->format('H:i:s');
    }

    /**
     * Mengecek ketersediaan jadwal berdasarkan rentang jam, dan (opsional) kesesuaian hari serta bentrok slot janji temu pada tanggal tertentu.
     */
    public function cekKetersediaan(string $jam, ?string $tanggal = null): bool
    {
        $jamTarget = Carbon::createFromFormat('H:i:s', self::normalisasiJam($jam));
        $jamMulai = Carbon::createFromFormat('H:i:s', self::normalisasiJam($this->jam_mulai));
        $jamSelesai = Carbon::createFromFormat('H:i:s', self::normalisasiJam($this->jam_selesai));

        if (! $jamTarget->betweenIncluded($jamMulai, $jamSelesai)) {
            return false;
        }

        if ($tanggal === null) {
            return true;
        }

        $tanggalCarbon = Carbon::parse($tanggal)->startOfDay();

        if (self::hariDariTanggal($tanggalCarbon) !== $this->hari) {
            return false;
        }

        $sudahTerisi = JanjiTemu::query()
            ->where('dokter_id', $this->dokter_id)
            ->whereDate('tanggal', $tanggalCarbon->toDateString())
            ->where('jam', $jamTarget->format('H:i:s'))
            ->whereIn('status', [
                JanjiTemu::STATUS_MENUNGGU,
                JanjiTemu::STATUS_DIKONFIRMASI,
            ])
            ->exists();

        return ! $sudahTerisi;
    }

    public function ringkasanLabel(): string
    {
        return "{$this->hari} ({$this->jam_mulai} - {$this->jam_selesai})";
    }
}
