/**
 * Jendela pencarian situs ("Anda cari apa?").
 *
 * - Dibuka dari tombol mana pun dengan @click="$store.search.show($el)",
 *   atau pintasan Ctrl/⌘ + K.
 * - Indeks (dokter, klinik, layanan, berita) diambil sekali dari
 *   /cari/indeks.json saat jendela pertama kali dibuka.
 * - Pencarian berjalan di browser: setiap kata harus cocok, judul yang
 *   diawali kata kunci diurutkan lebih dulu.
 */

const GROUPS = [
    { type: 'dokter', label: 'Dokter' },
    { type: 'klinik', label: 'Klinik' },
    { type: 'layanan', label: 'Layanan' },
    { type: 'berita', label: 'Berita' },
];

const PER_GROUP = 6;

const normalize = (text) =>
    text
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();

export function registerSiteSearch(Alpine) {
    Alpine.store('search', {
        open: false,
        query: '',
        items: null,
        loading: false,
        failed: false,
        active: -1,
        trigger: null,
        url: null,

        show(trigger = null) {
            this.trigger = trigger;
            this.open = true;
            document.documentElement.classList.add('search-open');
            this.load();
        },

        hide() {
            this.open = false;
            this.active = -1;
            document.documentElement.classList.remove('search-open');
            // Kembalikan fokus ke tombol yang membuka jendela
            this.trigger?.focus?.();
        },

        async load() {
            if (this.items || this.loading || !this.url) return;

            this.loading = true;
            this.failed = false;

            try {
                const response = await fetch(this.url, { headers: { Accept: 'application/json' } });
                const data = await response.json();
                this.items = data.items.map((item) => ({ ...item, _title: normalize(item.title) }));
            } catch {
                this.failed = true;
            } finally {
                this.loading = false;
            }
        },

        // Diisi ulang oleh Alpine.effect di bawah setiap kali query/items berubah
        terms: [],
        groups: [],
        flat: [],
        total: 0,

        compute() {
            const terms = normalize(this.query).split(/\s+/).filter(Boolean);
            this.terms = terms;

            if (!terms.length || !this.items) {
                this.groups = [];
                this.flat = [];
                this.total = 0;
                return;
            }

            const first = terms[0];
            const matches = this.items
                .filter((item) => terms.every((term) => item.keywords.includes(term)))
                .map((item) => ({
                    ...item,
                    score: item._title.startsWith(first) ? 0 : item._title.includes(` ${first}`) ? 1 : 2,
                }));

            let index = 0;
            this.groups = GROUPS.map((group) => {
                const items = matches
                    .filter((item) => item.type === group.type)
                    .sort((a, b) => a.score - b.score || a.title.localeCompare(b.title, 'id'));

                return {
                    ...group,
                    total: items.length,
                    // _index: posisi pada daftar datar, untuk navigasi panah
                    items: items.slice(0, PER_GROUP).map((item) => ({ ...item, _index: index++ })),
                };
            }).filter((group) => group.total > 0);

            this.flat = this.groups.flatMap((group) => group.items);
            this.total = matches.length;
        },

        move(step) {
            const count = this.flat.length;
            if (!count) return;
            this.active = (this.active + step + count) % count;
            document.getElementById(`search-result-${this.active}`)?.scrollIntoView({ block: 'nearest' });
        },

        suggest(text) {
            this.query = text;
            this.active = -1;
        },

        clear() {
            this.query = '';
            this.active = -1;
        },
    });

    const store = Alpine.store('search');
    Alpine.effect(() => {
        // Baca agar effect ikut berjalan saat keduanya berubah
        store.query;
        store.items;
        store.compute();
    });

    // Ctrl/⌘ + K membuka jendela pencarian dari halaman mana pun
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            const store = Alpine.store('search');
            store.open ? store.hide() : store.show(document.activeElement);
        }
    });
}
