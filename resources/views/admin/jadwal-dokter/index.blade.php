@extends('layouts.app')

@section('title', 'Jadwal Dokter - Klinik Sehat Bersahaja')
@section('header', 'Jadwal Dokter')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Jadwal Praktik Dokter</h2>
            <p class="text-sm text-slate-500 mt-0.5">Atur hari dan jam praktik tiap dokter sebagai acuan pendaftaran janji temu.</p>
        </div>
        <a href="{{ route('admin.jadwal-dokter.create', $selectedDokterId > 0 ? ['dokter_id' => $selectedDokterId] : []) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Jadwal</span>
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('admin.jadwal-dokter.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <select name="dokter_id"
                        class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    <option value="">Semua Dokter</option>
                    @foreach ($dokters as $dokterOption)
                        <option value="{{ $dokterOption->id }}" @selected($selectedDokterId === $dokterOption->id)>
                            {{ $dokterOption->ringkasanLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:w-48">
                <select name="hari"
                        class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    <option value="">Semua Hari</option>
                    @foreach ($hariList as $hariOption)
                        <option value="{{ $hariOption }}" @selected($selectedHari === $hariOption)>{{ $hariOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Filter
                </button>
                @if ($selectedDokterId > 0 || $selectedHari !== '')
                    <a href="{{ route('admin.jadwal-dokter.index') }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 text-sm transition">
                        Reset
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
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dokter</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Spesialis</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Hari</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jam Praktik</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($jadwals as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $item->dokter?->user?->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->dokter?->spesialis ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                    {{ $item->hari }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-800">
                                {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }} WIB
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.jadwal-dokter.edit', $item) }}"
                                       class="rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.jadwal-dokter.destroy', $item) }}"
                                          data-confirm-title="Apakah Anda yakin ingin menghapus jadwal praktik ini?"
                                          data-confirm="Jadwal praktik hari {{ $item->hari }} untuk {{ $item->dokter?->user?->nama ?? '-' }} akan dihapus. Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-button="Ya, Hapus"
                                          data-confirm-details="{{ json_encode([
                                              ['label' => 'Dokter', 'value' => $item->dokter?->user?->nama ?? '-'],
                                              ['label' => 'Hari', 'value' => $item->hari],
                                              ['label' => 'Jam Praktik', 'value' => substr($item->jam_mulai, 0, 5) . ' - ' . substr($item->jam_selesai, 0, 5) . ' WIB', 'mono' => true],
                                          ]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="confirm-trigger-btn rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 hover:-translate-y-0.5 hover:shadow-sm hover:shadow-rose-500/15 active:translate-y-0 active:scale-95 px-3 py-1.5 text-xs font-medium text-rose-700 transition-all duration-150 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada jadwal praktik dokter yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jadwals->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $jadwals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
