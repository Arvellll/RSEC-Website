/**
 * Pengaturan aksesibilitas: ukuran teks & kontras tinggi.
 *
 * Nilai disimpan di localStorage dan diterapkan sebagai atribut data-* di
 * <html>. Skrip kecil di <head> (layouts/app.blade.php) menerapkan nilai
 * tersimpan sebelum halaman dirender agar tidak terjadi kedipan.
 */
const STORAGE_KEY = 'rsec-a11y';
const SIZES = ['md', 'lg', 'xl'];

function load() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) ?? {};
    } catch {
        return {};
    }
}

export function registerA11yStore(Alpine) {
    const saved = load();

    Alpine.store('a11y', {
        size: SIZES.includes(saved.size) ? saved.size : 'md',
        highContrast: saved.highContrast === true,

        setSize(size) {
            if (!SIZES.includes(size)) return;
            this.size = size;
            this.apply();
        },

        toggleContrast() {
            this.highContrast = !this.highContrast;
            this.apply();
        },

        reset() {
            this.size = 'md';
            this.highContrast = false;
            this.apply();
        },

        apply() {
            const root = document.documentElement;

            if (this.size === 'md') {
                delete root.dataset.textSize;
            } else {
                root.dataset.textSize = this.size;
            }

            if (this.highContrast) {
                root.dataset.contrast = 'high';
            } else {
                delete root.dataset.contrast;
            }

            try {
                localStorage.setItem(
                    STORAGE_KEY,
                    JSON.stringify({ size: this.size, highContrast: this.highContrast }),
                );
            } catch {
                // localStorage bisa diblokir (mode privat); pengaturan tetap berlaku di halaman ini.
            }
        },
    });
}
