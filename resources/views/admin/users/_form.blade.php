@php
    $isEdit = isset($pengguna);
    $currentRole = old('role', $pengguna->role ?? \App\Models\User::ROLE_RESEPSIONIS);
@endphp

@if ($errors->any())
    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $pengguna->nama ?? '') }}" required
                   placeholder="Contoh: dr. Siti Rahma"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $pengguna->email ?? '') }}" required
                   placeholder="nama@kliniksehat.test"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Hak Akses (Role)</label>
            <select id="role" name="role" required
                    class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption }}" @selected($currentRole === $roleOption)>{{ ucfirst($roleOption) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                Password {{ $isEdit ? '(Opsional)' : '' }}
            </label>
            <input id="password" type="password" name="password" {{ $isEdit ? '' : 'required' }}
                   placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }}
                   placeholder="Ulangi password"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>
    </div>

    <!-- Field Tambahan Dokter -->
    <div id="dokter-fields" class="rounded-xl border border-teal-200/80 bg-teal-50/40 p-4 space-y-4 {{ $currentRole === 'dokter' ? '' : 'hidden' }}">
        <p class="text-xs font-semibold uppercase tracking-wider text-teal-900">Profil Dokter</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="spesialis" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Spesialisasi</label>
                <input id="spesialis" type="text" name="spesialis"
                       value="{{ old('spesialis', $pengguna->dokter->spesialis ?? '') }}"
                       placeholder="Contoh: Umum, Anak, Gigi"
                       class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
            <div>
                <label for="no_sip" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor SIP</label>
                <input id="no_sip" type="text" name="no_sip"
                       value="{{ old('no_sip', $pengguna->dokter->no_sip ?? '') }}"
                       placeholder="Contoh: SIP-503/2026"
                       class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
        </div>
    </div>

    <!-- Field Tambahan Pasien -->
    <div id="pasien-fields" class="rounded-xl border border-sky-200/80 bg-sky-50/40 p-4 space-y-4 {{ $currentRole === 'pasien' ? '' : 'hidden' }}">
        <p class="text-xs font-semibold uppercase tracking-wider text-sky-900">Profil Pasien</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="no_hp" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nomor HP</label>
                <input id="no_hp" type="text" name="no_hp"
                       value="{{ old('no_hp', $pengguna->pasien->no_hp ?? '') }}"
                       placeholder="081234567890"
                       class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
            <div>
                <label for="tgl_lahir" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Lahir</label>
                <input id="tgl_lahir" type="date" name="tgl_lahir"
                       value="{{ old('tgl_lahir', isset($pengguna->pasien->tgl_lahir) ? $pengguna->pasien->tgl_lahir->format('Y-m-d') : '') }}"
                       class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
        </div>
        <div>
            <label for="alamat" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Lengkap</label>
            <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat domisili pasien"
                      class="w-full rounded-xl border border-slate-300/90 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">{{ old('alamat', $pengguna->pasien->alamat ?? '') }}</textarea>
        </div>
    </div>
</div>

<script>
    (function () {
        const roleSelect = document.getElementById('role');
        const dokterSection = document.getElementById('dokter-fields');
        const pasienSection = document.getElementById('pasien-fields');

        function toggleSection(section, active) {
            section.classList.toggle('hidden', !active);
            section.querySelectorAll('input, textarea, select').forEach((el) => {
                el.disabled = !active;
                el.required = active;
            });
        }

        function syncRoleSections() {
            const role = roleSelect.value;
            toggleSection(dokterSection, role === 'dokter');
            toggleSection(pasienSection, role === 'pasien');
        }

        roleSelect.addEventListener('change', syncRoleSections);
        syncRoleSections();
    })();
</script>
