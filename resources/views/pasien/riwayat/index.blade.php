@extends('layouts.app')

@section('title', 'Riwayat & Tagihan - Klinik Sehat Bersahaja')
@section('header', 'Riwayat Berobat & Tagihan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Riwayat Pemeriksaan &amp; Pembayaran</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau hasil diagnosa dokter, resep obat, status tagihan, dan unduh resep dalam format PDF.
            </p>
        </div>
        @if ($pasien)
            <div class="rounded-xl bg-white border border-slate-200/80 px-4 py-2.5 text-xs shadow-xs">
                <span class="text-slate-500">No. Rekam Medis:</span>
                <span class="font-mono font-semibold text-emerald-900 ml-1">{{ $pasien->no_rekam_medis }}</span>
            </div>
        @endif
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Total Kunjungan</p>
            <p class="text-2xl font-semibold text-slate-900 tabular-nums mt-2">{{ $stats['total_kunjungan'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Riwayat janji temu</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Pemeriksaan Selesai</p>
            <p class="text-2xl font-semibold text-emerald-800 tabular-nums mt-2">{{ $stats['kunjungan_selesai'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Memiliki rekam medis</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Resep Diterbitkan</p>
            <p class="text-2xl font-semibold text-sky-700 tabular-nums mt-2">{{ $stats['jumlah_resep'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Siap diunduh PDF</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Tagihan Belum Lunas</p>
            <p class="text-2xl font-semibold text-rose-700 tabular-nums mt-2">Rp {{ number_format($stats['tagihan_belum_lunas'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Selesaikan di kasir klinik</p>
        </div>
    </div>

    <!-- Riwayat List -->
    <div class="space-y-4">
        @forelse ($riwayat as $kunjungan)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            {{ $kunjungan->tanggal->format('d M Y') }} &middot; {{ substr((string) $kunjungan->jam, 0, 5) }} WIB
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Dokter: <span class="font-medium text-slate-700">{{ $kunjungan->dokter?->user?->nama ?? '-' }}</span>
                            ({{ $kunjungan->dokter?->spesialis ?? '-' }})
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                            Status: {{ ucfirst($kunjungan->status) }}
                        </span>
                        @if ($kunjungan->pembayaran)
                            @if ($kunjungan->pembayaran->status === \App\Models\Pembayaran::STATUS_LUNAS)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                    Lunas &middot; Rp {{ number_format((float) $kunjungan->pembayaran->total, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/80">
                                    Belum Bayar &middot; Rp {{ number_format((float) $kunjungan->pembayaran->total, 0, ',', '.') }}
                                </span>
                            @endif
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Keluhan</p>
                        <p class="text-slate-800 mt-1">{{ $kunjungan->keluhan }}</p>
                    </div>
                    @if ($kunjungan->rekamMedis)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Diagnosa &amp; Tindakan</p>
                            <p class="font-medium text-slate-900 mt-1">{{ $kunjungan->rekamMedis->diagnosa }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $kunjungan->rekamMedis->tindakan }}</p>
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                    <a href="{{ route('pasien.riwayat.show', $kunjungan) }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-medium text-slate-700 transition">
                        Lihat Detail
                    </a>
                    @if ($kunjungan->rekamMedis?->resep && $kunjungan->rekamMedis->resep->detailResep->isNotEmpty())
                        <a href="{{ route('pasien.riwayat.resep-pdf', $kunjungan) }}"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] px-4 py-2 text-xs font-medium text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh Resep PDF</span>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200/80 p-10 text-center text-sm text-slate-500">
                Belum ada riwayat pemeriksaan atau janji temu.
            </div>
        @endforelse
    </div>
</div>
@endsection
