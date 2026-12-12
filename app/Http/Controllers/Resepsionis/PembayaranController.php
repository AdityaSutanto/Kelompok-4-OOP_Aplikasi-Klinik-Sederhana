<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use App\Models\Pembayaran;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar tagihan pembayaran dan kunjungan selesai yang menunggu pembuatan tagihan.
     */
    public function index(Request $request): View
    {
        $selectedStatus = $request->string('status')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $allowedStatuses = [
            Pembayaran::STATUS_BELUM_BAYAR,
            Pembayaran::STATUS_LUNAS,
        ];

        $pembayaranList = Pembayaran::query()
            ->with(['janjiTemu.pasien.user', 'janjiTemu.dokter.user', 'janjiTemu.rekamMedis.resep.detailResep.obat'])
            ->when(
                in_array($selectedStatus, $allowedStatuses, true),
                fn ($query) => $query->where('status', $selectedStatus),
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('janjiTemu.pasien', function ($pasienQuery) use ($search): void {
                    $pasienQuery->where('no_rekam_medis', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('nama', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $janjiSiapBayar = JanjiTemu::query()
            ->with(['pasien.user', 'dokter.user', 'rekamMedis.resep.detailResep.obat'])
            ->where('status', JanjiTemu::STATUS_SELESAI)
            ->doesntHave('pembayaran')
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->get();

        return view('resepsionis.pembayaran.index', [
            'pembayaranList' => $pembayaranList,
            'janjiSiapBayar' => $janjiSiapBayar,
            'selectedStatus' => $selectedStatus,
            'search' => $search,
            'metodeList' => Pembayaran::METODE_LIST,
            'stats' => [
                'menunggu_tagihan' => $janjiSiapBayar->count(),
                'belum_bayar' => Pembayaran::where('status', Pembayaran::STATUS_BELUM_BAYAR)->count(),
                'lunas_hari_ini' => Pembayaran::where('status', Pembayaran::STATUS_LUNAS)
                    ->whereDate('tgl_bayar', now()->toDateString())
                    ->count(),
                'pendapatan_hari_ini' => (float) Pembayaran::where('status', Pembayaran::STATUS_LUNAS)
                    ->whereDate('tgl_bayar', now()->toDateString())
                    ->sum('total'),
            ],
        ]);
    }

    /**
     * Menampilkan form perhitungan tagihan untuk kunjungan yang sudah selesai diperiksa dokter.
     */
    public function create(Request $request): View
    {
        $selectedJanjiId = $request->integer('janji_temu_id');

        $janjiSiapBayar = JanjiTemu::query()
            ->with(['pasien.user', 'dokter.user', 'rekamMedis.resep.detailResep.obat'])
            ->where('status', JanjiTemu::STATUS_SELESAI)
            ->doesntHave('pembayaran')
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->get();

        $rincianJanji = [];
        foreach ($janjiSiapBayar as $janji) {
            $calculator = new Pembayaran(['janji_temu_id' => $janji->id]);
            $calculator->setRelation('janjiTemu', $janji);

            $details = [];
            foreach ($janji->rekamMedis?->resep?->detailResep ?? collect() as $detail) {
                $details[] = [
                    'nama' => $detail->obat?->nama ?? '-',
                    'jumlah' => $detail->jumlah,
                    'satuan' => $detail->obat?->satuan ?? '',
                    'harga' => (float) ($detail->obat?->harga ?? 0),
                    'subtotal' => $detail->subtotal(),
                ];
            }

            $rincianJanji[$janji->id] = [
                'biaya_obat' => $calculator->hitungBiayaObat(),
                'items' => $details,
            ];
        }

        return view('resepsionis.pembayaran.create', [
            'janjiSiapBayar' => $janjiSiapBayar,
            'selectedJanjiId' => $selectedJanjiId,
            'rincianJanji' => $rincianJanji,
            'metodeList' => Pembayaran::METODE_LIST,
        ]);
    }

    /**
     * Menghitung total biaya konsultasi + obat via Pembayaran::hitungTotal() dan menyimpan tagihan.
     */
    public function store(Request $request): RedirectResponse
    {
        $bayarLangsung = $request->boolean('bayar_langsung');

        $validated = $request->validate([
            'janji_temu_id' => ['required', 'integer', 'exists:janji_temu,id', 'unique:pembayaran,janji_temu_id'],
            'biaya_konsultasi' => ['required', 'numeric', 'min:0'],
            'bayar_langsung' => ['nullable', 'boolean'],
            'metode' => [
                Rule::requiredIf($bayarLangsung),
                'nullable',
                'string',
                Rule::in(Pembayaran::METODE_LIST),
            ],
            'tgl_bayar' => ['nullable', 'date'],
        ]);

        $janjiTemu = JanjiTemu::query()
            ->with(['pasien.user', 'rekamMedis.resep.detailResep.obat'])
            ->findOrFail((int) $validated['janji_temu_id']);

        if ($janjiTemu->status !== JanjiTemu::STATUS_SELESAI) {
            return back()
                ->withInput()
                ->with('error', 'Tagihan hanya dapat dibuat untuk janji temu yang sudah selesai diperiksa dokter.');
        }

        try {
            $pembayaran = DB::transaction(function () use ($janjiTemu, $validated, $bayarLangsung): Pembayaran {
                $pembayaran = new Pembayaran([
                    'janji_temu_id' => $janjiTemu->id,
                    'status' => Pembayaran::STATUS_BELUM_BAYAR,
                ]);
                $pembayaran->setRelation('janjiTemu', $janjiTemu);

                $totalTagihan = $pembayaran->hitungTotal((float) $validated['biaya_konsultasi']);
                $pembayaran->total = $totalTagihan;
                $pembayaran->save();

                if ($bayarLangsung && ! empty($validated['metode'])) {
                    $pembayaran->bayar(
                        (string) $validated['metode'],
                        $validated['tgl_bayar'] ?? now()->toDateString(),
                    );
                }

                return $pembayaran;
            });
        } catch (DomainException|Throwable $exception) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memproses tagihan pembayaran: '.$exception->getMessage());
        }

        $pesan = $pembayaran->status === Pembayaran::STATUS_LUNAS
            ? "Tagihan untuk {$janjiTemu->pasien?->user?->nama} sebesar Rp".number_format((float) $pembayaran->total, 0, ',', '.').' berhasil dicatat dan dilunasi.'
            : "Tagihan untuk {$janjiTemu->pasien?->user?->nama} sebesar Rp".number_format((float) $pembayaran->total, 0, ',', '.').' berhasil dibuat.';

        return redirect()
            ->route('resepsionis.pembayaran.index')
            ->with('status', $pesan);
    }

    /**
     * Memproses pelunasan tagihan menggunakan method OOP Pembayaran::bayar().
     */
    public function bayar(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'metode' => ['required', 'string', Rule::in(Pembayaran::METODE_LIST)],
            'tgl_bayar' => ['nullable', 'date'],
        ]);

        try {
            $pembayaran->bayar(
                (string) $validated['metode'],
                $validated['tgl_bayar'] ?? now()->toDateString(),
            );
        } catch (DomainException|Throwable $exception) {
            return redirect()
                ->route('resepsionis.pembayaran.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('resepsionis.pembayaran.index')
            ->with('status', "Pembayaran #{$pembayaran->id} berhasil dilunasi via {$validated['metode']}.");
    }
}
