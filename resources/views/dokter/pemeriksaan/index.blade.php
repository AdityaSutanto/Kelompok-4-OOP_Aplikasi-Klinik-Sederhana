@extends('layouts.app')

@section('title', 'Jadwal & Antrean Pemeriksaan - Klinik Sehat Bersahaja')
@section('header', 'Jadwal & Antrean Pemeriksaan')

@section('content')
<div class="space-y-6">
    <!-- Jadwal Praktik Dokter -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Jadwal Praktik Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if ($dokter)
                        {{ $dokter->ringkasanLabel() }} &middot; SIP: {{ $dokter->no_sip }}
                    @else
                        Profil dokter belum tertaut
                    @endif
                </p>
            </div>
        </div>

        @if ($jadwals->isEmpty())
            <p class="text-sm text-slate-500 mt-4">Belum ada jadwal praktik yang terdaftar untuk Anda.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                @foreach ($jadwals as $jadwal)
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 px-4 py-3 flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-900">{{ $jadwal->hari }}</span>
                        <span class="text-xs font-mono text-emerald-800 bg-emerald-50 border border-emerald-200/70 px-2.5 py-1 rounded-full">
                            {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Filter & Antrean Pasien -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Daftar Antrean Janji Temu</h2>
                <p class="text-xs text-slate-500 mt-0.5">Janji temu berstatus dikonfirmasi siap untuk diperiksa dan dibuatkan rekam medis.</p>
            </div>

            <form method="GET" action="{{ route('dokter.pemeriksaan.index') }}" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / No. RM..."
                       class="rounded-xl border border-slate-300/90 bg-slate-50/50 px-3.5 py-2 text-sm focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none">
                <select name="status"
                        class="rounded-xl border border-slate-300/90 bg-slate-50/50 px-3.5 py-2 text-sm focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none">
                    <option value="">Semua Status</option>
                    <option value="dikonfirmasi" @selected($selectedStatus === 'dikonfirmasi')>Dikonfirmasi</option>
                    <option value="menunggu" @selected($selectedStatus === 'menunggu')>Menunggu</option>
                    <option value="selesai" @selected($selectedStatus === 'selesai')>Selesai</option>
                    <option value="batal" @selected($selectedStatus === 'batal')>Batal</option>
                </select>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white text-sm font-medium transition cursor-pointer">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200/80">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Tanggal &amp; Jam</th>
                        <th class="px-6 py-3.5 font-semibold">Pasien</th>
                        <th class="px-6 py-3.5 font-semibold">Keluhan</th>
                        <th class="px-6 py-3.5 font-semibold">Status</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($janjiTemuList as $janji)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-medium text-slate-900">{{ $janji->tanggal->format('d M Y') }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ substr($janji->jam, 0, 5) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $janji->pasien?->user?->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ $janji->pasien?->no_rekam_medis ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs">
                                <p class="line-clamp-2">{{ $janji->keluhan }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $badgeClass = match ($janji->status) {
                                        'dikonfirmasi' => 'bg-sky-50 text-sky-800 border-sky-200',
                                        'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'batal' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $badgeClass }}">
                                    {{ ucfirst($janji->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                @if ($janji->pasien)
                                    <a href="{{ route('dokter.pasien.riwayat', $janji->pasien) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-100 transition">
                                        Riwayat
                                    </a>
                                @endif

                                @if ($janji->status === 'dikonfirmasi' && ! $janji->rekamMedis)
                                    <a href="{{ route('dokter.pemeriksaan.create', $janji) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#0B2B23] hover:bg-[#113D32] text-xs font-medium text-white transition">
                                        Periksa &amp; Resep
                                    </a>
                                @elseif ($janji->rekamMedis)
                                    <a href="{{ route('dokter.pemeriksaan.show', $janji) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-medium text-emerald-800 hover:bg-emerald-100 transition">
                                        Lihat Hasil
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                Belum ada data janji temu yang sesuai dengan filter.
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
