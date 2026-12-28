// Pendaftaran hemodialisa: denah bed, bed terisi dikunci sesuai hari + sesi yang dipilih.
// Data bed terisi masih dari config (DEMO), belum dari SIMRS.
export function registerHemodialysisBeds(Alpine) {
    Alpine.data('hdBeds', (state) => ({
        taken: state.taken,
        zones: state.zones,
        schedule: state.old.schedule || '',
        shift: state.old.shift || '',
        bed: state.old.bed || '',

        init() {
            // Bed pilihan lama bisa jadi sudah terisi di jadwal baru: kosongkan.
            const drop = () => {
                if (this.isTaken(this.bed)) this.bed = '';
            };
            drop();
            this.$watch('key', drop);
        },

        get key() {
            return this.schedule && this.shift ? `${this.schedule}|${this.shift}` : '';
        },

        get summary() {
            const zone = this.zones[this.bed] === 'isolasi' ? 'Ruang isolasi' : 'Ruang reguler';
            const when = this.key ? ` · ${state.schedules[this.schedule]}, sesi ${state.shifts[this.shift].toLowerCase()}` : '';
            return zone + when;
        },

        isTaken(id) {
            return Boolean(this.key) && (this.taken[this.key] || []).includes(id);
        },

        freeIn(ids) {
            return ids.filter((id) => !this.isTaken(id)).length;
        },
    }));
}
