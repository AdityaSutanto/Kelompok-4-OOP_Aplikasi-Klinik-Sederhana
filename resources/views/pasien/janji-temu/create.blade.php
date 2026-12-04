@extends('layouts.app')

@section('title', 'Buat Janji Temu - Klinik Sehat Bersahaja')
@section('header', 'Buat Janji Temu')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="mb-5">
            <a href="{{ route('pasien.janji-temu.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
                &larr; Kembali ke daftar janji temu
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <div class="pb-5 mb-6 border-b border-slate-100">
                <h2 class="text-lg font-semibold text-slate-900">Form Pendaftaran Janji Temu</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih dokter, tanggal kunjungan, dan jam yang sesuai dengan jadwal praktik dokter.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($dokters->isEmpty())
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                    Belum ada data dokter yang tersedia untuk pendaftaran janji temu.
                </div>
            @else
                <form method="POST" action="{{ route('pasien.janji-temu.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="dokter_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Dokter</label>
                        <select id="dokter_id" name="dokter_id" required
                                class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($dokters as $dokterOption)
                                <option value="{{ $dokterOption->id }}"
                                    @selected((int) old('dokter_id', $selectedDokterId) === $dokterOption->id)>
                                    {{ $dokterOption->ringkasanLabel() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Kunjungan</label>
                            <input id="tanggal" type="date" name="tanggal"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('tanggal', now()->toDateString()) }}" required
                                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                        </div>

                        <div>
                            <label for="jam" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jam Kunjungan</label>
                            <input id="jam" type="time" name="jam"
                                   value="{{ substr((string) old('jam', '09:00'), 0, 5) }}" required
                                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label for="keluhan" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Keluhan</label>
                        <textarea id="keluhan" name="keluhan" rows="4" required
                                  placeholder="Jelaskan keluhan atau gejala yang Anda alami..."
                                  class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">{{ old('keluhan') }}</textarea>
                    </div>

                    <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('pasien.janji-temu.index') }}"
                           class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-5 py-2.5 text-sm transition cursor-pointer shadow-xs">
                            Daftar Janji Temu
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Referensi Jadwal Dokter -->
    <div class="lg:pt-10">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-emerald-800">Panduan Jadwal</p>
                    <h3 class="text-base font-semibold text-slate-900 mt-0.5">Jadwal Praktik Dokter</h3>
                </div>
                <a href="{{ route('pasien.jadwal') }}" class="text-xs font-medium text-emerald-800 hover:text-emerald-950">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="mt-4 space-y-4 max-h-[28rem] overflow-y-auto pr-1">
                @forelse ($dokters as $dokterItem)
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5">
                        <p class="text-sm font-semibold text-slate-900">{{ $dokterItem->user?->nama ?? '-' }}</p>
                        <p class="text-xs text-teal-800 font-medium">{{ $dokterItem->spesialis }}</p>

                        @if ($dokterItem->jadwalDokter->isEmpty())
                            <p class="text-xs text-slate-400 mt-2">Belum ada jadwal praktik.</p>
                        @else
                            <ul class="mt-2.5 space-y-1.5 text-xs text-slate-700">
                                @foreach ($dokterItem->jadwalDokter as $jadwal)
                                    <li class="flex items-center justify-between gap-2">
                                        <span class="font-medium text-slate-800">{{ $jadwal->hari }}</span>
                                        <span class="font-mono text-slate-600">
                                            {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada dokter terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
