@extends('layouts.app')

@section('title', 'Kelola Janji Temu - Klinik Sehat Bersahaja')
@section('header', 'Kelola Janji Temu')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Antrean Janji Temu Pasien</h2>
            <p class="text-sm text-slate-500 mt-0.5">Verifikasi, konfirmasi, atau batalkan pendaftaran janji temu pasien.</p>
        </div>
    </div>

    <!-- Filter Status -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('resepsionis.janji-temu.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="sm:w-64">
                <select name="status"
                        class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    <option value="semua" @selected($selectedStatus === 'semua')>Semua Status</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Terapkan Filter
                </button>
                @if ($selectedStatus !== \App\Models\JanjiTemu::STATUS_MENUNGGU)
                    <a href="{{ route('resepsionis.janji-temu.index') }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 text-sm transition">
                        Default (Menunggu)
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pasien</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dokter</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jam</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Keluhan</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($janjiTemuList as $item)
                        @php
                            $statusBadge = match ($item->status) {
                                \App\Models\JanjiTemu::STATUS_MENUNGGU => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                \App\Models\JanjiTemu::STATUS_DIKONFIRMASI => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
                                \App\Models\JanjiTemu::STATUS_BATAL => 'bg-rose-50 text-rose-800 border-rose-200/80',
                                default => 'bg-sky-50 text-sky-800 border-sky-200/80',
                            };
                            $statusLabel = match ($item->status) {
                                \App\Models\JanjiTemu::STATUS_MENUNGGU => 'Menunggu',
                                \App\Models\JanjiTemu::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
                                \App\Models\JanjiTemu::STATUS_BATAL => 'Batal',
                                \App\Models\JanjiTemu::STATUS_SELESAI => 'Selesai',
                                default => ucfirst($item->status),
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $item->pasien?->user?->nama ?? '-' }}</div>
                                <div class="text-xs font-mono text-slate-500 mt-0.5">{{ $item->pasien?->no_rekam_medis ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $item->dokter?->user?->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item->dokter?->spesialis ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-slate-800">
                                {{ $item->tanggal?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-800">
                                {{ substr((string) $item->jam, 0, 5) }} WIB
                            </td>
                            <td class="px-6 py-4 text-slate-700 max-w-xs">
                                <p class="line-clamp-2">{{ $item->keluhan }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if ($item->status === \App\Models\JanjiTemu::STATUS_MENUNGGU)
                                        <form method="POST" action="{{ route('resepsionis.janji-temu.konfirmasi', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="rounded-lg bg-[#0B2B23] hover:bg-[#113D32] px-3 py-1.5 text-xs font-medium text-white transition cursor-pointer">
                                                Konfirmasi
                                            </button>
                                        </form>
                                    @endif

                                    @if (in_array($item->status, [\App\Models\JanjiTemu::STATUS_MENUNGGU, \App\Models\JanjiTemu::STATUS_DIKONFIRMASI], true))
                                        <form method="POST"
                                              action="{{ route('resepsionis.janji-temu.batal', $item) }}"
                                              data-confirm-title="Konfirmasi Pembatalan Janji Temu"
                                              data-confirm="Apakah Anda yakin ingin membatalkan janji temu milik pasien ini? Status janji temu akan diubah menjadi batal."
                                              data-confirm-button="Ya, Batalkan"
                                              data-confirm-pasien="{{ $item->pasien?->user?->nama ?? '-' }}"
                                              data-confirm-dokter="{{ $item->dokter?->user?->nama ?? '-' }}{{ $item->dokter?->spesialis ? ' (' . $item->dokter->spesialis . ')' : '' }}"
                                              data-confirm-tanggal="{{ $item->tanggal?->format('d/m/Y') ?? '-' }}"
                                              data-confirm-jam="{{ substr((string) $item->jam, 0, 5) }} WIB">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="confirm-trigger-btn rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 hover:-translate-y-0.5 hover:shadow-sm hover:shadow-rose-500/15 active:translate-y-0 active:scale-95 px-3 py-1.5 text-xs font-medium text-rose-700 transition-all duration-150 cursor-pointer">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                    @if (! in_array($item->status, [\App\Models\JanjiTemu::STATUS_MENUNGGU, \App\Models\JanjiTemu::STATUS_DIKONFIRMASI], true))
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">
                                Tidak ada antrean janji temu untuk filter status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($janjiTemuList->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $janjiTemuList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
