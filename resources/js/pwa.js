let promptTersimpan = null;

function sudahTerpasang() {
    return (
        window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true
    );
}

function adalahIosSafari() {
    const ua = window.navigator.userAgent || '';
    const isIos = /iphone|ipad|ipod/i.test(ua) && !window.MSStream;
    const isSafari = /safari/i.test(ua) && !/crios|fxios|edgios/i.test(ua);
    return isIos && isSafari;
}

function perbaruiTombol() {
    const bisaPasang = !sudahTerpasang() && (promptTersimpan !== null || adalahIosSafari());

    document.querySelectorAll('[data-pwa-install]').forEach((btn) => {
        btn.classList.toggle('hidden', !bisaPasang);
    });
}

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    promptTersimpan = e;
    perbaruiTombol();
});

window.addEventListener('appinstalled', () => {
    promptTersimpan = null;
    perbaruiTombol();
});

document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-pwa-install]');
    if (!btn) return;

    if (promptTersimpan) {
        promptTersimpan.prompt();
        const { outcome } = await promptTersimpan.userChoice;
        if (outcome === 'accepted') {
            promptTersimpan = null;
        }
        perbaruiTombol();
        return;
    }

    if (adalahIosSafari()) {
        const modal = document.querySelector('[data-pwa-ios-modal]');
        if (modal) modal.classList.add('modal-open');
    }
});

document.addEventListener('click', (e) => {
    if (e.target.closest('[data-pwa-ios-tutup]')) {
        const modal = document.querySelector('[data-pwa-ios-modal]');
        if (modal) modal.classList.remove('modal-open');
    }
});

document.addEventListener('DOMContentLoaded', perbaruiTombol);
document.addEventListener('livewire:navigated', perbaruiTombol);
