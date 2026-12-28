/* ==========================================================================
   WASTU LIBRARY — ADMIN DASHBOARD INTERACTIONS
   ========================================================================== */

(function () {
    'use strict';

    // Mobile sidebar drawer
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('adminOverlay');
    const openBtn = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    function setSidebar(open) {
        if (!sidebar || !overlay) return;
        sidebar.classList.toggle('is-open', open);
        overlay.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }

    if (openBtn) openBtn.addEventListener('click', () => setSidebar(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setSidebar(false));
    if (overlay) overlay.addEventListener('click', () => setSidebar(false));

    // Modals
    function openModal(modal) {
        if (!modal) return;
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        const focusEl = modal.querySelector('button, [href], input');
        if (focusEl) focusEl.focus();
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            openModal(document.getElementById(btn.getAttribute('data-modal-open')));
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.closest('.modal-backdrop')));
    });

    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeModal(backdrop);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setSidebar(false);
            document.querySelectorAll('.modal-backdrop.is-open').forEach(closeModal);
        }
    });

    // Confirmation modal for destructive/state-changing forms
    let pendingForm = null;
    const confirmModal = document.getElementById('adminConfirmModal');
    const confirmTitle = document.getElementById('adminConfirmTitle');
    const confirmText = document.getElementById('adminConfirmText');
    const confirmSubmit = document.getElementById('adminConfirmSubmit');

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirmModal || form.dataset.confirmed === 'true') return;
            e.preventDefault();
            pendingForm = form;
            if (confirmTitle) confirmTitle.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi';
            if (confirmText) confirmText.textContent = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
            if (confirmSubmit) {
                confirmSubmit.textContent = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
                const variant = form.getAttribute('data-confirm-variant') || 'primary';
                confirmSubmit.className = 'btn btn-' + variant;
            }
            openModal(confirmModal);
        });
    });

    if (confirmSubmit) {
        confirmSubmit.addEventListener('click', () => {
            if (!pendingForm) return;
            pendingForm.dataset.confirmed = 'true';
            const f = pendingForm;
            pendingForm = null;
            closeModal(confirmModal);
            f.submit();
        });
    }

    // Live cover image preview on file input
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = document.getElementById(input.getAttribute('data-preview-target'));
            if (!target) return;
            const file = input.files && input.files[0];
            if (!file) return;
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                target.innerHTML = '';
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.alt = 'Pratinjau sampul';
                target.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });

    // Toast auto-dismiss
    document.querySelectorAll('.toast[data-auto-dismiss]').forEach((el) => {
        const ms = Number(el.getAttribute('data-auto-dismiss')) || 4500;
        const close = el.querySelector('.toast-close');
        const remove = () => {
            if (el.classList.contains('is-hiding')) return;
            el.classList.add('is-hiding');
            setTimeout(() => el.remove(), 240);
        };
        if (close) close.addEventListener('click', remove);
        if (ms > 0) setTimeout(remove, ms);
    });
})();
