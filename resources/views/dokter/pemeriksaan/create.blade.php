@extends('layouts.app')

@section('title', 'Input Rekam Medis & Resep - Klinik Sehat Bersahaja')
@section('header', 'Pemeriksaan Pasien')

@section('content')
<div class="max-w-4xl space-y-6">
    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Ringkasan Pasien -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-emerald-800">Informasi Janji Temu</p>
                <h2 class="text-lg font-semibold text-slate-900 mt-0.5">{{ $janjiTemu->pasien?->user?->nama ?? '-' }}</h2>
                <p class="text-xs text-slate-500 font-mono">{{ $janjiTemu->pasien?->no_rekam_medis ?? '-' }}</p>
            </div>
            <div class="text-sm text-slate-600 sm:text-right">
                <p class="font-medium text-slate-900">{{ $janjiTemu->tanggal->format('d M Y') }} &middot; {{ substr($janjiTemu->jam, 0, 5) }}</p>
                @if ($janjiTemu->pasien)
                    <a href="{{ route('dokter.pasien.riwayat', $janjiTemu->pasien) }}" class="text-xs text-emerald-700 hover:text-emerald-900 font-medium">
                        Lihat Riwayat Berobat Pasien &rarr;
                    </a>
                @endif
            </div>
        </div>
        <div class="mt-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Keluhan Pasien</p>
            <p class="text-sm text-slate-800 mt-1">{{ $janjiTemu->keluhan }}</p>
        </div>
    </div>

    <!-- Form Rekam Medis & Resep -->
    <form method="POST" action="{{ route('dokter.pemeriksaan.store', $janjiTemu) }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-4">
            <h3 class="text-base font-semibold text-slate-900 pb-3 border-b border-slate-100">1. Rekam Medis</h3>

            <div>
                <label for="diagnosa" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Diagnosa *</label>
                <textarea id="diagnosa" name="diagnosa" rows="3" required
                          placeholder="Tuliskan hasil diagnosa medis pasien..."
                          class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none">{{ old('diagnosa') }}</textarea>
            </div>

            <div>
                <label for="tindakan" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tindakan *</label>
                <textarea id="tindakan" name="tindakan" rows="3" required
                          placeholder="Tuliskan tindakan medis yang dilakukan..."
                          class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none">{{ old('tindakan') }}</textarea>
            </div>

            <div>
                <label for="catatan" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Catatan Tambahan (Opsional)</label>
                <textarea id="catatan" name="catatan" rows="2"
                          placeholder="Anjuran istirahat, kontrol ulang, atau catatan lainnya..."
                          class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">2. Resep Obat (Opsional)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Stok obat akan otomatis berkurang saat pemeriksaan disimpan.</p>
                </div>
                <button type="button" id="tambah-obat-btn"
                        class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition cursor-pointer">
                    + Tambah Baris Obat
                </button>
            </div>

            <div id="resep-items-container" class="space-y-3">
                @php
                    $oldItems = old('obat_items', [['obat_id' => '', 'dosis' => '', 'jumlah' => '', 'aturan_pakai' => '']]);
                @endphp

                @foreach ($oldItems as $index => $oldItem)
                    <div class="resep-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 items-end">
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Obat</label>
                            <select name="obat_items[{{ $index }}][obat_id]"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                                <option value="">-- Tanpa Obat / Pilih Obat --</option>
                                @foreach ($obatList as $obat)
                                    <option value="{{ $obat->id }}" @selected(($oldItem['obat_id'] ?? '') == $obat->id)>
                                        {{ $obat->nama }} (Stok: {{ $obat->stok }} {{ $obat->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Dosis</label>
                            <input type="text" name="obat_items[{{ $index }}][dosis]" value="{{ $oldItem['dosis'] ?? '' }}"
                                   placeholder="500mg"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Jumlah</label>
                            <input type="number" min="1" name="obat_items[{{ $index }}][jumlah]" value="{{ $oldItem['jumlah'] ?? '' }}"
                                   placeholder="10"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Aturan Pakai</label>
                            <input type="text" name="obat_items[{{ $index }}][aturan_pakai]" value="{{ $oldItem['aturan_pakai'] ?? '' }}"
                                   placeholder="3x1 sesudah makan"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                        </div>
                        <div class="sm:col-span-1 flex justify-end">
                            <button type="button" onclick="this.closest('.resep-row').remove()"
                                    class="px-2.5 py-2 rounded-lg text-xs font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('dokter.pemeriksaan.index') }}"
               class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition">
                Kembali
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white text-sm font-medium transition cursor-pointer shadow-sm">
                Simpan Pemeriksaan &amp; Selesaikan
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('tambah-obat-btn')?.addEventListener('click', function () {
        const container = document.getElementById('resep-items-container');
        const index = container.querySelectorAll('.resep-row').length;
        const template = `
            <div class="resep-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 items-end">
                <div class="sm:col-span-4">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Obat</label>
                    <select name="obat_items[${index}][obat_id]" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                        <option value="">-- Tanpa Obat / Pilih Obat --</option>
                        @foreach ($obatList as $obat)
                            <option value="{{ $obat->id }}">{{ $obat->nama }} (Stok: {{ $obat->stok }} {{ $obat->satuan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Dosis</label>
                    <input type="text" name="obat_items[${index}][dosis]" placeholder="500mg" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Jumlah</label>
                    <input type="number" min="1" name="obat_items[${index}][jumlah]" placeholder="10" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Aturan Pakai</label>
                    <input type="text" name="obat_items[${index}][aturan_pakai]" placeholder="3x1 sesudah makan" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-700">
                </div>
                <div class="sm:col-span-1 flex justify-end">
                    <button type="button" onclick="this.closest('.resep-row').remove()" class="px-2.5 py-2 rounded-lg text-xs font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">Hapus</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
    });
</script>
@endsection
