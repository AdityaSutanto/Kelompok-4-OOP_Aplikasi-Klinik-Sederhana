@extends('layouts.app')

@section('title', 'Tambah Dokter - Klinik Sehat Bersahaja')
@section('header', 'Tambah Dokter')

@section('content')
<div class="max-w-3xl">
    <div class="mb-5">
        <a href="{{ route('admin.dokter.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke daftar dokter
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="pb-5 mb-6 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">Tambah Data Dokter Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Buat akun dokter sekaligus profil medisnya, atau tautkan ke akun dokter yang belum memiliki profil.</p>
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

        <form method="POST" action="{{ route('admin.dokter.store') }}" class="space-y-5">
            @csrf

            @if ($unlinkedUsers->isNotEmpty())
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/40 p-4">
                    <label for="user_id" class="block text-xs font-semibold uppercase tracking-wider text-emerald-900 mb-1.5">
                        Sumber Akun Dokter
                    </label>
                    <select id="user_id" name="user_id"
                            class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                        <option value="">Buat Akun Login Dokter Baru</option>
                        @foreach ($unlinkedUsers as $unlinkedUser)
                            <option value="{{ $unlinkedUser->id }}" @selected(old('user_id') == $unlinkedUser->id)>
                                Tautkan ke: {{ $unlinkedUser->nama }} ({{ $unlinkedUser->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div id="new-user-fields" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap &amp; Gelar</label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                               placeholder="Contoh: dr. Siti Rahma"
                               class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Login</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               placeholder="dokter@kliniksehat.test"
                               class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    </div>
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
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="spesialis" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Spesialisasi</label>
                    <input id="spesialis" type="text" name="spesialis" value="{{ old('spesialis') }}" required
                           placeholder="Contoh: Poli Umum, Poli Gigi, Anak"
                           class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                </div>

                <div>
                    <label for="no_sip" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor SIP</label>
                    <input id="no_sip" type="text" name="no_sip" value="{{ old('no_sip') }}" required
                           placeholder="Contoh: SIP-123/2026"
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
                    Simpan Dokter
                </button>
            </div>
        </form>
    </div>
</div>

@if ($unlinkedUsers->isNotEmpty())
<script>
    (function () {
        const userSelect = document.getElementById('user_id');
        const newUserFields = document.getElementById('new-user-fields');

        function syncUserMode() {
            const createNew = !userSelect.value;
            newUserFields.classList.toggle('hidden', !createNew);
            newUserFields.querySelectorAll('input').forEach((input) => {
                input.disabled = !createNew;
                input.required = createNew;
            });
        }

        userSelect.addEventListener('change', syncUserMode);
        syncUserMode();
    })();
</script>
@endif
@endsection
