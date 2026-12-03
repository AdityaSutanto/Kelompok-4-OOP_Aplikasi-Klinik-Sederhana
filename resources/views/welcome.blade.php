<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Sehat Bersahaja</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-[#F5F7F6] text-slate-800 antialiased flex flex-col relative overflow-x-hidden selection:bg-emerald-900 selection:text-white">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_42%),radial-gradient(circle_at_bottom_left,rgba(11,43,35,0.06),transparent_45%)]"></div>

    <header class="relative w-full border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#0B2B23] text-white flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <div>
                    <span class="font-semibold tracking-tight text-slate-900 text-base block leading-none">Klinik Sehat Bersahaja</span>
                    <span class="text-[11px] text-slate-500">Sistem Informasi Klinik</span>
                </div>
            </a>

            <nav class="flex items-center gap-2.5 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium transition shadow-xs">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 font-medium transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium transition shadow-xs">
                        Registrasi Pasien
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="relative flex-1 flex items-center">
        <div class="max-w-6xl mx-auto px-6 py-16 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-900 text-xs font-medium mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    Layanan Kesehatan Terintegrasi
                </div>
                <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight text-slate-900 leading-[1.12]">
                    Manajemen klinik yang rapi, tenang, dan terstruktur.
                </h1>
                <p class="mt-5 text-base text-slate-600 leading-relaxed max-w-xl">
                    Kelola jadwal praktik dokter, pendaftaran janji temu pasien, pencatatan rekam medis, peresepan obat, hingga administrasi pembayaran dalam satu sistem terpadu.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium text-sm shadow-sm transition">
                            <span>Masuk ke Dashboard</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium text-sm shadow-sm transition">
                            <span>Daftar Sebagai Pasien</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 font-medium text-sm shadow-2xs transition">
                            Masuk ke Akun
                        </a>
                    @endauth
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_24px_-6px_rgba(15,23,42,0.08)] p-6 sm:p-8">
                    <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.1em] text-emerald-800">Ekosistem Peran</p>
                            <h2 class="text-lg font-semibold text-slate-900 mt-0.5">Empat Aktor Terintegrasi</h2>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">OOP &amp; CRUD</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                        <div class="rounded-xl border border-slate-200/75 bg-slate-50/50 p-4 hover:bg-white hover:border-emerald-200 transition">
                            <p class="text-sm font-semibold text-slate-900">Pasien</p>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Cek jadwal dokter, buat janji temu, pantau riwayat medis &amp; tagihan.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200/75 bg-slate-50/50 p-4 hover:bg-white hover:border-emerald-200 transition">
                            <p class="text-sm font-semibold text-slate-900">Dokter</p>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Input rekam medis dan buat resep obat yang terhubung ke stok.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200/75 bg-slate-50/50 p-4 hover:bg-white hover:border-emerald-200 transition">
                            <p class="text-sm font-semibold text-slate-900">Resepsionis</p>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Verifikasi antrean janji temu dan catat transaksi pembayaran.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200/75 bg-slate-50/50 p-4 hover:bg-white hover:border-emerald-200 transition">
                            <p class="text-sm font-semibold text-slate-900">Admin</p>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Kelola data pengguna, dokter, jadwal praktik, obat, dan laporan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="relative border-t border-slate-200/70 bg-white/60">
        <div class="max-w-6xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <span>&copy; {{ date('Y') }} Klinik Sehat Bersahaja</span>
            <span>Kelompok 4 &mdash; Pemrograman Berorientasi Objek</span>
        </div>
    </footer>
</body>
</html>
