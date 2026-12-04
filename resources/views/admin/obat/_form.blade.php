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
            <label for="nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Obat</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $obat->nama ?? '') }}" required
                   placeholder="Contoh: Paracetamol 500mg"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>

        <div>
            <label for="satuan" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Satuan</label>
            <input id="satuan" type="text" name="satuan" list="satuan-suggestions" value="{{ old('satuan', $obat->satuan ?? '') }}" required
                   placeholder="Contoh: Tablet, Kapsul, Botol"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            <datalist id="satuan-suggestions">
                <option value="Tablet">
                <option value="Kapsul">
                <option value="Sirup">
                <option value="Botol">
                <option value="Strip">
                <option value="Salep">
                <option value="Sachet">
                <option value="Ampul">
            </datalist>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="stok" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Stok Tersedia</label>
            <input id="stok" type="number" name="stok" min="0" step="1" value="{{ old('stok', $obat->stok ?? 0) }}" required
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>

        <div>
            <label for="harga" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Harga Satuan (Rp)</label>
            <input id="harga" type="number" name="harga" min="0" step="100"
                   value="{{ old('harga', isset($obat) ? (int) $obat->harga : '') }}" required
                   placeholder="Contoh: 5000"
                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
        </div>
    </div>
</div>
