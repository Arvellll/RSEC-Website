// Formulir janji temu dokter: klinik → dokter → tanggal → jam (slot dari server).
const DAY_NAMES = ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

export function registerAppointment(Alpine) {
    Alpine.data('appointmentForm', (state) => ({
        clinics: state.clinics,
        dates: state.dates,
        clinic: '',
        doctor: '',
        date: '',
        time: '',
        status: state.old.status || 'baru',
        slots: [],
        loading: false,
        loadError: '',
        _request: 0,

        init() {
            // Kembalikan pilihan setelah validasi gagal, atau dari tautan ?klinik=&dokter=
            const owner = this.clinics.find((c) => c.doctors.some((d) => d.id === state.old.doctor));
            this.clinic = owner?.slug || (this.clinics.some((c) => c.slug === state.old.clinic) ? state.old.clinic : '');
            this.doctor = owner ? state.old.doctor : '';

            if (this.doctor && state.old.date) {
                this.date = state.old.date;
                this.loadSlots(state.old.time);
            }
        },

        get doctors() {
            return this.clinicObj()?.doctors || [];
        },

        clinicObj() {
            return this.clinics.find((c) => c.slug === this.clinic);
        },

        doctorObj() {
            return this.doctors.find((d) => d.id === this.doctor);
        },

        dayNames(days) {
            return days.map((d) => DAY_NAMES[d]).join(', ');
        },

        worksOn(d) {
            return !!this.doctorObj()?.days.includes(d.day);
        },

        dateLong() {
            return this.dates.find((d) => d.value === this.date)?.long || '';
        },

        pickClinic() {
            this.doctor = this.doctors.length === 1 ? this.doctors[0].id : '';
            this.pickDoctor();
        },

        pickDoctor() {
            this.date = '';
            this.time = '';
            this.slots = [];
        },

        async loadSlots(keepTime = '') {
            this.time = '';
            this.slots = [];
            this.loadError = '';
            if (!this.doctor || !this.date) return;

            const id = ++this._request;
            this.loading = true;

            try {
                const url = `${state.slotUrl}?dokter=${encodeURIComponent(this.doctor)}&tanggal=${this.date}`;
                const res = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(res.status);
                const data = await res.json();
                if (id !== this._request) return; // jawaban lama, abaikan

                this.slots = data.slots;
                if (keepTime && this.slots.some((s) => s.time === keepTime && s.remaining > 0)) {
                    this.time = keepTime;
                }
            } catch {
                if (id === this._request) {
                    this.loadError = 'Jam praktik gagal dimuat. Periksa koneksi lalu pilih tanggal lagi.';
                }
            } finally {
                if (id === this._request) this.loading = false;
            }
        },
    }));
}
