<div id="confirm-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="confirm-modal-title"
     aria-describedby="confirm-modal-message">
    <div data-confirm-backdrop
         class="fixed inset-0 bg-slate-950/50 backdrop-blur-[2px]"></div>

    <div data-confirm-card
         class="relative w-full max-w-md rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-2xl shadow-slate-950/15">
        <div class="flex items-start gap-3.5 sm:gap-4">
            <div data-confirm-icon
                 class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="confirm-modal-title"
                    data-confirm-title-text
                    class="text-base font-semibold tracking-tight text-slate-900">
                    Konfirmasi Tindakan
                </h3>
                <p id="confirm-modal-message"
                   data-confirm-message-text
                   class="text-xs sm:text-[13px] text-slate-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>
            </div>
        </div>

        <dl data-confirm-summary
            class="mt-5 hidden rounded-xl bg-slate-50/90 border border-slate-200/80 p-3.5 sm:p-4 space-y-2.5 text-sm"></dl>

        <div class="mt-6 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
            <button type="button"
                    data-confirm-close
                    class="confirm-modal-btn w-full sm:w-auto rounded-xl border border-slate-300 bg-white hover:bg-slate-50 hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 active:scale-95 text-slate-700 font-medium px-4 py-2.5 text-sm transition-all duration-150 cursor-pointer">
                Kembali
            </button>
            <button type="button"
                    data-confirm-submit
                    class="confirm-modal-btn w-full sm:w-auto rounded-xl bg-rose-600 hover:bg-rose-700 hover:shadow-lg hover:shadow-rose-600/30 hover:-translate-y-0.5 active:translate-y-0 active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed text-white font-medium px-4 py-2.5 text-sm transition-all duration-150 cursor-pointer shadow-xs">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
