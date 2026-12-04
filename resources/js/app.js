import { animate } from 'motion';

function initCancelAppointmentModal() {
    const modal = document.getElementById('cancel-modal');

    if (!modal) {
        return;
    }

    const backdrop = modal.querySelector('[data-cancel-backdrop]');
    const card = modal.querySelector('[data-cancel-card]');
    const pasienRow = modal.querySelector('[data-cancel-pasien-row]');
    const pasienText = modal.querySelector('[data-cancel-pasien]');
    const dokterText = modal.querySelector('[data-cancel-dokter]');
    const tanggalText = modal.querySelector('[data-cancel-tanggal]');
    const jamText = modal.querySelector('[data-cancel-jam]');
    const closeButtons = modal.querySelectorAll('[data-cancel-close]');
    const confirmButton = modal.querySelector('[data-cancel-confirm]');

    if (!backdrop || !card || !confirmButton) {
        return;
    }

    let activeForm = null;
    let isClosing = false;

    const openModal = (form) => {
        if (isClosing) {
            return;
        }

        activeForm = form;

        const pasienNama = (form.dataset.pasien || '').trim();
        if (pasienRow && pasienText) {
            if (pasienNama !== '') {
                pasienText.textContent = pasienNama;
                pasienRow.classList.remove('hidden');
                pasienRow.classList.add('flex');
            } else {
                pasienText.textContent = '';
                pasienRow.classList.add('hidden');
                pasienRow.classList.remove('flex');
            }
        }

        if (dokterText) {
            dokterText.textContent = form.dataset.dokter || '-';
        }
        if (tanggalText) {
            tanggalText.textContent = form.dataset.tanggal || '-';
        }
        if (jamText) {
            jamText.textContent = form.dataset.jam || '-';
        }

        confirmButton.disabled = false;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        animate(backdrop, { opacity: [0, 1] }, { duration: 0.2, ease: 'easeOut' });
        animate(
            card,
            { opacity: [0, 1], scale: [0.92, 1], y: [8, 0] },
            { type: 'spring', stiffness: 420, damping: 28 },
        );

        closeButtons[0]?.focus();
    };

    const closeModal = async () => {
        if (modal.classList.contains('hidden') || isClosing) {
            return;
        }

        isClosing = true;

        await Promise.all([
            animate(backdrop, { opacity: [1, 0] }, { duration: 0.16, ease: 'easeIn' }),
            animate(card, { opacity: [1, 0], scale: [1, 0.94], y: [0, 6] }, { duration: 0.16, ease: 'easeIn' }),
        ]);

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        activeForm = null;
        isClosing = false;
    };

    document.addEventListener('submit', (event) => {
        const target = event.target;

        if (!(target instanceof HTMLFormElement) || !target.matches('form[data-cancel-appointment]')) {
            return;
        }

        event.preventDefault();
        openModal(target);
    });

    backdrop.addEventListener('click', () => {
        void closeModal();
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            void closeModal();
        });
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
            void closeModal();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCancelAppointmentModal);
} else {
    initCancelAppointmentModal();
}
