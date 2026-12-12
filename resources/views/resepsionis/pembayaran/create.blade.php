@extends('layouts.app')

@section('title', 'Buat Tagihan Pembayaran - Klinik Sehat Bersahaja')
@section('header', 'Buat Tagihan Pembayaran')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <a href="{{ route('resepsionis.pembayaran.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke daftar pembayaran
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="pb-5 mb-6 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">Hitung Tagihan Konsultasi &amp; Obat</h2>
            <p class="text-xs text-slate-500 mt-0.5">Total tagihan dihitung otomatis dari biaya jasa konsultasi ditambah seluruh subtotal resep obat.</p>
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

        @if ($janjiSiapBayar->isEmpty())
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-sm text-slate-600">
                Saat ini tidak ada kunjungan selesai yang menunggu pembuatan tagihan.
            </div>
        @else
            <form method="POST" action="{{ route('resepsionis.pembayaran.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="janji_temu_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Pilih Kunjungan Selesai
                    </label>
                    <select id="janji_temu_id" name="janji_temu_id" required
                            class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                        <option value="">-- Pilih Pasien &amp; Kunjungan --</option>
                        @foreach ($janjiSiapBayar as $janji)
                            <option value="{{ $janji->id }}"
                                @selected((int) old('janji_temu_id', $selectedJanjiId) === $janji->id)>
                                {{ $janji->pasien?->no_rekam_medis }} - {{ $janji->pasien?->user?->nama }}
                                ({{ $janji->tanggal->format('d/m/Y') }} &middot; {{ $janji->dokter?->user?->nama }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Rincian Obat Otomatis -->
                <div id="rincian-obat-box" class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Rincian Biaya Obat dari Resep</p>
                        <p id="preview-biaya-obat" class="text-sm font-semibold text-emerald-800 tabular-nums">Rp 0</p>
                    </div>
                    <div id="preview-obat-list" class="text-xs text-slate-600">
                        Pilih kunjungan terlebih dahulu untuk melihat daftar obat.
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="biaya_konsultasi" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                            Biaya Jasa Konsultasi (Rp)
                        </label>
                        <input id="biaya_konsultasi" type="number" name="biaya_konsultasi" min="0" step="1000"
                               value="{{ old('biaya_konsultasi', 50000) }}" required
                               class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    </div>

                    <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 px-4 py-3 flex flex-col justify-center">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-900">Estimasi Total Tagihan</span>
                        <span id="preview-total-tagihan" class="text-xl font-semibold text-emerald-950 tabular-nums mt-0.5">Rp 50.000</span>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 p-4 space-y-4">
                    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-800 cursor-pointer">
                        <input id="bayar_langsung" type="checkbox" name="bayar_langsung" value="1" @checked(old('bayar_langsung'))
                               class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-700">
                        <span>Proses pelunasan langsung saat tagihan dibuat</span>
                    </label>

                    <div id="metode-bayar-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ old('bayar_langsung') ? '' : 'hidden' }}">
                        <div>
                            <label for="metode" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Metode Pembayaran</label>
                            <select id="metode" name="metode"
                                    class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 outline-none transition">
                                @foreach ($metodeList as $metodeOption)
                                    <option value="{{ $metodeOption }}" @selected(old('metode') === $metodeOption)>{{ $metodeOption }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tgl_bayar" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Bayar</label>
                            <input id="tgl_bayar" type="date" name="tgl_bayar" value="{{ old('tgl_bayar', now()->toDateString()) }}"
                                   class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('resepsionis.pembayaran.index') }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-5 py-2.5 text-sm transition cursor-pointer shadow-xs">
                        Simpan Tagihan
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

@if ($janjiSiapBayar->isNotEmpty())
<script>
    (function () {
        const rincianMap = @json($rincianJanji);
        const janjiSelect = document.getElementById('janji_temu_id');
        const konsultasiInput = document.getElementById('biaya_konsultasi');
        const obatListEl = document.getElementById('preview-obat-list');
        const biayaObatEl = document.getElementById('preview-biaya-obat');
        const totalEl = document.getElementById('preview-total-tagihan');
        const bayarCheckbox = document.getElementById('bayar_langsung');
        const metodeFields = document.getElementById('metode-bayar-fields');

        function formatRupiah(angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        }

        function refreshPreview() {
            const selectedId = janjiSelect.value;
            const info = rincianMap[selectedId] || { biaya_obat: 0, items: [] };
            const biayaObat = Number(info.biaya_obat || 0);
            const biayaKonsultasi = Math.max(0, Number(konsultasiInput.value || 0));

            biayaObatEl.textContent = formatRupiah(biayaObat);
            totalEl.textContent = formatRupiah(biayaObat + biayaKonsultasi);

            if (!selectedId) {
                obatListEl.textContent = 'Pilih kunjungan terlebih dahulu untuk melihat daftar obat.';
                return;
            }

            if (!info.items.length) {
                obatListEl.textContent = 'Tidak ada resep obat pada kunjungan ini (hanya biaya konsultasi).';
                return;
            }

            const ul = document.createElement('ul');
            ul.className = 'space-y-1';
            info.items.forEach((item) => {
                const li = document.createElement('li');
                li.className = 'flex items-center justify-between gap-2';
                li.textContent = `${item.nama} (${item.jumlah} ${item.satuan} x ${formatRupiah(item.harga)})`;
                const span = document.createElement('span');
                span.className = 'font-medium text-slate-800 tabular-nums';
                span.textContent = formatRupiah(item.subtotal);
                li.appendChild(span);
                ul.appendChild(li);
            });
            obatListEl.innerHTML = '';
            obatListEl.appendChild(ul);
        }

        function syncBayarFields() {
            const active = bayarCheckbox.checked;
            metodeFields.classList.toggle('hidden', !active);
            metodeFields.querySelectorAll('select, input').forEach((el) => {
                el.disabled = !active;
            });
        }

        janjiSelect.addEventListener('change', refreshPreview);
        konsultasiInput.addEventListener('input', refreshPreview);
        bayarCheckbox.addEventListener('change', syncBayarFields);

        refreshPreview();
        syncBayarFields();
    })();
</script>
@endif
@endsection
