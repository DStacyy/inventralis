document.addEventListener('click', (e) => {
    const tombol = e.target.closest('[data-toggle-password]');
    if (!tombol) return;

    const input = document.getElementById(tombol.dataset.togglePassword);
    if (!input) return;

    const tampil = input.type === 'password';
    input.type = tampil ? 'text' : 'password';
    tombol.setAttribute('aria-pressed', String(tampil));
    tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');

    tombol.querySelector('[data-ikon-buka]')?.classList.toggle('hidden', tampil);
    tombol.querySelector('[data-ikon-tutup]')?.classList.toggle('hidden', !tampil);
});