@extends('layouts.app')

@section('title', 'Edit Dokter - Klinik Sehat Bersahaja')
@section('header', 'Edit Dokter')

@section('content')
<div class="max-w-3xl">
    <div class="mb-5">
        <a href="{{ route('admin.dokter.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke daftar dokter
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="pb-5 mb-6 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">Perbarui Data Dokter: {{ $dokter->user?->nama }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui profil spesialis, nomor SIP, serta kredensial akun dokter.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.dokter.update', $dokter) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap &amp; Gelar</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $dokter->user?->nama) }}" required
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Login</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $dokter->user?->email) }}" required
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="spesialis" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Spesialisasi</label>
                    <input id="spesialis" type="text" name="spesialis" value="{{ old('spesialis', $dokter->spesialis) }}" required
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>

                <div>
                    <label for="no_sip" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor SIP</label>
                    <input id="no_sip" type="text" name="no_sip" value="{{ old('no_sip', $dokter->no_sip) }}" required
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password Baru (Opsional)</label>
                    <input id="password" type="password" name="password"
                           placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>
            </div>

            <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dokter.index') }}"
                   class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-5 py-2.5 text-sm transition cursor-pointer shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
