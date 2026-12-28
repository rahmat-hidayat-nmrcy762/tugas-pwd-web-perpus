/* ==========================================================================
   WASTU LIBRARY — ISOLATED LATEST NAVBAR & HERO INTERACTIONS
   ========================================================================== */

(function () {
    'use strict';

    const header = document.getElementById('siteHeader');
    if (header) {
        const updateHeader = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    const drawer = document.getElementById('mobileDrawer');
    const drawerBackdrop = document.getElementById('drawerBackdrop');
    const openBtn = document.getElementById('mobileMenuBtn');
    const closeBtn = document.getElementById('mobileMenuClose');

    function setDrawer(open) {
        if (!drawer || !drawerBackdrop) return;
        drawer.classList.toggle('is-open', open);
        drawerBackdrop.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
        if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', () => setDrawer(false));
    if (drawer) {
        drawer.querySelectorAll('a[href^="#"], a[href*="index.php#"]').forEach((link) => {
            link.addEventListener('click', () => setDrawer(false));
        });
    }

    const dropdowns = document.querySelectorAll('[data-wl-dropdown]');
    dropdowns.forEach((dd) => {
        const toggle = dd.querySelector('[data-wl-dropdown-toggle]');
        if (!toggle) return;
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = dd.classList.contains('is-open');
            dropdowns.forEach((other) => {
                other.classList.remove('is-open');
                const t = other.querySelector('[data-wl-dropdown-toggle]');
                if (t) t.setAttribute('aria-expanded', 'false');
            });
            dd.classList.toggle('is-open', !isOpen);
            toggle.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', () => {
        dropdowns.forEach((dd) => {
            dd.classList.remove('is-open');
            const t = dd.querySelector('[data-wl-dropdown-toggle]');
            if (t) t.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setDrawer(false);
            dropdowns.forEach((dd) => dd.classList.remove('is-open'));
        }
    });
})();
