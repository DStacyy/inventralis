const KUNCI = 'lab-sidebar';

function bacaStatus() {
    try {
        return localStorage.getItem(KUNCI) || 'lebar';
    } catch (e) {
        return 'lebar';
    }
}

function simpan(nilai) {
    try {
        localStorage.setItem(KUNCI, nilai);
    } catch (e) {
        // Penyimpanan diblokir: sidebar tetap berubah untuk sesi ini
    }
}

export function terapkanSidebar(tanpaTransisi = false) {
    const html = document.documentElement;
    const status = bacaStatus();

    if (tanpaTransisi) {
        html.classList.add('tanpa-transisi');
        html.dataset.sidebar = status;
        void html.offsetHeight;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => html.classList.remove('tanpa-transisi'));
        });
    } else {
        html.dataset.sidebar = status;
    }
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-sidebar-toggle]')) return;

    const html = document.documentElement;
    const berikutnya = html.dataset.sidebar === 'ringkas' ? 'lebar' : 'ringkas';

    html.dataset.sidebar = berikutnya;
    simpan(berikutnya);
});

terapkanSidebar(false);

document.addEventListener('livewire:navigated', () => terapkanSidebar(true));