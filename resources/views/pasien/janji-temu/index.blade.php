@extends('layouts.app')

@section('title', 'Janji Temu Saya - Klinik Sehat Bersahaja')
@section('header', 'Janji Temu Saya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Daftar Janji Temu Saya</h2>
            <p class="text-sm text-slate-500 mt-0.5">Pantau status pendaftaran janji temu Anda bersama dokter klinik.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('pasien.jadwal') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                Lihat Jadwal Dokter
            </a>
            <a href="{{ route('pasien.janji-temu.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Buat Janji Temu</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dokter</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal &amp; Jam</th>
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
                            $bisaDibatalkan = in_array($item->status, [
                                \App\Models\JanjiTemu::STATUS_MENUNGGU,
                                \App\Models\JanjiTemu::STATUS_DIKONFIRMASI,
                            ], true);
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $item->dokter?->user?->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item->dokter?->spesialis ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-slate-900">{{ $item->tanggal?->format('d/m/Y') ?? '-' }}</div>
                                <div class="text-xs font-mono text-slate-500 mt-0.5">{{ substr((string) $item->jam, 0, 5) }} WIB</div>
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
                                @if ($bisaDibatalkan)
                                    <form method="POST"
                                          action="{{ route('pasien.janji-temu.batal', $item) }}"
                                          data-confirm-title="Konfirmasi Pembatalan Janji Temu"
                                          data-confirm="Apakah Anda yakin ingin membatalkan janji temu ini? Slot yang dibatalkan dapat digunakan kembali oleh pasien lain."
                                          data-confirm-button="Ya, Batalkan"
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
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada janji temu yang terdaftar. Silakan lihat jadwal dokter dan buat janji baru.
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
