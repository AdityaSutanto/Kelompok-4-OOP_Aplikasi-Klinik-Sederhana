<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class JanjiTemuController extends Controller
{
    /**
     * Menampilkan antrean janji temu seluruh pasien dengan filter status (default menunggu).
     */
    public function index(Request $request): View
    {
        $allowedStatuses = [
            JanjiTemu::STATUS_MENUNGGU,
            JanjiTemu::STATUS_DIKONFIRMASI,
            JanjiTemu::STATUS_BATAL,
            JanjiTemu::STATUS_SELESAI,
        ];

        if ($request->has('status')) {
            $rawStatus = $request->string('status')->trim()->toString();
            $selectedStatus = match (true) {
                $rawStatus === '', $rawStatus === 'semua' => 'semua',
                in_array($rawStatus, $allowedStatuses, true) => $rawStatus,
                default => JanjiTemu::STATUS_MENUNGGU,
            };
        } else {
            $selectedStatus = JanjiTemu::STATUS_MENUNGGU;
        }

        $janjiTemuList = JanjiTemu::query()
            ->with(['pasien.user', 'dokter.user'])
            ->when(
                $selectedStatus !== 'semua',
                fn ($query) => $query->where('status', $selectedStatus),
            )
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('resepsionis.janji-temu.index', [
            'janjiTemuList' => $janjiTemuList,
            'selectedStatus' => $selectedStatus,
            'statusOptions' => [
                JanjiTemu::STATUS_MENUNGGU => 'Menunggu',
                JanjiTemu::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
                JanjiTemu::STATUS_BATAL => 'Batal',
                JanjiTemu::STATUS_SELESAI => 'Selesai',
            ],
        ]);
    }

    /**
     * Mengonfirmasi janji temu dari status menunggu menjadi dikonfirmasi.
     */
    public function konfirmasi(JanjiTemu $janjiTemu): RedirectResponse
    {
        try {
            $janjiTemu->konfirmasi();
        } catch (DomainException|InvalidArgumentException $e) {
            return redirect()
                ->route('resepsionis.janji-temu.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('resepsionis.janji-temu.index')
            ->with('status', 'Janji temu berhasil dikonfirmasi.');
    }

    /**
     * Membatalkan janji temu melalui method domain JanjiTemu::batalkan().
     */
    public function batal(JanjiTemu $janjiTemu): RedirectResponse
    {
        try {
            $janjiTemu->batalkan();
        } catch (DomainException|InvalidArgumentException $e) {
            return redirect()
                ->route('resepsionis.janji-temu.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('resepsionis.janji-temu.index')
            ->with('status', 'Janji temu berhasil dibatalkan.');
    }
}
