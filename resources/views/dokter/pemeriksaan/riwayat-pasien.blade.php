@extends('layouts.app')

@section('title', 'Riwayat Berobat Pasien - Klinik Sehat Bersahaja')
@section('header', 'Riwayat Berobat Pasien')

@section('content')
<div class="max-w-5xl space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-emerald-800">Data Pasien</p>
            <h2 class="text-xl font-semibold text-slate-900 mt-0.5">{{ $pasien->user?->nama ?? '-' }}</h2>
            <p class="text-xs text-slate-500 mt-1">
                No. RM: <span class="font-mono font-semibold text-slate-700">{{ $pasien->no_rekam_medis }}</span>
                &middot; Tgl Lahir: {{ $pasien->tgl_lahir?->format('d M Y') ?? '-' }}
            </p>
        </div>
        <a href="{{ route('dokter.pemeriksaan.index') }}"
           class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition self-start sm:self-center">
            &larr; Kembali ke Antrean
        </a>
    </div>

    @forelse ($riwayat as $kunjungan)
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div>
                    <p class="text-sm font-semibold text-slate-900">
                        {{ $kunjungan->tanggal->format('d M Y') }} &middot; {{ substr($kunjungan->jam, 0, 5) }}
                    </p>
                    <p class="text-xs text-slate-500">Dokter: {{ $kunjungan->dokter?->user?->nama ?? '-' }} ({{ $kunjungan->dokter?->spesialis ?? '-' }})</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                    {{ ucfirst($kunjungan->status) }}
                </span>
            </div>

            <p class="text-sm text-slate-700"><span class="font-semibold text-slate-900">Keluhan:</span> {{ $kunjungan->keluhan }}</p>

            @if ($kunjungan->rekamMedis)
                <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-4 space-y-2 text-sm">
                    <p><span class="font-semibold text-slate-900">Diagnosa:</span> {{ $kunjungan->rekamMedis->diagnosa }}</p>
                    <p><span class="font-semibold text-slate-900">Tindakan:</span> {{ $kunjungan->rekamMedis->tindakan }}</p>
                    @if ($kunjungan->rekamMedis->catatan)
                        <p><span class="font-semibold text-slate-900">Catatan:</span> {{ $kunjungan->rekamMedis->catatan }}</p>
                    @endif

                    @if ($kunjungan->rekamMedis->resep && $kunjungan->rekamMedis->resep->detailResep->isNotEmpty())
                        <div class="pt-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800 mb-1">Resep Obat:</p>
                            <ul class="list-disc list-inside text-xs text-slate-700 space-y-0.5">
                                @foreach ($kunjungan->rekamMedis->resep->detailResep as $detail)
                                    <li>{{ $detail->obat?->nama ?? '-' }} ({{ $detail->dosis }}) &mdash; {{ $detail->jumlah }} {{ $detail->obat?->satuan ?? '' }} &middot; {{ $detail->aturan_pakai }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
            Pasien ini belum memiliki riwayat kunjungan.
        </div>
    @endforelse
</div>
@endsection
