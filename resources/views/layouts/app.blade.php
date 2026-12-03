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
            <aside class="w-full lg:w-72 bg-[#0B2B23] text-white flex flex-col shrink-0 border-r border-white/10">
                <div class="px-6 py-6 border-b border-white/10 flex items-center gap-3.5">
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

                <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm overflow-y-auto">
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
                        @foreach ([
                            ['label' => 'Kelola Pengguna', 'phase' => 'Phase 2'],
                            ['label' => 'Kelola Dokter', 'phase' => 'Phase 2'],
                            ['label' => 'Jadwal Dokter', 'phase' => 'Phase 2'],
                            ['label' => 'Data Obat', 'phase' => 'Phase 2'],
                            ['label' => 'Laporan Klinik', 'phase' => 'Phase 5'],
                        ] as $item)
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-emerald-100/45 cursor-not-allowed">
                                <span class="truncate">{{ $item['label'] }}</span>
                                <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-white/6 text-emerald-200/60 border border-white/8">{{ $item['phase'] }}</span>
                            </div>
                        @endforeach
                    @elseif (auth()->user()->isDokter())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Layanan Medis</p>
                        </div>
                        @foreach ([
                            ['label' => 'Jadwal & Antrean', 'phase' => 'Phase 4'],
                            ['label' => 'Rekam Medis & Resep', 'phase' => 'Phase 4'],
                        ] as $item)
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-emerald-100/45 cursor-not-allowed">
                                <span class="truncate">{{ $item['label'] }}</span>
                                <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-white/6 text-emerald-200/60 border border-white/8">{{ $item['phase'] }}</span>
                            </div>
                        @endforeach
                    @elseif (auth()->user()->isResepsionis())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Operasional Front Office</p>
                        </div>
                        @foreach ([
                            ['label' => 'Kelola Janji Temu', 'phase' => 'Phase 3'],
                            ['label' => 'Input Pembayaran', 'phase' => 'Phase 5'],
                        ] as $item)
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-emerald-100/45 cursor-not-allowed">
                                <span class="truncate">{{ $item['label'] }}</span>
                                <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-white/6 text-emerald-200/60 border border-white/8">{{ $item['phase'] }}</span>
                            </div>
                        @endforeach
                    @elseif (auth()->user()->isPasien())
                        <div class="pt-5 pb-1.5 px-3.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/55">Layanan Pasien</p>
                        </div>
                        @foreach ([
                            ['label' => 'Daftar Janji Temu', 'phase' => 'Phase 3'],
                            ['label' => 'Riwayat & Tagihan', 'phase' => 'Phase 5'],
                        ] as $item)
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-emerald-100/45 cursor-not-allowed">
                                <span class="truncate">{{ $item['label'] }}</span>
                                <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-white/6 text-emerald-200/60 border border-white/8">{{ $item['phase'] }}</span>
                            </div>
                        @endforeach
                    @endif
                </nav>

                <div class="p-4 border-t border-white/10 bg-[#071E18]/60">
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

                    @yield('content')
                </main>
            </div>
        </div>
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
