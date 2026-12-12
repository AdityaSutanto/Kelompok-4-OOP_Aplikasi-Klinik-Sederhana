@extends('layouts.app')

@section('title', 'Laporan Klinik - Klinik Sehat Bersahaja')
@section('header', 'Laporan Klinik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Laporan Operasional &amp; Keuangan</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Rekap kunjungan pasien, pendapatan lunas, dan status stok farmasi periode
                <span class="font-medium text-slate-700">{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}</span>
                s/d
                <span class="font-medium text-slate-700">{{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}</span>.
            </p>
        </div>

        <a href="{{ route('admin.laporan.pdf', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Unduh Laporan PDF</span>
        </a>
    </div>

    <!-- Filter Periode -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div class="sm:w-52">
                <label for="tanggal_mulai" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Dari Tanggal</label>
                <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 outline-none transition">
            </div>
            <div class="sm:w-52">
                <label for="tanggal_selesai" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Sampai Tanggal</label>
                <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}"
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 outline-none transition">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Terapkan Periode
                </button>
                <a href="{{ route('admin.laporan.index') }}"
                   class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 text-sm transition">
                    Bulan Ini
                </a>
            </div>
        </form>
    </div>

    <!-- KPI Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Total Kunjungan</p>
            <p class="text-2xl font-semibold text-slate-900 tabular-nums mt-2">{{ $ringkasan['total_kunjungan'] }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $ringkasan['kunjungan_selesai'] }} selesai &middot; {{ $ringkasan['kunjungan_batal'] }} batal</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Pendapatan Lunas</p>
            <p class="text-2xl font-semibold text-emerald-800 tabular-nums mt-2">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $ringkasan['total_transaksi_lunas'] }} transaksi terbayar</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Tagihan Belum Lunas</p>
            <p class="text-2xl font-semibold text-rose-700 tabular-nums mt-2">Rp {{ number_format($ringkasan['piutang_belum_lunas'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Akumulasi tagihan aktif</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Katalog &amp; Stok Farmasi</p>
            <p class="text-2xl font-semibold text-slate-900 tabular-nums mt-2">{{ $ringkasan['total_jenis_obat'] }}</p>
            <p class="text-xs text-amber-700 mt-1">{{ $ringkasan['obat_stok_menipis'] }} item stok menipis (&le; 10)</p>
        </div>
    </div>

    <!-- Rekap Transaksi Lunas -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Rekap Pembayaran Lunas</h3>
            <span class="text-xs font-medium text-slate-500">{{ $pembayaranLunasList->count() }} transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal Bayar</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pasien</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dokter</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                        <th class="px-6 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pembayaranLunasList as $trx)
                        <tr>
                            <td class="px-6 py-3.5 text-slate-700 whitespace-nowrap">{{ $trx->tgl_bayar?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-6 py-3.5">
                                <div class="font-medium text-slate-900">{{ $trx->janjiTemu?->pasien?->user?->nama ?? '-' }}</div>
                                <div class="text-xs font-mono text-slate-500">{{ $trx->janjiTemu?->pasien?->no_rekam_medis ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $trx->janjiTemu?->dokter?->user?->nama ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $trx->metode ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-right font-semibold text-emerald-900 tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) $trx->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                Tidak ada transaksi pembayaran lunas pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekap Kunjungan & Stok Farmasi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-semibold text-slate-900">Rekap Kunjungan Periode Ini</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pasien</th>
                            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dokter</th>
                            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kunjunganList as $kunjungan)
                            <tr>
                                <td class="px-5 py-3 text-xs text-slate-700 whitespace-nowrap">{{ $kunjungan->tanggal->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $kunjungan->pasien?->user?->nama ?? '-' }}</td>
                                <td class="px-5 py-3 text-xs text-slate-600">{{ $kunjungan->dokter?->user?->nama ?? '-' }}</td>
                                <td class="px-5 py-3 text-xs">
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-medium">{{ ucfirst($kunjungan->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada kunjungan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-semibold text-slate-900">Status Stok Farmasi</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Obat</th>
                            <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Satuan</th>
                            <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Stok</th>
                            <th class="px-5 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($obatList as $obat)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $obat->nama }}</td>
                                <td class="px-5 py-3 text-xs text-slate-600">{{ $obat->satuan }}</td>
                                <td class="px-5 py-3 text-right tabular-nums text-xs font-semibold {{ $obat->stok <= 10 ? 'text-rose-700' : 'text-emerald-800' }}">
                                    {{ $obat->stok }}
                                </td>
                                <td class="px-5 py-3 text-right tabular-nums text-xs text-slate-700">
                                    Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data obat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
