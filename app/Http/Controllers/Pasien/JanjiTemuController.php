<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pasien\StoreJanjiTemuRequest;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\JanjiTemu;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class JanjiTemuController extends Controller
{
    /**
     * Menampilkan daftar jadwal praktik dokter untuk pasien.
     */
    public function jadwal(Request $request): View
    {
        $dokterId = $request->integer('dokter_id');
        $hari = $request->string('hari')->trim()->toString();

        $jadwals = JadwalDokter::query()
            ->with('dokter.user')
            ->when($dokterId > 0, fn ($query) => $query->where('dokter_id', $dokterId))
            ->when(in_array($hari, JadwalDokter::HARI_LIST, true), fn ($query) => $query->where('hari', $hari))
            ->orderBy('dokter_id')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(12)
            ->withQueryString();

        $dokters = Dokter::with('user')
            ->get()
            ->sortBy(fn (Dokter $dokter): string => $dokter->user?->nama ?? '')
            ->values();

        return view('pasien.jadwal', [
            'jadwals' => $jadwals,
            'dokters' => $dokters,
            'hariList' => JadwalDokter::HARI_LIST,
            'selectedDokterId' => $dokterId,
            'selectedHari' => $hari,
        ]);
    }

    /**
     * Menampilkan daftar janji temu milik pasien yang sedang login.
     */
    public function index(Request $request): View
    {
        $pasien = $request->user()->pasien;

        $janjiTemuList = JanjiTemu::query()
            ->with('dokter.user')
            ->when(
                $pasien !== null,
                fn ($query) => $query->where('pasien_id', $pasien->id),
                fn ($query) => $query->whereRaw('1 = 0'),
            )
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pasien.janji-temu.index', [
            'janjiTemuList' => $janjiTemuList,
            'pasien' => $pasien,
        ]);
    }

    /**
     * Menampilkan form pendaftaran janji temu baru.
     */
    public function create(Request $request): View
    {
        $dokters = Dokter::with([
            'user',
            'jadwalDokter' => fn ($query) => $query->orderBy('hari')->orderBy('jam_mulai'),
        ])
            ->get()
            ->sortBy(fn (Dokter $dokter): string => $dokter->user?->nama ?? '')
            ->values();

        return view('pasien.janji-temu.create', [
            'dokters' => $dokters,
            'selectedDokterId' => $request->integer('dokter_id'),
        ]);
    }

    /**
     * Memvalidasi input dan mendaftarkan janji temu melalui method domain Pasien::daftarJanji().
     */
    public function store(StoreJanjiTemuRequest $request): RedirectResponse
    {
        $pasien = $request->user()->pasien;

        if (! $pasien) {
            return back()
                ->withInput()
                ->with('error', 'Profil pasien tidak ditemukan. Silakan hubungi resepsionis.');
        }

        $validated = $request->validated();

        try {
            $pasien->daftarJanji(
                (int) $validated['dokter_id'],
                $validated['tanggal'],
                $validated['jam'],
                $validated['keluhan'],
            );
        } catch (InvalidArgumentException|DomainException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pasien.janji-temu.index')
            ->with('status', 'Janji temu berhasil didaftarkan dan menunggu konfirmasi resepsionis.');
    }

    /**
     * Membatalkan janji temu milik pasien yang sedang login.
     */
    public function batal(Request $request, JanjiTemu $janjiTemu): RedirectResponse
    {
        $pasien = $request->user()->pasien;

        if (! $pasien || $janjiTemu->pasien_id !== $pasien->id) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan janji temu ini.');
        }

        if (! in_array($janjiTemu->status, [JanjiTemu::STATUS_MENUNGGU, JanjiTemu::STATUS_DIKONFIRMASI], true)) {
            return back()->with('error', 'Hanya janji temu berstatus menunggu atau dikonfirmasi yang dapat dibatalkan.');
        }

        try {
            $janjiTemu->batalkan();
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pasien.janji-temu.index')
            ->with('status', 'Janji temu berhasil dibatalkan.');
    }
}
