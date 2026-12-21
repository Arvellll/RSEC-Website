/**
 * Animasi angka "menghitung naik" saat elemen pertama kali terlihat di layar.
 *
 * Markup: <span data-count-up="170">170</span>
 * Angka akhir sudah ada di HTML, jadi tanpa JS (atau bagi pembaca layar dan
 * mesin pencari) nilainya tetap benar. Dilewati bila pengguna memilih
 * "kurangi gerakan" di sistem operasinya.
 */
const DURATION = 1600;
const format = new Intl.NumberFormat('id-ID');
const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

function animate(el) {
    const target = Number(el.dataset.countUp);
    const start = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - start) / DURATION, 1);
        el.textContent = format.format(Math.round(target * easeOutCubic(progress)));
        if (progress < 1) requestAnimationFrame(tick);
    };

    el.textContent = format.format(0);
    requestAnimationFrame(tick);
}

export function initCountUp() {
    const items = document.querySelectorAll('[data-count-up]');
    if (!items.length || !('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            animate(entry.target);
        });
    }, { threshold: 0.6 });

    items.forEach((el) => observer.observe(el));
}
