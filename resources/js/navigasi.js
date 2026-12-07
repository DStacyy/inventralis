function scrollKe(el) {
    el?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

document.addEventListener('click', (e) => {
    const link = e.target.closest('a[data-nav]');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;

    const tujuan = new URL(link.href, window.location.href);

    // Tutup sidebar di layar kecil setelah tautan dipilih
    window.dispatchEvent(new Event('tutup-sidebar'));
    // Sudah di halaman yang sama: cukup geser, tanpa memuat ulang
    if (tujuan.pathname === window.location.pathname) {
        e.preventDefault();
        if (tujuan.hash) {
            scrollKe(document.querySelector(tujuan.hash));
            history.replaceState(null, '', tujuan.hash);
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            history.replaceState(null, '', tujuan.pathname);
        }
        return;
    }

    // Halaman lain: pindah lewat Livewire (tanpa reload penuh)
    if (window.Livewire?.navigate) {
        e.preventDefault();
        window.Livewire.navigate(tujuan.href);
    }
});

// Setelah pindah halaman dari halaman lain, lanjutkan ke bagian yang dituju (#rekap)
document.addEventListener('livewire:navigated', () => {
    if (window.location.hash) {
        scrollKe(document.querySelector(window.location.hash));
    }
});