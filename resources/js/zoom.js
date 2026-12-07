const KUNCI = 'lab-zoom';
const LEVEL = ['100', '110'];

export function zoomAktif() {
    return Number(document.documentElement.dataset.zoom || 100) / 100;
}

function bacaLevel() {
    try {
        const nilai = localStorage.getItem(KUNCI);
        return LEVEL.includes(nilai) ? nilai : '100';
    } catch (e) {
        return '100';
    }
}

function terapkanZoom() {
    const html = document.documentElement;
    const level = bacaLevel();

    const skala = Number(level) / 100;
    html.dataset.zoom = level;
    html.style.zoom = level === '100' ? '' : String(skala);
    html.style.setProperty('--skala-zoom', String(skala));

    document.querySelectorAll('[data-zoom-btn]').forEach((btn) => {
        btn.dataset.level = level;
        btn.title = `Perbesar tampilan (saat ini ${level}%)`;
    });
}

function pantulkan(btn) {
    const ikon = btn.querySelector('.ikon-zoom');
    if (!ikon) return;

    ikon.classList.remove('pantul');
    void ikon.getBoundingClientRect();
    ikon.classList.add('pantul');
    ikon.addEventListener('animationend', () => ikon.classList.remove('pantul'), { once: true });
}

document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-zoom-btn]');
    if (!btn) return;

    const idx = LEVEL.indexOf(bacaLevel());
    const berikutnya = LEVEL[(idx + 1) % LEVEL.length];

    try {
        localStorage.setItem(KUNCI, berikutnya);
    } catch (err) {
        // Penyimpanan diblokir: zoom tetap berlaku untuk sesi ini
    }

    terapkanZoom();
    pantulkan(btn);
    window.dispatchEvent(new Event('zoom-berubah'));
});

terapkanZoom();

document.addEventListener('livewire:navigated', terapkanZoom);