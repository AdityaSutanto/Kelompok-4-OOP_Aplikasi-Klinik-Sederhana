@extends('layouts.app')

@section('title', 'Data Obat - Klinik Sehat Bersahaja')
@section('header', 'Data Obat')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Katalog Obat &amp; Farmasi</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Total <span class="font-semibold text-slate-700">{{ $totalObat }}</span> jenis obat
                @if ($stokMenipisCount > 0)
                    &bull; <span class="font-semibold text-amber-700">{{ $stokMenipisCount }} stok menipis (&le; 10)</span>
                @endif
            </p>
        </div>
        <a href="{{ route('admin.obat.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Obat</span>
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('admin.obat.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama obat atau satuan..."
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer px-1">
                <input type="checkbox" name="stok_rendah" value="1" @checked($lowStockOnly)
                       class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-700">
                <span>Stok menipis (&le; 10)</span>
            </label>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $lowStockOnly)
                    <a href="{{ route('admin.obat.index') }}"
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
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Obat</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Satuan</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Stok</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Harga Satuan</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($obats as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $item->nama }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->satuan }}</td>
                            <td class="px-6 py-4">
                                @if ($item->stok === 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/80">
                                        0 (Habis)
                                    </span>
                                @elseif ($item->stok <= 10)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200/80">
                                        {{ $item->stok }} (Menipis)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/80 tabular-nums">
                                        {{ $item->stok }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800 tabular-nums">
                                Rp {{ number_format((float) $item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.obat.edit', $item) }}"
                                       class="rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.obat.destroy', $item) }}"
                                          data-confirm-title="Apakah Anda yakin ingin menghapus obat ini?"
                                          data-confirm="Data obat {{ $item->nama }} akan dihapus dari katalog farmasi. Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-button="Ya, Hapus"
                                          data-confirm-details="{{ json_encode([
                                              ['label' => 'Nama Obat', 'value' => $item->nama],
                                              ['label' => 'Stok', 'value' => $item->stok . ' ' . $item->satuan, 'mono' => true],
                                              ['label' => 'Harga', 'value' => 'Rp ' . number_format((float) $item->harga, 0, ',', '.'), 'mono' => true],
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
                                Belum ada data obat di katalog farmasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($obats->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $obats->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
