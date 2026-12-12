@extends('layouts.app')

@section('title', 'Kelola Dokter - Klinik Sehat Bersahaja')
@section('header', 'Kelola Dokter')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Daftar Tenaga Medis (Dokter)</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola profil dokter spesialis, nomor SIP, dan akun akses portal dokter.</p>
        </div>
        <a href="{{ route('admin.dokter.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Dokter</span>
        </a>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('admin.dokter.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama dokter, spesialis, email, atau nomor SIP..."
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.dokter.index') }}"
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
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">No. SIP</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jadwal</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($dokters as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $item->user?->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item->user?->email ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-teal-50 text-teal-800 border border-teal-200/80">
                                    {{ $item->spesialis }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-700">{{ $item->no_sip }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.jadwal-dokter.index', ['dokter_id' => $item->id]) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 hover:text-emerald-950">
                                    <span>{{ $item->jadwal_dokter_count }} jadwal</span>
                                    <span>&rarr;</span>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.jadwal-dokter.create', ['dokter_id' => $item->id]) }}"
                                       class="rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 text-xs font-medium text-emerald-800 transition">
                                        + Jadwal
                                    </a>
                                    <a href="{{ route('admin.dokter.edit', $item) }}"
                                       class="rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.dokter.destroy', $item) }}"
                                          data-confirm-title="Apakah Anda yakin ingin menghapus dokter ini?"
                                          data-confirm="Profil dokter {{ $item->user?->nama ?? '-' }} beserta seluruh jadwalnya akan dihapus. Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-button="Ya, Hapus"
                                          data-confirm-details="{{ json_encode([
                                              ['label' => 'Nama Dokter', 'value' => $item->user?->nama ?? '-'],
                                              ['label' => 'Spesialis', 'value' => $item->spesialis],
                                              ['label' => 'No. SIP', 'value' => $item->no_sip, 'mono' => true],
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
                                Belum ada data dokter terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($dokters->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $dokters->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
