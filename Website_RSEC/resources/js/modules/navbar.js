/**
 * Navbar: bayangan saat halaman di-scroll, dan menutup menu mobile
 * secara otomatis bila layar diperbesar ke ukuran desktop.
 */
export function initNavbar() {
    const navbar = document.querySelector('[data-site-navbar]');

    if (navbar) {
        // Sentinel 1px di atas halaman: lebih hemat daripada event scroll.
        const sentinel = document.createElement('div');
        sentinel.setAttribute('aria-hidden', 'true');
        sentinel.style.cssText = 'position:absolute;top:0;height:1px;width:1px;';
        document.body.prepend(sentinel);

        new IntersectionObserver(([entry]) => {
            navbar.classList.toggle('is-scrolled', !entry.isIntersecting);
        }).observe(sentinel);
    }

    const menuEl = document.getElementById('mobileMenu');

    if (menuEl && window.bootstrap?.Offcanvas) {
        const desktop = window.matchMedia('(min-width: 1200px)');

        desktop.addEventListener('change', (event) => {
            if (event.matches) {
                window.bootstrap.Offcanvas.getInstance(menuEl)?.hide();
            }
        });
    }
}
