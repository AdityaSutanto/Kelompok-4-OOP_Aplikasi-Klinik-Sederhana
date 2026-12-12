@extends('layouts.app')

@section('title', 'Detail Pemeriksaan - Klinik Sehat Bersahaja')
@section('header', 'Detail Rekam Medis & Resep')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-emerald-800">Pasien</p>
                <h2 class="text-lg font-semibold text-slate-900 mt-0.5">{{ $janjiTemu->pasien?->user?->nama ?? '-' }}</h2>
                <p class="text-xs text-slate-500 font-mono">{{ $janjiTemu->pasien?->no_rekam_medis ?? '-' }}</p>
            </div>
            <div class="text-sm sm:text-right">
                <p class="font-medium text-slate-900">{{ $janjiTemu->tanggal->format('d M Y') }} &middot; {{ substr($janjiTemu->jam, 0, 5) }}</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200 mt-1">
                    {{ ucfirst($janjiTemu->status) }}
                </span>
            </div>
        </div>

        <dl class="mt-5 space-y-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Keluhan Awal</dt>
                <dd class="text-slate-800 mt-1">{{ $janjiTemu->keluhan }}</dd>
            </div>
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
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Catatan</dt>
                    <dd class="text-slate-700 mt-1">{{ $janjiTemu->rekamMedis->catatan }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <h3 class="text-base font-semibold text-slate-900 pb-3 border-b border-slate-100">Resep Obat</h3>

        @if ($janjiTemu->rekamMedis->resep && $janjiTemu->rekamMedis->resep->detailResep->isNotEmpty())
            <div class="overflow-x-auto mt-4">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Nama Obat</th>
                            <th class="px-4 py-3 font-semibold">Dosis</th>
                            <th class="px-4 py-3 font-semibold">Jumlah</th>
                            <th class="px-4 py-3 font-semibold">Aturan Pakai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($janjiTemu->rekamMedis->resep->detailResep as $detail)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $detail->obat?->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $detail->dosis }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $detail->jumlah }} {{ $detail->obat?->satuan ?? '' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $detail->aturan_pakai }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-slate-500 mt-4">Tidak ada resep obat pada pemeriksaan ini.</p>
        @endif
    </div>

    <div class="flex items-center justify-between">
        <a href="{{ route('dokter.pemeriksaan.index') }}"
           class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition">
            &larr; Kembali ke Antrean
        </a>
        @if ($janjiTemu->pasien)
            <a href="{{ route('dokter.pasien.riwayat', $janjiTemu->pasien) }}"
               class="px-5 py-2.5 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-sm font-medium text-white transition">
                Lihat Semua Riwayat Pasien
            </a>
        @endif
    </div>
</div>
@endsection
