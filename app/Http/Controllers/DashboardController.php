<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_pasien' => Pasien::count(),
            'total_dokter' => Dokter::count(),
            'janji_menunggu' => JanjiTemu::where('status', JanjiTemu::STATUS_MENUNGGU)->count(),
            'total_obat' => Obat::count(),
            'tagihan_belum_lunas' => Pembayaran::where('status', Pembayaran::STATUS_BELUM_BAYAR)->count(),
        ];

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
        ]);
    }
}
