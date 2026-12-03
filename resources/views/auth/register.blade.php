@extends('layouts.app')

@section('title', 'Registrasi Pasien - Klinik Sehat Bersahaja')

@section('content')
<div class="w-full max-w-xl bg-white rounded-2xl shadow-[0_8px_30px_-6px_rgba(15,23,42,0.08)] border border-slate-200/80 overflow-hidden my-4">
    <div class="bg-[#0B2B23] px-8 py-6 text-white">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shadow-md shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-semibold tracking-tight">Registrasi Pasien Baru</h1>
                <p class="text-xs text-emerald-200/80 mt-0.5">Nomor rekam medis akan dibuat otomatis setelah pendaftaran</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                       placeholder="Contoh: Budi Santoso"
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           placeholder="budi@email.com"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor HP</label>
                    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" required
                           placeholder="081234567890"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>
            </div>

            <div>
                <label for="tgl_lahir" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Lahir</label>
                <input id="tgl_lahir" type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="2" required
                          placeholder="Nama jalan, nomor rumah, kecamatan/kota"
                          class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">{{ old('alamat') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="Minimal 6 karakter"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           placeholder="Ulangi password"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium py-2.5 text-sm transition cursor-pointer shadow-xs mt-2">
                Daftarkan Akun Pasien
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Sudah terdaftar?</span>
            <a href="{{ route('login') }}" class="text-emerald-800 hover:text-emerald-950 font-semibold">
                Masuk di sini &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
