function initConfirmModal() {
    const modal = document.getElementById('confirm-modal');

    if (!modal) {
        return;
    }

    const backdrop = modal.querySelector('[data-confirm-backdrop]');
    const card = modal.querySelector('[data-confirm-card]');
    const titleText = modal.querySelector('[data-confirm-title-text]');
    const messageText = modal.querySelector('[data-confirm-message-text]');
    const summaryBox = modal.querySelector('[data-confirm-summary]');
    const closeButtons = modal.querySelectorAll('[data-confirm-close]');
    const confirmButton = modal.querySelector('[data-confirm-submit]');

    if (!backdrop || !card || !confirmButton) {
        return;
    }

    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeForm = null;
    let lastTriggerElement = null;
    let isClosing = false;
    let closeTimeoutId = null;

    const getSummaryItems = (form) => {
        const rawDetails = (form.dataset.confirmDetails || '').trim();

        if (rawDetails !== '') {
            try {
                const parsed = JSON.parse(rawDetails);
                if (Array.isArray(parsed)) {
                    return parsed.filter(
                        (item) =>
                            item &&
                            typeof item.label === 'string' &&
                            item.value !== undefined &&
                            item.value !== null &&
                            String(item.value).trim() !== '',
                    );
                }
            } catch {
                // Abaikan JSON tidak valid dan lanjutkan fallback atribut data standar.
            }
        }

        const legacyFields = [
            { label: 'Pasien', value: (form.dataset.confirmPasien || '').trim(), mono: false },
            { label: 'Dokter', value: (form.dataset.confirmDokter || '').trim(), mono: false },
            { label: 'Tanggal', value: (form.dataset.confirmTanggal || '').trim(), mono: false },
            { label: 'Jam', value: (form.dataset.confirmJam || '').trim(), mono: true },
        ];

        return legacyFields.filter((item) => item.value !== '');
    };

    const populateSummaryRows = (form) => {
        if (!summaryBox) {
            return;
        }

        summaryBox.innerHTML = '';
        const items = getSummaryItems(form);

        if (items.length === 0) {
            summaryBox.classList.add('hidden');
            return;
        }

        items.forEach((item, index) => {
            const row = document.createElement('div');
            row.setAttribute('data-confirm-row', '');
            row.className = 'flex justify-between gap-3';
            row.style.transitionDelay = reducedMotionQuery.matches ? '0ms' : `${80 + index * 55}ms`;

            const dt = document.createElement('dt');
            dt.className = 'text-slate-500 shrink-0';
            dt.textContent = item.label;

            const dd = document.createElement('dd');
            dd.className = item.mono
                ? 'font-mono text-xs font-medium text-slate-900 text-right break-words'
                : 'font-medium text-slate-900 text-right break-words';
            dd.textContent = String(item.value).trim();

            row.appendChild(dt);
            row.appendChild(dd);
            summaryBox.appendChild(row);
        });

        summaryBox.classList.remove('hidden');
    };

    const finishClose = (restoreFocus = true) => {
        if (closeTimeoutId !== null) {
            window.clearTimeout(closeTimeoutId);
            closeTimeoutId = null;
        }

        modal.classList.add('hidden');
        modal.classList.remove('flex', 'is-open', 'is-closing');
        document.body.classList.remove('overflow-hidden');

        modal.querySelectorAll('[data-confirm-row]').forEach((row) => {
            row.style.transitionDelay = '0ms';
        });

        if (restoreFocus && lastTriggerElement instanceof HTMLElement) {
            lastTriggerElement.focus();
        }

        activeForm = null;
        lastTriggerElement = null;
        isClosing = false;
    };

    const openModal = (form) => {
        if (isClosing) {
            finishClose(false);
        }

        activeForm = form;
        lastTriggerElement = document.activeElement instanceof HTMLElement ? document.activeElement : null;

        if (titleText) {
            titleText.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
        }
        if (messageText) {
            messageText.textContent =
                form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        }

        confirmButton.textContent = form.dataset.confirmButton || 'Ya, Lanjutkan';
        confirmButton.disabled = false;

        populateSummaryRows(form);

        modal.classList.remove('hidden', 'is-open', 'is-closing');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        if (reducedMotionQuery.matches) {
            modal.classList.add('is-open');
            confirmButton.focus();
            return;
        }

        // Tambahkan is-open dua frame setelah modal tampil agar transisi masuk CSS selalu berjalan.
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                if (modal.classList.contains('hidden')) {
                    return;
                }

                modal.classList.add('is-open');
                confirmButton.focus();
            });
        });
    };

    const closeModal = () => {
        if (modal.classList.contains('hidden') || isClosing) {
            return;
        }

        if (reducedMotionQuery.matches) {
            finishClose(true);
            return;
        }

        isClosing = true;
        modal.classList.remove('is-open');
        modal.classList.add('is-closing');

        const onTransitionEnd = (event) => {
            if (event.target !== card || event.propertyName !== 'opacity') {
                return;
            }

            card.removeEventListener('transitionend', onTransitionEnd);
            finishClose(true);
        };

        card.addEventListener('transitionend', onTransitionEnd);
        closeTimeoutId = window.setTimeout(() => {
            card.removeEventListener('transitionend', onTransitionEnd);
            finishClose(true);
        }, 220);
    };

    document.addEventListener('submit', (event) => {
        const target = event.target;

        if (!(target instanceof HTMLFormElement) || !target.hasAttribute('data-confirm')) {
            return;
        }

        event.preventDefault();
        openModal(target);
    });

    backdrop.addEventListener('click', closeModal);

    closeButtons.forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    confirmButton.addEventListener('click', () => {
        if (!activeForm || isClosing) {
            return;
        }

        confirmButton.disabled = true;
        HTMLFormElement.prototype.submit.call(activeForm);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initConfirmModal);
} else {
    initConfirmModal();
}
