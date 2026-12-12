<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use App\Models\Pasien;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat berobat, status resep, dan tagihan pasien via Pasien::lihatRiwayat().
     */
    public function index(Request $request): View
    {
        $pasien = $this->resolvePasien($request);
        $riwayat = $pasien?->lihatRiwayat() ?? collect();

        $totalTagihanBelumLunas = $riwayat
            ->filter(fn (JanjiTemu $item): bool => $item->pembayaran?->status === Pembayaran::STATUS_BELUM_BAYAR)
            ->sum(fn (JanjiTemu $item): float => (float) ($item->pembayaran?->total ?? 0));

        $jumlahResep = $riwayat
            ->filter(fn (JanjiTemu $item): bool => $item->rekamMedis?->resep !== null)
            ->count();

        return view('pasien.riwayat.index', [
            'pasien' => $pasien,
            'riwayat' => $riwayat,
            'stats' => [
                'total_kunjungan' => $riwayat->count(),
                'kunjungan_selesai' => $riwayat->where('status', JanjiTemu::STATUS_SELESAI)->count(),
                'jumlah_resep' => $jumlahResep,
                'tagihan_belum_lunas' => $totalTagihanBelumLunas,
            ],
        ]);
    }

    /**
     * Menampilkan detail rekam medis, rincian resep obat, dan tagihan satu kunjungan.
     */
    public function show(Request $request, JanjiTemu $janjiTemu): View
    {
        $pasien = $this->resolvePasien($request);

        if ($pasien === null || $janjiTemu->pasien_id !== $pasien->id) {
            abort(403, 'Anda tidak memiliki akses ke data riwayat ini.');
        }

        $janjiTemu->load([
            'pasien.user',
            'dokter.user',
            'rekamMedis.resep.detailResep.obat',
            'pembayaran',
        ]);

        $calculator = new Pembayaran(['janji_temu_id' => $janjiTemu->id]);
        $calculator->setRelation('janjiTemu', $janjiTemu);
        $biayaObat = $calculator->hitungBiayaObat();

        $biayaKonsultasi = $janjiTemu->pembayaran !== null
            ? max(0.0, (float) $janjiTemu->pembayaran->total - $biayaObat)
            : 0.0;

        return view('pasien.riwayat.show', [
            'pasien' => $pasien,
            'janjiTemu' => $janjiTemu,
            'biayaObat' => $biayaObat,
            'biayaKonsultasi' => $biayaKonsultasi,
        ]);
    }

    /**
     * Menghasilkan dan mengunduh PDF resep obat untuk kunjungan milik pasien yang login.
     */
    public function cetakResep(Request $request, JanjiTemu $janjiTemu): Response|RedirectResponse
    {
        $pasien = $this->resolvePasien($request);

        if ($pasien === null || $janjiTemu->pasien_id !== $pasien->id) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak resep ini.');
        }

        $janjiTemu->load([
            'pasien.user',
            'dokter.user',
            'rekamMedis.resep.detailResep.obat',
        ]);

        $resep = $janjiTemu->rekamMedis?->resep;

        if ($resep === null || $resep->detailResep->isEmpty()) {
            return redirect()
                ->route('pasien.riwayat.show', $janjiTemu)
                ->with('error', 'Kunjungan ini belum memiliki resep obat untuk dicetak.');
        }

        $pdf = Pdf::loadView('pdf.resep', [
            'janjiTemu' => $janjiTemu,
            'pasien' => $pasien,
            'dokter' => $janjiTemu->dokter,
            'rekamMedis' => $janjiTemu->rekamMedis,
            'resep' => $resep,
            'dicetakPada' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = "resep-{$pasien->no_rekam_medis}-{$janjiTemu->id}.pdf";

        return $pdf->download($filename);
    }

    protected function resolvePasien(Request $request): ?Pasien
    {
        return $request->user()?->pasien;
    }
}
