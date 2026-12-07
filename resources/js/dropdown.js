document.addEventListener('alpine:init', () => {
    window.Alpine.data('dropdownBarang', (daftar, awal, wireProp = 'id_barang') => ({
        daftar,
        open: false,
        cari: '',
        id: awal,
        wireProp,

        get hasil() {
            const q = this.cari.trim().toLowerCase();
            return q === ''
                ? this.daftar
                : this.daftar.filter((b) => b.label.toLowerCase().includes(q));
        },

        get terpilih() {
            return this.daftar.find((b) => b.id == this.id) ?? null;
        },

        buka() {
            this.open = !this.open;
            if (this.open) {
                this.$nextTick(() => this.$refs.cari?.focus());
            }
        },

        tutup() {
            this.open = false;
            this.cari = '';
        },

        pilih(b) {
            this.id = b.id;
            this.tutup();
            this.$wire.set(this.wireProp, b.id);
        },
    }));

    window.Alpine.data('dropdownSederhana', (daftar, awal) => ({
        daftar,
        open: false,
        id: awal,

        get terpilih() {
            return this.daftar.find((b) => b.id == this.id) ?? this.daftar[0];
        },

        pilih(b) {
            this.id = b.id;
            this.open = false;
            this.$dispatch('dd-pilih', { id: b.id });
        },
    }));
});