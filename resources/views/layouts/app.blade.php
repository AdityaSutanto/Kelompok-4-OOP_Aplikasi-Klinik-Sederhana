<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Sehat Bersahaja')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-[#F6F8F7] text-slate-800 antialiased selection:bg-emerald-900 selection:text-white">
    @auth
        <div class="min-h-screen flex flex-col lg:flex-row">
            <!-- Sidebar -->
            <aside class="w-full lg:w-72 bg-[#0B2B23] text-white flex flex-col shrink-0 border-r border-white/10 lg:sticky lg:top-0 lg:h-dvh lg:self-start lg:overflow-y-auto">
                <div class="px-6 py-6 border-b border-white/10 flex items-center gap-3.5 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-950/40 shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-[15px] tracking-tight text-white truncate">Klinik Sehat Bersahaja</p>
                        <p class="text-[11px] font-medium uppercase tracking-[0.12em] text-emerald-300/80 mt-0.5">
                            Portal {{ auth()->user()->role }}
                        </p>
                    </div>
                </div>

                <nav class="flex-1 min-h-0 px-4 py-6 space-y-1.5 text-sm overflow-y-auto">
                    <a href="{{ route('dashboard') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Ringkasan Dashboard</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Manajemen Data Master</p>
                        </div>

                        <a href="{{ route('admin.users.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.users.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate">Kelola Pengguna</span>
                        </a>

                        <a href="{{ route('admin.dokter.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.dokter.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dokter.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate">Kelola Dokter</span>
                        </a>

                        <a href="{{ route('admin.jadwal-dokter.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.jadwal-dokter.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.jadwal-dokter.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="truncate">Jadwal Dokter</span>
                        </a>

                        <a href="{{ route('admin.obat.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.obat.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.obat.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span class="truncate">Data Obat</span>
                        </a>

                        <a href="{{ route('admin.laporan.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.laporan.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.laporan.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="truncate">Laporan Klinik</span>
                        </a>
                    @elseif (auth()->user()->isDokter())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Layanan Medis</p>
                        </div>

                        <a href="{{ route('dokter.pemeriksaan.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('dokter.pemeriksaan.*', 'dokter.pasien.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dokter.pemeriksaan.*', 'dokter.pasien.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="truncate">Jadwal &amp; Pemeriksaan</span>
                        </a>
                    @elseif (auth()->user()->isResepsionis())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Operasional Front Office</p>
                        </div>

                        <a href="{{ route('resepsionis.janji-temu.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('resepsionis.janji-temu.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('resepsionis.janji-temu.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="truncate">Kelola Janji Temu</span>
                        </a>

                        <a href="{{ route('resepsionis.pembayaran.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('resepsionis.pembayaran.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('resepsionis.pembayaran.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                            <span class="truncate">Input Pembayaran</span>
                        </a>
                    @elseif (auth()->user()->isPasien())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Layanan Pasien</p>
                        </div>

                        <a href="{{ route('pasien.jadwal') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('pasien.jadwal') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pasien.jadwal') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="truncate">Jadwal Dokter</span>
                        </a>

                        <a href="{{ route('pasien.janji-temu.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('pasien.janji-temu.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pasien.janji-temu.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span class="truncate">Janji Temu Saya</span>
                        </a>

                        <a href="{{ route('pasien.riwayat.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ request()->routeIs('pasien.riwayat.*') ? 'bg-white/12 text-white font-medium shadow-xs ring-1 ring-white/15' : 'text-emerald-100/75 hover:bg-white/8 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pasien.riwayat.*') ? 'text-emerald-300' : 'text-emerald-300/60 group-hover:text-emerald-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="truncate">Riwayat &amp; Tagihan</span>
                        </a>
                    @endif
                </nav>

                <div class="mt-auto shrink-0 p-4 border-t border-white/10 bg-[#071E18]/60">
                    <div class="flex items-center gap-3 px-2 mb-3.5">
                        <div class="w-9 h-9 rounded-full bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-sm font-semibold text-emerald-200 shrink-0">
                            {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ auth()->user()->nama }}</p>
                            <p class="text-xs text-emerald-200/65 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-medium text-emerald-100 bg-white/8 hover:bg-white/14 border border-white/10 rounded-xl transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar dari Sesi</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0">
                <header class="sticky top-0 z-10 bg-white/85 backdrop-blur-md border-b border-slate-200/80 px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
                    <div>
                        <h1 class="text-lg font-semibold tracking-tight text-slate-900">@yield('header', 'Dashboard')</h1>
                        <p class="text-xs text-slate-500 hidden sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </header>

                <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
                    @if (session('status'))
                        <div class="mb-6 flex items-center gap-3 rounded-xl bg-emerald-50 border border-emerald-200/90 px-4 py-3.5 text-sm text-emerald-900 shadow-xs">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 flex items-center gap-3 rounded-xl bg-rose-50 border border-rose-200/90 px-4 py-3.5 text-sm text-rose-900 shadow-xs">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <x-confirm-modal />
    @else
        <main class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-[#F4F7F5] relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.09),transparent_45%),radial-gradient(circle_at_bottom_left,rgba(13,148,136,0.07),transparent_45%)]"></div>
            <div class="relative w-full flex justify-center">
                @yield('content')
            </div>
        </main>
    @endauth
</body>
</html>
