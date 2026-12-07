<!DOCTYPE html>
<html lang="id" data-theme="lab-gelap" data-mode="gelap" data-sidebar="lebar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0d110f">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.json">
    <title>{{ $title ?? config('app.name') }} | {{ config('app.name') }}</title>
    {{-- Tema dan status sidebar dipasang sebelum halaman tampil, supaya tidak ada kedipan --}}
    <script>
        (function () {
            try {
                var html = document.documentElement;
                var mode = localStorage.getItem('lab-mode') || 'gelap';
                var palet = localStorage.getItem('lab-palet') || 'standar';
                var nama = {
                    gelap: { standar: 'lab-gelap', lembut: 'lab-gelap-lembut' },
                    terang: { standar: 'lab-terang', lembut: 'lab-terang-lembut' }
                };
                html.dataset.mode = mode;
                html.dataset.theme = nama[mode][palet];
                html.dataset.sidebar = localStorage.getItem('lab-sidebar') || 'lebar';
                var z = localStorage.getItem('lab-zoom');
                var zoomValid = z === '110' ? '110' : '100';
                var skala = Number(zoomValid) / 100;
                html.dataset.zoom = zoomValid;
                html.style.zoom = zoomValid === '100' ? '' : String(skala);
                html.style.setProperty('--skala-zoom', String(skala));
            } catch (e) { }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-base-200 text-base-content min-h-screen antialiased" x-data="{ mobileOpen: false }"
    @tutup-sidebar.window="mobileOpen = false">

    <div class="flex min-h-screen">

        {{-- Sidebar desktop: bisa diciutkan --}}
        <aside
            class="sb-desktop hidden lg:flex flex-col sticky top-0 shrink-0 overflow-y-auto overflow-x-hidden p-3 bg-base-100 border-r border-base-300">
            @include('partials.menu-sidebar', ['desktop' => true])
        </aside>

        {{-- Sidebar mobile: muncul dari kiri --}}
        <div class="lg:hidden">
            <div x-show="mobileOpen" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-40 bg-black/50"
                @click="mobileOpen = false"></div>

            <aside x-show="mobileOpen" x-cloak x-transition:enter="transition-transform duration-200 ease-out"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition-transform duration-150 ease-in" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="fixed inset-y-0 left-0 z-50 w-64 p-3 flex flex-col bg-base-100 border-r border-base-300">
                @include('partials.menu-sidebar', ['desktop' => false])
            </aside>
        </div>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="navbar sticky top-0 z-30 bg-base-100 border-b border-base-300 px-4">
                <div class="flex-none lg:hidden">
                    <button type="button" class="btn btn-ghost btn-square btn-sm" @click="mobileOpen = true"
                        aria-label="Buka menu">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 font-medium truncate px-2">
                    {{ $title ?? 'Inventaris Lab' }}
                </div>

                <div class="flex-none flex items-center gap-1">
                    @if (auth()->check() && auth()->user()->role)
                        @php $peranAktif = auth()->user()->role; @endphp
                        <span
                            class="peran-badge {{ $peranAktif->kelasBadge() }} mr-1"
                            title="Peran aktif: {{ $peranAktif->label() }}">
                            <span class="peran-titik"></span>
                            <span>{{ $peranAktif->label() }}</span>
                        </span>
                    @endif
                    <button type="button" data-zoom-btn class="tombol-zoom tombol-tema btn btn-ghost btn-square btn-sm"
                        aria-label="Perbesar tampilan" title="Perbesar tampilan">
                        <svg class="ikon-zoom size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.35-4.35M11 8v6M8 11h6" />
                        </svg>
                    </button>
                    <button type="button" data-aksi="palet" data-aktif="false" aria-pressed="false"
                        class="tombol-palet tombol-tema btn btn-ghost btn-square btn-sm" title="Ramah mata"
                        aria-label="Ramah mata">
                        <svg class="ikon-mata size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>

                    <button type="button" data-aksi="mode" class="tombol-tema btn btn-ghost btn-square btn-sm"
                        title="Ganti tema terang atau gelap" aria-label="Ganti tema terang atau gelap">
                        <span class="ikon-tumpuk" aria-hidden="true">
                            <svg class="ikon-matahari" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="4" />
                                <path
                                    d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                            </svg>
                            <svg class="ikon-bulan" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
                            </svg>
                        </span>
                    </button>
                </div>
            </header>

            <main class="flex-1 px-4 pt-6 pb-20 md:px-6 xl:px-8 2xl:px-10">
                <div class="isi-tetap masuk-halaman">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
    {{-- Kembali ke atas: muncul setelah halaman digulir cukup jauh --}}
    <button type="button" x-data="{ tampil: false }"
        x-init="window.addEventListener('scroll', () => tampil = window.scrollY > 400, { passive: true })"
        x-show="tampil" x-cloak x-transition.opacity.duration.200ms
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-5 right-5 z-40 btn btn-primary btn-circle shadow-lg" title="Kembali ke atas"
        aria-label="Kembali ke atas">
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m18 15-6-6-6 6" />
        </svg>
    </button>

    @include('partials.pwa-ios-modal')

    @livewireScripts
</body>

</html>