<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan operasional klinik (kunjungan, pendapatan, dan stok farmasi).
     */
    public function index(Request $request): View
    {
        [$tanggalMulai, $tanggalSelesai] = $this->resolveDateRange($request);

        return view('admin.laporan.index', $this->buildLaporanData($tanggalMulai, $tanggalSelesai));
    }

    /**
     * Mengunduh laporan operasional klinik dalam format PDF.
     */
    public function cetakPdf(Request $request): Response
    {
        [$tanggalMulai, $tanggalSelesai] = $this->resolveDateRange($request);
        $data = $this->buildLaporanData($tanggalMulai, $tanggalSelesai);

        $pdf = Pdf::loadView('pdf.laporan', $data)->setPaper('a4', 'portrait');

        return $pdf->download("laporan-klinik-{$tanggalMulai}-sd-{$tanggalSelesai}.pdf");
    }

    /**
     * Memvalidasi dan menormalisasi rentang tanggal filter laporan.
     *
     * @return array{0: string, 1: string}
     */
    protected function resolveDateRange(Request $request): array
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? now()->startOfMonth()->toDateString();
        $tanggalSelesai = $validated['tanggal_selesai'] ?? now()->toDateString();

        if ($tanggalMulai > $tanggalSelesai) {
            [$tanggalMulai, $tanggalSelesai] = [$tanggalSelesai, $tanggalMulai];
        }

        return [$tanggalMulai, $tanggalSelesai];
    }

    /**
     * Menghimpun data rekap kunjungan, pembayaran, dan stok obat untuk tampilan web maupun PDF.
     *
     * @return array<string, mixed>
     */
    protected function buildLaporanData(string $tanggalMulai, string $tanggalSelesai): array
    {
        $kunjunganList = JanjiTemu::query()
            ->with(['pasien.user', 'dokter.user', 'pembayaran'])
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalSelesai)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->get();

        $pembayaranLunasList = Pembayaran::query()
            ->with(['janjiTemu.pasien.user', 'janjiTemu.dokter.user'])
            ->where('status', Pembayaran::STATUS_LUNAS)
            ->whereDate('tgl_bayar', '>=', $tanggalMulai)
            ->whereDate('tgl_bayar', '<=', $tanggalSelesai)
            ->orderByDesc('tgl_bayar')
            ->orderByDesc('id')
            ->get();

        $tagihanBelumLunas = Pembayaran::query()
            ->where('status', Pembayaran::STATUS_BELUM_BAYAR)
            ->sum('total');

        $obatList = Obat::query()
            ->orderBy('stok')
            ->orderBy('nama')
            ->get();

        return [
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'kunjunganList' => $kunjunganList,
            'pembayaranLunasList' => $pembayaranLunasList,
            'obatList' => $obatList,
            'ringkasan' => [
                'total_kunjungan' => $kunjunganList->count(),
                'kunjungan_selesai' => $kunjunganList->where('status', JanjiTemu::STATUS_SELESAI)->count(),
                'kunjungan_batal' => $kunjunganList->where('status', JanjiTemu::STATUS_BATAL)->count(),
                'total_transaksi_lunas' => $pembayaranLunasList->count(),
                'total_pendapatan' => (float) $pembayaranLunasList->sum('total'),
                'piutang_belum_lunas' => (float) $tagihanBelumLunas,
                'total_jenis_obat' => $obatList->count(),
                'obat_stok_menipis' => $obatList->where('stok', '<=', 10)->count(),
            ],
            'dicetakPada' => now(),
        ];
    }
}
