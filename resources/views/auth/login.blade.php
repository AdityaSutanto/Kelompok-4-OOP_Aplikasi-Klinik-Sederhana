@extends('layouts.app')

@section('title', 'Masuk - Klinik Sehat Bersahaja')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl shadow-[0_8px_30px_-6px_rgba(15,23,42,0.08)] border border-slate-200/80 overflow-hidden">
    <div class="bg-[#0B2B23] px-8 py-7 text-white">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shadow-md shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-semibold tracking-tight">Klinik Sehat Bersahaja</h1>
                <p class="text-xs text-emerald-200/80 mt-0.5">Masuk ke portal layanan klinik</p>
            </div>
        </div>
    </div>

    <div class="p-8">
        @if (session('status'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com"
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="Masukkan password"
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-700">
                    <span>Ingat sesi saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium py-2.5 text-sm transition cursor-pointer shadow-xs mt-2">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Pasien baru?</span>
            <a href="{{ route('register') }}" class="text-emerald-800 hover:text-emerald-950 font-semibold">
                Daftar akun pasien &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
