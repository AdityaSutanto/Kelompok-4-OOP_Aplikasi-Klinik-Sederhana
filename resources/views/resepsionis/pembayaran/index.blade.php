@extends('layouts.app')

@section('title', 'Pembayaran - Klinik Sehat Bersahaja')
@section('header', 'Pembayaran & Kasir')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Manajemen Pembayaran Pasien</h2>
            <p class="text-sm text-slate-500 mt-0.5">Hitung tagihan biaya konsultasi + obat dan proses pelunasan kunjungan pasien.</p>
        </div>
        <a href="{{ route('resepsionis.pembayaran.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Buat Tagihan Baru</span>
        </a>
    </div>

    <!-- Summary KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Menunggu Tagihan</p>
            <p class="text-2xl font-semibold text-amber-700 tabular-nums mt-2">{{ $stats['menunggu_tagihan'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Kunjungan selesai belum ditagih</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Tagihan Belum Bayar</p>
            <p class="text-2xl font-semibold text-rose-700 tabular-nums mt-2">{{ $stats['belum_bayar'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Menunggu pelunasan</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Lunas Hari Ini</p>
            <p class="text-2xl font-semibold text-emerald-800 tabular-nums mt-2">{{ $stats['lunas_hari_ini'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Transaksi selesai</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Pendapatan Hari Ini</p>
            <p class="text-2xl font-semibold text-slate-900 tabular-nums mt-2">Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Total transaksi lunas</p>
        </div>
    </div>

    <!-- Kunjungan Selesai yang Belum Memiliki Tagihan -->
    @if ($janjiSiapBayar->isNotEmpty())
        <div class="bg-amber-50/70 rounded-2xl border border-amber-200/90 p-5 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-amber-950">Kunjungan Selesai Belum Dibuatkan Tagihan ({{ $janjiSiapBayar->count() }})</h3>
                    <p class="text-xs text-amber-800/85 mt-0.5">Klik &ldquo;Proses Tagihan&rdquo; untuk menghitung biaya konsultasi dan obat secara otomatis.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($janjiSiapBayar as $janji)
                    @php
                        $calc = (new \App\Models\Pembayaran())->setRelation('janjiTemu', $janji);
                        $biayaObatPreview = $calc->hitungBiayaObat();
                    @endphp
                    <div class="bg-white rounded-xl border border-amber-200/80 p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $janji->pasien?->user?->nama ?? '-' }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                <span class="font-mono">{{ $janji->pasien?->no_rekam_medis ?? '-' }}</span>
                                &middot; {{ $janji->tanggal->format('d/m/Y') }}
                            </p>
                            <p class="text-xs text-emerald-800 font-medium mt-1">
                                Obat: Rp {{ number_format($biayaObatPreview, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('resepsionis.pembayaran.create', ['janji_temu_id' => $janji->id]) }}"
                           class="shrink-0 rounded-lg bg-[#0B2B23] hover:bg-[#113D32] text-white text-xs font-medium px-3 py-2 transition">
                            Proses Tagihan
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Filter -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('resepsionis.pembayaran.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama pasien atau No. Rekam Medis..."
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
            <div class="sm:w-52">
                <select name="status"
                        class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    <option value="">Semua Status</option>
                    <option value="{{ \App\Models\Pembayaran::STATUS_BELUM_BAYAR }}" @selected($selectedStatus === \App\Models\Pembayaran::STATUS_BELUM_BAYAR)>Belum Bayar</option>
                    <option value="{{ \App\Models\Pembayaran::STATUS_LUNAS }}" @selected($selectedStatus === \App\Models\Pembayaran::STATUS_LUNAS)>Lunas</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $selectedStatus !== '')
                    <a href="{{ route('resepsionis.pembayaran.index') }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 text-sm transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Daftar Tagihan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pasien</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dokter &amp; Kunjungan</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode &amp; Tgl Bayar</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pembayaranList as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $item->janjiTemu?->pasien?->user?->nama ?? '-' }}</div>
                                <div class="text-xs font-mono text-slate-500 mt-0.5">{{ $item->janjiTemu?->pasien?->no_rekam_medis ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ $item->janjiTemu?->dokter?->user?->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item->janjiTemu?->tanggal?->format('d/m/Y') ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-900 tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) $item->total, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($item->status === \App\Models\Pembayaran::STATUS_LUNAS)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                        Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/80">
                                        Belum Bayar
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                                @if ($item->status === \App\Models\Pembayaran::STATUS_LUNAS)
                                    <div class="font-medium text-slate-800">{{ $item->metode ?? '-' }}</div>
                                    <div class="text-slate-500 mt-0.5">{{ $item->tgl_bayar?->format('d/m/Y') ?? '-' }}</div>
                                @else
                                    <span class="text-slate-400">Menunggu pembayaran</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                @if ($item->status === \App\Models\Pembayaran::STATUS_BELUM_BAYAR)
                                    <form method="POST" action="{{ route('resepsionis.pembayaran.bayar', $item) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="metode" required
                                                class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-emerald-700 outline-none">
                                            @foreach ($metodeList as $metodeOption)
                                                <option value="{{ $metodeOption }}">{{ $metodeOption }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                                class="rounded-lg bg-[#0B2B23] hover:bg-[#113D32] px-3 py-1.5 text-xs font-medium text-white transition cursor-pointer">
                                            Tandai Lunas
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-medium text-emerald-700">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada data tagihan pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pembayaranList->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $pembayaranList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
