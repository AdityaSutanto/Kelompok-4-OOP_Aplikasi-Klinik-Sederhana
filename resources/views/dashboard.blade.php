@extends('layouts.app')

@section('title', 'Dashboard - Klinik Sehat Bersahaja')
@section('header', 'Ringkasan Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Hero Greeting Card -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#0B2B23] via-[#103A2F] to-[#165445] p-6 sm:p-8 text-white shadow-[0_10px_30px_-10px_rgba(11,43,35,0.45)]">
        <div class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-emerald-400/10 blur-2xl"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-300/85">
                    Klinik Sehat Bersahaja
                </p>
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight mt-1">
                    Selamat datang, {{ $user->nama }}
                </h2>
                <p class="text-sm text-emerald-100/80 mt-1.5 max-w-2xl">
                    Anda masuk sebagai <span class="font-semibold text-white">{{ ucfirst($user->role) }}</span>. Pantau ringkasan operasional klinik dan status modul layanan Anda di bawah ini.
                </p>
            </div>

            @if ($user->isPasien() && $user->pasien)
                <div class="shrink-0 rounded-xl bg-white/10 border border-white/15 backdrop-blur-xs px-4 py-3">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-emerald-200/80">No. Rekam Medis</p>
                    <p class="text-lg font-mono font-semibold tracking-tight text-white mt-0.5">{{ $user->pasien->no_rekam_medis }}</p>
                </div>
            @else
                <div class="shrink-0 rounded-xl bg-white/10 border border-white/15 backdrop-blur-xs px-4 py-3">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-emerald-200/80">Status Sistem</p>
                    <p class="text-sm font-medium text-white mt-0.5 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Operasional Aktif
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Total Pasien</p>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-slate-900 mt-3">{{ $stats['total_pasien'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Terdaftar di sistem</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Total Dokter</p>
                <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-slate-900 mt-3">{{ $stats['total_dokter'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Tenaga medis aktif</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Janji Menunggu</p>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-amber-700 mt-3">{{ $stats['janji_menunggu'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Perlu konfirmasi</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Jenis Obat</p>
                <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-slate-900 mt-3">{{ $stats['total_obat'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Tersedia di farmasi</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[0.08em]">Belum Lunas</p>
                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight tabular-nums text-rose-700 mt-3">{{ $stats['tagihan_belum_lunas'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Menunggu pembayaran</p>
        </div>
    </div>

    <!-- Role Workflow & Progress Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Peta Fitur &amp; Modul Layanan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Struktur modul berdasarkan Use Case Diagram untuk role Anda</p>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70">
                    Aktif
                </span>
            </div>

            <div class="mt-4 divide-y divide-slate-100 text-sm">
                @if ($user->isAdmin())
                    @foreach ([
                        ['title' => 'Kelola Data Obat', 'desc' => 'CRUD katalog obat, satuan, stok, dan harga', 'route' => route('admin.obat.index'), 'active' => true, 'badge' => 'Aktif'],
                        ['title' => 'Kelola Data Dokter', 'desc' => 'Manajemen profil dokter spesialis dan nomor SIP', 'route' => route('admin.dokter.index'), 'active' => true, 'badge' => 'Aktif'],
                        ['title' => 'Jadwal Praktik Dokter', 'desc' => 'Atur hari, jam mulai, dan jam selesai praktik dokter', 'route' => route('admin.jadwal-dokter.index'), 'active' => true, 'badge' => 'Aktif'],
                        ['title' => 'Kelola Akun Pengguna', 'desc' => 'Pengelolaan akun admin, dokter, resepsionis, dan pasien', 'route' => route('admin.users.index'), 'active' => true, 'badge' => 'Aktif'],
                        ['title' => 'Laporan Klinik & Export PDF', 'desc' => 'Rekap kunjungan, pendapatan, dan stok farmasi', 'route' => route('admin.laporan.index'), 'active' => true, 'badge' => 'Aktif'],
                    ] as $modul)
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <div>
                                @if ($modul['active'])
                                    <a href="{{ $modul['route'] }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                        {{ $modul['title'] }} &rarr;
                                    </a>
                                @else
                                    <p class="font-medium text-slate-900">{{ $modul['title'] }}</p>
                                @endif
                                <p class="text-xs text-slate-500 mt-0.5">{{ $modul['desc'] }}</p>
                            </div>
                            @if ($modul['active'])
                                <a href="{{ $modul['route'] }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                                    {{ $modul['badge'] }}
                                </a>
                            @else
                                <span class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">{{ $modul['badge'] }}</span>
                            @endif
                        </div>
                    @endforeach
                @elseif ($user->isDokter())
                    @foreach ([
                        ['title' => 'Lihat Jadwal & Antrean Pasien', 'desc' => 'Daftar janji temu terkonfirmasi sesuai jadwal praktik Anda', 'route' => route('dokter.pemeriksaan.index'), 'active' => true, 'badge' => 'Aktif'],
                        ['title' => 'Input Rekam Medis & Buat Resep', 'desc' => 'Catat diagnosa, tindakan, dan resep obat otomatis potong stok', 'route' => route('dokter.pemeriksaan.index', ['status' => 'dikonfirmasi']), 'active' => true, 'badge' => 'Aktif'],
                    ] as $modul)
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <div>
                                <a href="{{ $modul['route'] }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                    {{ $modul['title'] }} &rarr;
                                </a>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $modul['desc'] }}</p>
                            </div>
                            <a href="{{ $modul['route'] }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                                {{ $modul['badge'] }}
                            </a>
                        </div>
                    @endforeach
                @elseif ($user->isResepsionis())
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <a href="{{ route('resepsionis.janji-temu.index') }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                Kelola Janji Temu &rarr;
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">Konfirmasi atau batalkan antrean janji temu pasien</p>
                        </div>
                        <a href="{{ route('resepsionis.janji-temu.index') }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                            Aktif
                        </a>
                    </div>
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <a href="{{ route('resepsionis.pembayaran.index') }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                Input Pembayaran &rarr;
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">Hitung total biaya konsultasi + obat dan tandai lunas</p>
                        </div>
                        <a href="{{ route('resepsionis.pembayaran.index') }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                            Aktif
                        </a>
                    </div>
                @else
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <a href="{{ route('pasien.jadwal') }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                Lihat Jadwal Dokter &rarr;
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">Cek hari dan jam praktik dokter yang tersedia</p>
                        </div>
                        <a href="{{ route('pasien.jadwal') }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                            Aktif
                        </a>
                    </div>
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <a href="{{ route('pasien.janji-temu.index') }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                Janji Temu Saya &rarr;
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">Daftarkan janji temu baru dan pantau status konfirmasi</p>
                        </div>
                        <a href="{{ route('pasien.janji-temu.index') }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                            Aktif
                        </a>
                    </div>
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <a href="{{ route('pasien.riwayat.index') }}" class="font-medium text-slate-900 hover:text-emerald-800 transition">
                                Riwayat Berobat, Resep &amp; Tagihan &rarr;
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5">Pantau hasil pemeriksaan, cetak resep PDF, dan cek tagihan</p>
                        </div>
                        <a href="{{ route('pasien.riwayat.index') }}" class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/70 hover:bg-emerald-100 transition">
                            Aktif
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] flex flex-col justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-emerald-800">Profil Akun</p>
                <h3 class="text-base font-semibold text-slate-900 mt-1">Informasi Sesi</h3>

                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-3 py-2 border-b border-slate-100">
                        <dt class="text-slate-500">Nama</dt>
                        <dd class="font-medium text-slate-900 text-right">{{ $user->nama }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2 border-b border-slate-100">
                        <dt class="text-slate-500">Email</dt>
                        <dd class="font-medium text-slate-900 text-right truncate">{{ $user->email }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2 border-b border-slate-100">
                        <dt class="text-slate-500">Hak Akses</dt>
                        <dd class="font-medium text-emerald-800 text-right">{{ ucfirst($user->role) }}</dd>
                    </div>
                    @if ($user->isPasien() && $user->pasien)
                        <div class="flex justify-between gap-3 py-2 border-b border-slate-100">
                            <dt class="text-slate-500">No. HP</dt>
                            <dd class="font-medium text-slate-900 text-right">{{ $user->pasien->no_hp }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <p class="text-xs text-slate-400 mt-6">
                Klinik Sehat Bersahaja &mdash; Arsitektur Laravel OOP &amp; CRUD.
            </p>
        </div>
    </div>
</div>
@endsection
