<div id="cancel-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cancel-modal-title">
    <div data-cancel-backdrop
         class="fixed inset-0 bg-slate-950/50 backdrop-blur-[2px] opacity-0"></div>

    <div data-cancel-card
         class="relative w-full max-w-md rounded-2xl bg-white border border-slate-200/80 p-6 shadow-2xl shadow-slate-950/15 opacity-0">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="cancel-modal-title" class="text-base font-semibold tracking-tight text-slate-900">
                    Konfirmasi Pembatalan Janji Temu
                </h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin membatalkan janji temu ini? Slot yang dibatalkan dapat digunakan kembali oleh pasien lain.
                </p>
            </div>
        </div>

        <dl class="mt-5 rounded-xl bg-slate-50/90 border border-slate-200/80 p-4 space-y-2.5 text-sm">
            <div data-cancel-pasien-row class="hidden justify-between gap-3">
                <dt class="text-slate-500 shrink-0">Pasien</dt>
                <dd data-cancel-pasien class="font-medium text-slate-900 text-right"></dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500 shrink-0">Dokter</dt>
                <dd data-cancel-dokter class="font-medium text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500 shrink-0">Tanggal</dt>
                <dd data-cancel-tanggal class="font-medium text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500 shrink-0">Jam</dt>
                <dd data-cancel-jam class="font-mono text-xs font-medium text-slate-900 text-right">-</dd>
            </div>
        </dl>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button"
                    data-cancel-close
                    class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition cursor-pointer">
                Kembali
            </button>
            <button type="button"
                    data-cancel-confirm
                    class="rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-medium px-4 py-2.5 text-sm transition cursor-pointer shadow-xs">
                Ya, Batalkan
            </button>
        </div>
    </div>
</div>
