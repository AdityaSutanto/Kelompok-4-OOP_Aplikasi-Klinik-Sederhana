<?php

namespace App\Http\Controllers\Dokter;

use App\Contracts\PemeriksaanServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dokter\StorePemeriksaanRequest;
use App\Models\Dokter;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\Pasien;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class PemeriksaanController extends Controller
{
    public function __construct(
        private readonly PemeriksaanServiceInterface $pemeriksaanService,
    ) {}

    /**
     * Menampilkan jadwal praktik dan daftar antrean janji temu dokter yang login.
     */
    public function index(Request $request): View
    {
        $dokter = $this->resolveDokter($request);
        $status = $request->string('status')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $jadwals = $dokter?->lihatJadwal() ?? collect();

        $janjiTemuList = JanjiTemu::query()
            ->with(['pasien.user', 'rekamMedis.resep'])
            ->when(
                $dokter !== null,
                fn ($query) => $query->where('dokter_id', $dokter->id),
                fn ($query) => $query->whereRaw('1 = 0'),
            )
            ->when(
                in_array($status, [
                    JanjiTemu::STATUS_MENUNGGU,
                    JanjiTemu::STATUS_DIKONFIRMASI,
                    JanjiTemu::STATUS_SELESAI,
                    JanjiTemu::STATUS_BATAL,
                ], true),
                fn ($query) => $query->where('status', $status),
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('pasien', function ($pasienQuery) use ($search): void {
                    $pasienQuery->where('no_rekam_medis', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal')
            ->orderBy('jam')
            ->paginate(10)
            ->withQueryString();

        return view('dokter.pemeriksaan.index', [
            'dokter' => $dokter,
            'jadwals' => $jadwals,
            'janjiTemuList' => $janjiTemuList,
            'selectedStatus' => $status,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan form input rekam medis dan resep obat untuk janji temu terkonfirmasi.
     */
    public function create(Request $request, JanjiTemu $janjiTemu): View|RedirectResponse
    {
        $dokter = $this->resolveDokter($request);

        if ($dokter === null) {
            return redirect()->route('dokter.pemeriksaan.index')->with('error', 'Profil dokter tidak ditemukan.');
        }

        try {
            $this->pemeriksaanService->validasiUntukPemeriksaan($dokter, $janjiTemu);
        } catch (DomainException $exception) {
            if ($janjiTemu->dokter_id !== $dokter->id) {
                abort(403, $exception->getMessage());
            }

            return redirect()->route('dokter.pemeriksaan.index')->with('error', $exception->getMessage());
        }

        $janjiTemu->load(['pasien.user', 'dokter.user']);
        $obatList = Obat::query()->where('stok', '>', 0)->orderBy('nama')->get();

        return view('dokter.pemeriksaan.create', [
            'janjiTemu' => $janjiTemu,
            'obatList' => $obatList,
        ]);
    }

    /**
     * Menyimpan hasil pemeriksaan (rekam medis + resep obat + pengurangan stok).
     */
    public function store(StorePemeriksaanRequest $request, JanjiTemu $janjiTemu): RedirectResponse
    {
        $dokter = $this->resolveDokter($request);

        if ($dokter === null) {
            return redirect()->route('dokter.pemeriksaan.index')->with('error', 'Profil dokter tidak ditemukan.');
        }

        try {
            $this->pemeriksaanService->simpanPemeriksaan($dokter, $janjiTemu, $request->validated());
        } catch (DomainException $exception) {
            if ($janjiTemu->dokter_id !== $dokter->id) {
                abort(403, $exception->getMessage());
            }

            return redirect()->route('dokter.pemeriksaan.index')->with('error', $exception->getMessage());
        } catch (InvalidArgumentException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('dokter.pemeriksaan.show', $janjiTemu)
            ->with('status', 'Rekam medis dan resep obat berhasil disimpan.');
    }

    /**
     * Menampilkan detail rekam medis dan resep obat dari janji temu yang sudah selesai.
     */
    public function show(Request $request, JanjiTemu $janjiTemu): View|RedirectResponse
    {
        $dokter = $this->resolveDokter($request);

        if ($dokter === null || $janjiTemu->dokter_id !== $dokter->id) {
            abort(403, 'Anda tidak memiliki akses ke data pemeriksaan ini.');
        }

        $janjiTemu->load(['pasien.user', 'dokter.user', 'rekamMedis.resep.detailResep.obat']);

        if ($janjiTemu->rekamMedis === null) {
            return redirect()->route('dokter.pemeriksaan.index')->with('error', 'Janji temu ini belum memiliki rekam medis.');
        }

        return view('dokter.pemeriksaan.show', [
            'janjiTemu' => $janjiTemu,
        ]);
    }

    /**
     * Menampilkan riwayat berobat lengkap milik seorang pasien.
     */
    public function riwayatPasien(Request $request, Pasien $pasien): View
    {
        $pasien->load('user');
        $riwayat = $pasien->lihatRiwayat();

        return view('dokter.pemeriksaan.riwayat-pasien', [
            'pasien' => $pasien,
            'riwayat' => $riwayat,
        ]);
    }

    protected function resolveDokter(Request $request): ?Dokter
    {
        return $request->user()?->dokter;
    }
}
