const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

function pad(n) {
    return String(n).padStart(2, '0');
}

function iso(y, m, d) {
    return `${y}-${pad(m)}-${pad(d)}`;
}

function parse(s) {
    if (!s) return null;
    const [y, m, d] = s.split('-').map(Number);
    return { y, m, d };
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('kalender', (awal, maks) => ({
        open: false,
        nilai: awal || '',
        maks: maks || '',
        tampil: null,

        init() {
            const p = parse(this.nilai);
            const sekarang = new Date();
            this.tampil = p
                ? { y: p.y, m: p.m }
                : { y: sekarang.getFullYear(), m: sekarang.getMonth() + 1 };
        },

        get judul() {
            return `${BULAN[this.tampil.m - 1]} ${this.tampil.y}`;
        },

        get tampilanNilai() {
            const p = parse(this.nilai);
            return p ? `${pad(p.d)}/${pad(p.m)}/${p.y}` : '';
        },

        get kisi() {
            const { y, m } = this.tampil;
            const offset = (new Date(y, m - 1, 1).getDay() + 6) % 7;
            const jumlah = new Date(y, m, 0).getDate();
            const sel = [];
            for (let i = 0; i < offset; i++) sel.push(null);
            for (let d = 1; d <= jumlah; d++) sel.push(d);
            while (sel.length % 7) sel.push(null);
            return sel;
        },

        isTerpilih(d) {
            const p = parse(this.nilai);
            return d !== null && p && p.y === this.tampil.y && p.m === this.tampil.m && p.d === d;
        },

        isNonaktif(d) {
            if (d === null) return true;
            const s = iso(this.tampil.y, this.tampil.m, d);
            return this.maks !== '' && s > this.maks;
        },

        geser(n) {
            let m = this.tampil.m + n;
            let y = this.tampil.y;
            if (m < 1) { m = 12; y--; }
            if (m > 12) { m = 1; y++; }
            this.tampil = { y, m };
        },

        kirim(value) {
            this.nilai = value;
            this.open = false;
            this.$dispatch('tanggal-pilih', { value });
        },

        pilih(d) {
            if (this.isNonaktif(d)) return;
            this.kirim(iso(this.tampil.y, this.tampil.m, d));
        },

        hapus() {
            this.kirim('');
        },

        reset() {
            this.nilai = '';
            this.open = false;
            this.init();
        },

        hariIni() {
            const t = new Date();
            const s = iso(t.getFullYear(), t.getMonth() + 1, t.getDate());
            this.tampil = { y: t.getFullYear(), m: t.getMonth() + 1 };
            this.kirim(s);
        },
    }));
});