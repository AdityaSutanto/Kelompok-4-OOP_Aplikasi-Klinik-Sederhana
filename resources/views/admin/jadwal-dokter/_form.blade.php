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
            <label for="dokter_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Dokter</label>
            <select id="dokter_id" name="dokter_id" required
                    class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                <option value="">-- Pilih Dokter --</option>
                @foreach ($dokters as $dokterOption)
                    <option value="{{ $dokterOption->id }}"
                        @selected((int) old('dokter_id', $jadwal->dokter_id ?? ($selectedDokterId ?? 0)) === $dokterOption->id)>
                        {{ $dokterOption->ringkasanLabel() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="hari" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Hari Praktik</label>
            <select id="hari" name="hari" required
                    class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                <option value="">-- Pilih Hari --</option>
                @foreach ($hariList as $hariOption)
                    <option value="{{ $hariOption }}"
                        @selected(old('hari', $jadwal->hari ?? '') === $hariOption)>
                        {{ $hariOption }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="jam_mulai" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jam Mulai</label>
            <input id="jam_mulai" type="time" name="jam_mulai"
                   value="{{ substr((string) old('jam_mulai', $jadwal->jam_mulai ?? '08:00'), 0, 5) }}" required
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>

        <div>
            <label for="jam_selesai" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Jam Selesai</label>
            <input id="jam_selesai" type="time" name="jam_selesai"
                   value="{{ substr((string) old('jam_selesai', $jadwal->jam_selesai ?? '12:00'), 0, 5) }}" required
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>
    </div>
</div>
