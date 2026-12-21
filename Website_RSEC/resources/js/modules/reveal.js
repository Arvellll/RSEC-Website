/**
 * Elemen halaman muncul halus (naik + memudar) saat digulir ke layar.
 *
 * Otomatis untuk setiap <section> di dalam <main>, tanpa perlu menandai HTML:
 * - isi daftar/grid (kartu, layanan, berita, langkah…) muncul berurutan;
 * - blok lain di dalam .container muncul sebagai satu kesatuan.
 * Tambah data-reveal="off" pada elemen untuk mengecualikannya.
 *
 * Aman: elemen yang sudah terlihat saat halaman dibuka tidak disembunyikan
 * (tanpa kedip), tanpa JS semuanya tampil normal, dan dilewati bila pengguna
 * memilih "kurangi gerakan".
 */
const GROUPS = [
    'ul[class]',
    'ol[class]',
    '.news-grid',
    '.svc-points__grid',
    '.svc-clinic-grid',
    '.about-values__grid',
    '.about-more__grid',
    '.stats__grid',
].join(',');

// Area interaktif yang isinya diatur Alpine/JS: jangan diutak-atik
const SKIP = '[data-reveal="off"], .visually-hidden, form, [x-data], .form-grid, .slot-grid, .choice-grid, .date-strip, table, .breadcrumb-rs';

const STAGGER = 80;
const MAX_STEPS = 6;

function collectTargets(root) {
    const targets = [];

    root.querySelectorAll(':scope section .container > *').forEach((block) => {
        if (block.closest(SKIP) || block.matches('.page-hero *')) return;

        const groups = block.matches(GROUPS) ? [block] : [...block.querySelectorAll(GROUPS)];
        const lists = groups.filter((g) => !g.closest(SKIP) && g.children.length > 1
            && !groups.some((other) => other !== g && other.contains(g)));

        if (lists.length) {
            // Bagian di luar daftar (judul, paragraf) tetap muncul sebagai blok
            if (!lists.includes(block)) {
                [...block.children].forEach((child) => {
                    if (!lists.some((list) => child === list || child.contains(list))) targets.push([child, 0]);
                });
            }
            lists.forEach((list) => [...list.children].forEach((item, i) => targets.push([item, i])));
        } else {
            targets.push([block, 0]);
        }
    });

    return targets;
}

export function initReveal() {
    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const main = document.querySelector('main');
    if (!main) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            const el = entry.target;
            el.classList.add('is-visible');
            // Bersihkan setelah selesai agar tidak menyisakan transform
            const cleanup = (event) => {
                if (event.target !== el || event.propertyName !== 'transform') return;
                el.removeEventListener('transitionend', cleanup);
                el.classList.remove('reveal', 'is-visible');
                el.style.removeProperty('--reveal-delay');
            };
            el.addEventListener('transitionend', cleanup);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    const fold = window.innerHeight;

    collectTargets(main).forEach(([el, index]) => {
        if (el.matches(SKIP) || el.classList.contains('reveal')) return;
        if (el.getBoundingClientRect().top < fold) return; // sudah terlihat: biarkan

        el.classList.add('reveal');
        el.style.setProperty('--reveal-delay', `${Math.min(index, MAX_STEPS) * STAGGER}ms`);
        observer.observe(el);
    });
}
