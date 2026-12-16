/**
 * Halaman Jadwal Dokter: filter (cari, lantai, hari, sesi sore) dan status
 * "buka sekarang" per klinik berdasarkan waktu WIB.
 *
 * Semua kartu sudah dirender server, jadi tanpa JavaScript halaman tetap
 * lengkap. Komponen ini hanya menyembunyikan kartu yang tidak cocok.
 * Filter disinkronkan ke URL (?q=&lantai=&hari=&sore=1) agar bisa dibagikan.
 */
const DAY_NAMES = ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

const normalize = (text) =>
    String(text ?? '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .trim();

const toMinutes = (hhmm) => {
    const [h, m] = hhmm.split(':').map(Number);
    return h * 60 + m;
};

const formatTime = (hhmm) => hhmm.replace(':', '.');

/** Hari (1–7, ISO) dan menit sejak tengah malam, menurut zona Asia/Jakarta. */
function nowInJakarta() {
    const parts = Object.fromEntries(
        new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Jakarta',
            weekday: 'short',
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
        })
            .formatToParts(new Date())
            .map((p) => [p.type, p.value]),
    );
    const weekday = { Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6, Sun: 7 }[parts.weekday];

    return { day: weekday, minutes: Number(parts.hour) * 60 + Number(parts.minute) };
}

export function registerDoctorSchedule(Alpine) {
    Alpine.data('doctorSchedule', (index = []) => ({
        index: Object.fromEntries(index.map((c) => [c.slug, c])),
        q: '',
        floor: 'all',
        day: 0,
        afternoon: false,
        now: nowInJakarta(),

        init() {
            const params = new URLSearchParams(window.location.search);
            this.q = params.get('q') ?? '';
            this.floor = params.get('lantai') ?? 'all';
            this.day = Number(params.get('hari')) || 0;
            this.afternoon = params.get('sore') === '1';

            this.$watch('q', () => this.syncUrl());
            this.$watch('floor', () => this.syncUrl());
            this.$watch('day', () => this.syncUrl());
            this.$watch('afternoon', () => this.syncUrl());

            // Perbarui status buka/tutup tiap menit
            setInterval(() => (this.now = nowInJakarta()), 60_000);
        },

        get today() {
            return this.now.day;
        },

        get terms() {
            return normalize(this.q).split(/\s+/).filter(Boolean);
        },

        get isFiltered() {
            return this.terms.length > 0 || this.floor !== 'all' || this.day !== 0 || this.afternoon;
        },

        matches(slug, { ignoreFloor = false } = {}) {
            const c = this.index[slug];
            if (!c) return true;
            if (!ignoreFloor && this.floor !== 'all' && c.floor !== this.floor) return false;
            if (this.day && !c.days.includes(this.day)) return false;
            if (this.afternoon && !c.afternoon) return false;
            if (this.afternoon && this.day && !this.sessionsOn(slug, this.day).some((s) => s.type === 'sore')) {
                return false;
            }
            return this.terms.every((t) => c.search.includes(t));
        },

        /** Sorot nama dokter yang cocok dengan kata pencarian. */
        hit(name) {
            const n = normalize(name);
            return this.terms.length > 0 && this.terms.every((t) => n.includes(t));
        },

        count(floor = null) {
            return Object.values(this.index).filter(
                (c) => (floor === null || c.floor === floor) && this.matches(c.slug, { ignoreFloor: floor !== null }),
            ).length;
        },

        get total() {
            return Object.keys(this.index).filter((slug) => this.matches(slug)).length;
        },

        floorVisible(floor) {
            return (this.floor === 'all' || this.floor === floor) && this.count(floor) > 0;
        },

        sessionsOn(slug, day) {
            return (this.index[slug]?.sessions ?? []).filter((s) => s.days.includes(day));
        },

        /** Teks jam untuk hari terpilih, mis. "07.00 – 13.00 · Sore 13.00 – 17.00". */
        dayLabel(slug) {
            const list = this.sessionsOn(slug, this.day);
            if (!list.length) return 'Tidak ada jadwal';
            return list.map((s) => (s.type === 'sore' ? `Sore ${s.label}` : s.label)).join(' · ');
        },

        /** Status langsung: buka sekarang / buka nanti hari ini / tutup. */
        status(slug) {
            const { day, minutes } = this.now;
            const today = this.sessionsOn(slug, day).sort((a, b) => toMinutes(a.start) - toMinutes(b.start));

            const current = today.find((s) => minutes >= toMinutes(s.start) && minutes < toMinutes(s.end));
            if (current) {
                const left = toMinutes(current.end) - minutes;
                return {
                    state: left <= 30 ? 'closing' : 'open',
                    text: left <= 30 ? `Segera tutup · ${formatTime(current.end)}` : `Buka · s.d. ${formatTime(current.end)}`,
                };
            }

            const later = today.find((s) => toMinutes(s.start) > minutes);
            if (later) {
                return { state: 'later', text: `Buka hari ini ${formatTime(later.start)}` };
            }

            for (let i = 1; i <= 7; i++) {
                const d = ((day - 1 + i) % 7) + 1;
                const next = this.sessionsOn(slug, d).sort((a, b) => toMinutes(a.start) - toMinutes(b.start))[0];
                if (next) {
                    const when = i === 1 ? 'besok' : DAY_NAMES[d];
                    return { state: 'closed', text: `Tutup · buka ${when} ${formatTime(next.start)}` };
                }
            }

            return { state: 'closed', text: 'Tutup' };
        },

        get openNowCount() {
            return Object.keys(this.index).filter((slug) => ['open', 'closing'].includes(this.status(slug).state))
                .length;
        },

        setDay(day) {
            this.day = this.day === day ? 0 : day;
        },

        reset() {
            this.q = '';
            this.floor = 'all';
            this.day = 0;
            this.afternoon = false;
        },

        syncUrl() {
            const params = new URLSearchParams();
            if (this.q.trim()) params.set('q', this.q.trim());
            if (this.floor !== 'all') params.set('lantai', this.floor);
            if (this.day) params.set('hari', this.day);
            if (this.afternoon) params.set('sore', '1');
            const query = params.toString();
            window.history.replaceState(null, '', query ? `?${query}` : window.location.pathname);
        },
    }));
}
