@extends('layouts.app')

@section('title', 'Detail Riwayat Pemeriksaan - Klinik Sehat Bersahaja')
@section('header', 'Detail Riwayat & Tagihan')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('pasien.riwayat.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke riwayat berobat
        </a>

        @if ($janjiTemu->rekamMedis?->resep && $janjiTemu->rekamMedis->resep->detailResep->isNotEmpty())
            <a href="{{ route('pasien.riwayat.resep-pdf', $janjiTemu) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] px-4 py-2.5 text-xs font-medium text-white transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Cetak / Unduh Resep PDF</span>
            </a>
        @endif
    </div>

    <!-- Informasi Kunjungan & Rekam Medis -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-emerald-800">Kunjungan Medis</p>
                <h2 class="text-lg font-semibold text-slate-900 mt-0.5">{{ $janjiTemu->dokter?->user?->nama ?? '-' }}</h2>
                <p class="text-xs text-slate-500">{{ $janjiTemu->dokter?->spesialis ?? '-' }} &middot; SIP: {{ $janjiTemu->dokter?->no_sip ?? '-' }}</p>
            </div>
            <div class="sm:text-right text-sm">
                <p class="font-medium text-slate-900">{{ $janjiTemu->tanggal->format('d M Y') }} &middot; {{ substr((string) $janjiTemu->jam, 0, 5) }} WIB</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 mt-1">
                    {{ ucfirst($janjiTemu->status) }}
                </span>
            </div>
        </div>

        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Keluhan</dt>
                <dd class="text-slate-800 mt-1">{{ $janjiTemu->keluhan }}</dd>
            </div>

            @if ($janjiTemu->rekamMedis)
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Diagnosa</dt>
                    <dd class="text-slate-900 font-medium mt-1">{{ $janjiTemu->rekamMedis->diagnosa }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tindakan Medis</dt>
                    <dd class="text-slate-800 mt-1">{{ $janjiTemu->rekamMedis->tindakan }}</dd>
                </div>
                @if ($janjiTemu->rekamMedis->catatan)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Catatan Dokter</dt>
                        <dd class="text-slate-700 mt-1">{{ $janjiTemu->rekamMedis->catatan }}</dd>
                    </div>
                @endif
            @else
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-500">
                    Belum ada catatan rekam medis untuk kunjungan ini.
                </div>
            @endif
        </dl>
    </div>

    <!-- Resep Obat -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <h3 class="text-base font-semibold text-slate-900 pb-3 border-b border-slate-100">Resep Obat</h3>

        @if ($janjiTemu->rekamMedis?->resep && $janjiTemu->rekamMedis->resep->detailResep->isNotEmpty())
            <div class="overflow-x-auto mt-4">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Nama Obat</th>
                            <th class="px-4 py-3 font-semibold">Dosis</th>
                            <th class="px-4 py-3 font-semibold">Jumlah</th>
                            <th class="px-4 py-3 font-semibold">Aturan Pakai</th>
                            <th class="px-4 py-3 font-semibold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($janjiTemu->rekamMedis->resep->detailResep as $detail)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $detail->obat?->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $detail->dosis }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $detail->jumlah }} {{ $detail->obat?->satuan ?? '' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $detail->aturan_pakai }}</td>
                                <td class="px-4 py-3 text-right font-medium text-slate-900 tabular-nums">
                                    Rp {{ number_format($detail->subtotal(), 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-slate-500 mt-4">Tidak ada resep obat pada kunjungan ini.</p>
        @endif
    </div>

    <!-- Rincian Tagihan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-semibold text-slate-900">Informasi Tagihan &amp; Pembayaran</h3>
            @if ($janjiTemu->pembayaran)
                @if ($janjiTemu->pembayaran->status === \App\Models\Pembayaran::STATUS_LUNAS)
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                        Lunas
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/80">
                        Belum Bayar
                    </span>
                @endif
            @endif
        </div>

        @if ($janjiTemu->pembayaran)
            <dl class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Biaya Jasa Konsultasi</dt>
                    <dd class="font-medium text-slate-800 tabular-nums">Rp {{ number_format($biayaKonsultasi, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Total Biaya Obat</dt>
                    <dd class="font-medium text-slate-800 tabular-nums">Rp {{ number_format($biayaObat, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-4 pt-2.5 border-t border-slate-100 text-base">
                    <dt class="font-semibold text-slate-900">Total Tagihan</dt>
                    <dd class="font-semibold text-emerald-900 tabular-nums">Rp {{ number_format((float) $janjiTemu->pembayaran->total, 0, ',', '.') }}</dd>
                </div>
                @if ($janjiTemu->pembayaran->status === \App\Models\Pembayaran::STATUS_LUNAS)
                    <div class="flex justify-between gap-4 pt-2 text-xs text-slate-500">
                        <dt>Metode Pembayaran</dt>
                        <dd>{{ $janjiTemu->pembayaran->metode ?? '-' }} ({{ $janjiTemu->pembayaran->tgl_bayar?->format('d M Y') ?? '-' }})</dd>
                    </div>
                @endif
            </dl>
        @else
            <p class="text-sm text-slate-500 mt-4">Tagihan pembayaran belum diterbitkan oleh resepsionis.</p>
        @endif
    </div>
</div>
@endsection
