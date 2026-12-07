const NAMA_TEMA = {
    gelap: { standar: 'lab-gelap', lembut: 'lab-gelap-lembut' },
    terang: { standar: 'lab-terang', lembut: 'lab-terang-lembut' },
};

const PALET = {
    'lab-gelap': {
        masuk: '#4ade80', keluar: '#f87171', netral: '#64748b',
        latar: '#151b18', teks: '#9fb0a6', teksKuat: '#e6efe9',
        grid: 'rgba(159,176,166,0.12)', tooltip: '#232c27',
        donut: ['#4ade80', '#60a5fa', '#facc15', '#f87171', '#a78bfa', '#2dd4bf', '#fb923c'],
    },
    'lab-terang': {
        masuk: '#16a34a', keluar: '#dc2626', netral: '#94a3b8',
        latar: '#ffffff', teks: '#5b6b62', teksKuat: '#14201a',
        grid: 'rgba(20,32,26,0.08)', tooltip: '#ffffff',
        donut: ['#16a34a', '#2563eb', '#ca8a04', '#dc2626', '#7c3aed', '#0d9488', '#ea580c'],
    },
    'lab-gelap-lembut': {
        masuk: '#8fd19e', keluar: '#e8a087', netral: '#6f6a5a',
        latar: '#1d1c19', teks: '#aba58f', teksKuat: '#e9e3d3',
        grid: 'rgba(171,165,143,0.12)', tooltip: '#2b2922',
        donut: ['#8fd19e', '#8fb4d9', '#e6cf7a', '#e8a087', '#b7a6d9', '#86c9bf', '#e7b58a'],
    },
    'lab-terang-lembut': {
        masuk: '#2f855a', keluar: '#b5563a', netral: '#a8a48f',
        latar: '#fffdf6', teks: '#6b6a5c', teksKuat: '#2a2a24',
        grid: 'rgba(42,42,36,0.08)', tooltip: '#fffdf6',
        donut: ['#2f855a', '#3b6ea5', '#b7860b', '#b5563a', '#6b5aa0', '#2f7f78', '#b7642b'],
    },
};

function baca(kunci, nilaiDefault) {
    try {
        return localStorage.getItem(kunci) ?? nilaiDefault;
    } catch (e) {
        return nilaiDefault;
    }
}

function simpan(kunci, nilai) {
    try {
        localStorage.setItem(kunci, nilai);
    } catch (e) {
        // Penyimpanan diblokir: tema tetap berlaku untuk sesi ini
    }
}

function tombol(aksi) {
    return document.querySelector(`[data-aksi="${aksi}"]`);
}

// Kedip hanya dipanggil saat pengguna mengubah status, bukan saat halaman dimuat
function kedipIkon(el) {
    const ikon = el?.querySelector('.ikon-mata');
    if (!ikon) return;

    ikon.classList.remove('kedip');
    void ikon.getBoundingClientRect(); // memaksa reflow agar animasi bisa diulang
    ikon.classList.add('kedip');
    ikon.addEventListener('animationend', () => ikon.classList.remove('kedip'), { once: true });
}

export function warnaAktif() {
    return PALET[document.documentElement.dataset.theme] ?? PALET['lab-gelap'];
}

export function terapkanTema(beritahu = true) {
    const mode = baca('lab-mode', 'gelap');
    const palet = baca('lab-palet', 'standar');
    const html = document.documentElement;

    html.dataset.mode = mode;
    html.dataset.theme = NAMA_TEMA[mode][palet];

    const btnPalet = tombol('palet');
    if (btnPalet) {
        const aktif = palet === 'lembut';
        btnPalet.dataset.aktif = String(aktif);
        btnPalet.setAttribute('aria-pressed', String(aktif));
    }

    if (beritahu) {
        window.dispatchEvent(new Event('tema-berubah'));
    }
}

document.addEventListener('click', (e) => {
    const el = e.target.closest('[data-aksi]');
    if (!el) return;

    if (el.dataset.aksi === 'mode') {
        simpan('lab-mode', baca('lab-mode', 'gelap') === 'gelap' ? 'terang' : 'gelap');
    }

    if (el.dataset.aksi === 'palet') {
        simpan('lab-palet', baca('lab-palet', 'standar') === 'standar' ? 'lembut' : 'standar');
        kedipIkon(el);
    }

    terapkanTema(true);
});

terapkanTema(false);

// Setelah pindah halaman, terapkan ulang tema dan status tombol dari penyimpanan
document.addEventListener('livewire:navigated', () => {
    terapkanTema(false);
});