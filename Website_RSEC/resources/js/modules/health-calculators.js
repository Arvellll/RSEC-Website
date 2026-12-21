// Kalkulator BMI, kebutuhan kalori, dan taksiran persalinan (HPL).
// Semua hitungan di browser; tidak ada data yang dikirim ke server.
const DAY = 86400000;

const fmtDate = (d) =>
    d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

const fmtNum = (n, digits = 0) =>
    n.toLocaleString('id-ID', { minimumFractionDigits: digits, maximumFractionDigits: digits });

// Tanggal lokal "YYYY-MM-DD" tanpa geser zona waktu
const isoLocal = (d) =>
    `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;

const parseLocal = (s) => {
    const [y, m, d] = s.split('-').map(Number);
    return new Date(y, m - 1, d);
};

export function registerHealthCalculators(Alpine) {
    Alpine.data('healthCalculators', (tabs) => ({
        tabs,
        tab: tabs.includes(location.hash.slice(1)) ? location.hash.slice(1) : tabs[0],

        bmi: { weight: null, height: null },
        cal: { gender: 'P', age: null, weight: null, height: null, activity: 1.375 },
        hpl: { lmp: '', cycle: 28 },

        activities: [
            { value: 1.2, label: 'Jarang bergerak (kerja duduk)' },
            { value: 1.375, label: 'Ringan (olahraga 1–3×/minggu)' },
            { value: 1.55, label: 'Sedang (olahraga 3–5×/minggu)' },
            { value: 1.725, label: 'Berat (olahraga 6–7×/minggu)' },
            { value: 1.9, label: 'Sangat berat (kerja fisik berat)' },
        ],

        today: isoLocal(new Date()),
        minLmp: isoLocal(new Date(Date.now() - 44 * 7 * DAY)),

        init() {
            window.addEventListener('hashchange', () => {
                const key = location.hash.slice(1);
                if (this.tabs.includes(key)) this.tab = key;
            });
        },

        show(key) {
            this.tab = key;
            history.replaceState(null, '', `#${key}`);
        },

        step(dir) {
            const i = (this.tabs.indexOf(this.tab) + dir + this.tabs.length) % this.tabs.length;
            this.show(this.tabs[i]);
            this.$nextTick(() => document.getElementById(`tab-${this.tab}`)?.focus());
        },

        bmiResult() {
            const { weight: w, height: h } = this.bmi;
            if (!(w >= 20 && w <= 300 && h >= 100 && h <= 250)) return null;

            const m = h / 100;
            const v = w / (m * m);
            const [label, tone] =
                v < 17 ? ['Kurus (kekurangan berat badan tingkat berat)', 'under']
                : v < 18.5 ? ['Kurus (kekurangan berat badan tingkat ringan)', 'under']
                : v <= 25 ? ['Normal', 'normal']
                : v <= 27 ? ['Gemuk (kelebihan berat badan tingkat ringan)', 'over']
                : ['Obesitas (kelebihan berat badan tingkat berat)', 'obese'];

            // Skala 14–32 dipetakan ke 0–100%
            const position = Math.min(100, Math.max(0, ((v - 14) / 18) * 100));

            return {
                value: fmtNum(v, 1),
                label,
                tone,
                position,
                ideal: `${fmtNum(18.5 * m * m, 1)} – ${fmtNum(25 * m * m, 1)} kg`,
            };
        },

        calResult() {
            const { gender, age, weight: w, height: h, activity } = this.cal;
            if (!(age >= 18 && age <= 80 && w >= 30 && w <= 300 && h >= 120 && h <= 250)) return null;

            const bmr = 10 * w + 6.25 * h - 5 * age + (gender === 'L' ? 5 : -161);
            const maintain = bmr * activity;
            const floor = gender === 'L' ? 1500 : 1200; // batas aman tanpa pengawasan dokter
            const round = (n) => fmtNum(Math.round(n / 10) * 10);

            return {
                bmr: round(bmr),
                maintain: round(maintain),
                lose: round(Math.max(floor, maintain - 500)),
                gain: round(maintain + 300),
            };
        },

        hplResult() {
            const { lmp, cycle } = this.hpl;
            if (!lmp || !(cycle >= 21 && cycle <= 45)) return null;

            // HPHT disesuaikan: siklus lebih panjang dari 28 hari menggeser ovulasi
            const start = new Date(parseLocal(lmp).getTime() + (cycle - 28) * DAY);
            const now = parseLocal(this.today);
            const days = Math.round((now - start) / DAY);
            if (parseLocal(lmp) > now || days > 44 * 7) return null;

            const at = (week) => fmtDate(new Date(start.getTime() + week * 7 * DAY));
            const weeks = Math.max(0, Math.floor(days / 7));
            const rest = Math.max(0, days % 7);
            const trimester = weeks < 14 ? 1 : weeks < 28 ? 2 : 3;

            return {
                due: at(40),
                age: days < 0 ? 'Belum terhitung' : `Usia kehamilan ${weeks} minggu ${rest} hari · trimester ${trimester}`,
                progress: Math.min(100, Math.max(0, (days / 280) * 100)),
                t2: at(14),
                t3: at(28),
                term: at(37),
            };
        },
    }));
}
