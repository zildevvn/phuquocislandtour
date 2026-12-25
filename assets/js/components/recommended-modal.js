function initBookingModals() {
    const openButtons = document.querySelectorAll('[data-vm-modal-open]');
    if (!openButtons.length) return;

    let activeModal = null;
    let lastFocused = null;

    const closeModal = () => {
        if (!activeModal) return;
        activeModal.setAttribute('aria-hidden', 'true');
        activeModal.setAttribute('hidden', '');
        document.body.classList.remove('vm-booking-modal-open');
        const toFocus = lastFocused;
        activeModal = null;
        lastFocused = null;
        if (toFocus && typeof toFocus.focus === 'function') {
            toFocus.focus();
        }
    };

    const openModal = (modalId, trigger) => {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        if (activeModal && activeModal !== modal) {
            closeModal();
        }
        lastFocused = trigger || document.activeElement;
        activeModal = modal;
        modal.removeAttribute('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('vm-booking-modal-open');

        const closeBtn = modal.querySelector('[data-vm-modal-close]');
        if (closeBtn && typeof closeBtn.focus === 'function') {
            closeBtn.focus();
        }
    };

    openButtons.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const modalId = btn.getAttribute('data-vm-modal-open');
            if (modalId) {
                openModal(modalId, btn);
            }
        });
    });

    document.querySelectorAll('.vm-booking-modal [data-vm-modal-close]').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            closeModal();
        });
    });

    document.addEventListener('keydown', (e) => {
        if (activeModal && (e.key === 'Escape' || e.key === 'Esc')) {
            e.preventDefault();
            closeModal();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBookingModals);
} else {
    initBookingModals();
}
