<!DOCTYPE html>
<html lang="id" data-theme="lab-gelap" data-mode="gelap">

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
    <title>Masuk | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-base-200 text-base-content min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="w-full max-w-sm bg-base-100 border border-base-300 rounded-2xl shadow-xl p-7 masuk-halaman">
        <div class="flex items-center gap-3 mb-6">
            <span class="grid place-items-center size-10 rounded-lg bg-primary text-primary-content">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8l9 5 9-5Z" />
                    <path d="M3 8v8l9 5 9-5V8M12 13v8" />
                </svg>
            </span>
            <div>
                <h1 class="text-lg font-semibold tracking-tight leading-tight">{{ config('app.name') }}</h1>
                <p class="text-sm opacity-60">{{ config('app.tagline') }}</p>
            </div>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-lg border border-error/40 bg-error/10 px-3 py-2 text-sm text-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <label class="block">
                <span class="text-sm opacity-70 mb-1.5 block">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="field" placeholder="nama@inventralis.test" />
            </label>

            <label class="block">
                <span class="text-sm opacity-70 mb-1.5 block">Password</span>
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="field pr-11" placeholder="Masukkan password" />

                    <button type="button" data-toggle-password="password" aria-label="Tampilkan password"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center px-3 opacity-60 hover:opacity-100 focus-visible:opacity-100 transition-opacity">
                        <svg data-ikon-buka class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg data-ikon-tutup class="size-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.1A10.4 10.4 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.1M6.6 6.6C3.9 8.3 2 12 2 12s3.5 7 10 7a9.8 9.8 0 0 0 4.2-.9" />
                        </svg>
                    </button>
                </div>
            </label>

            <div class="flex items-center justify-between gap-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="checkbox checkbox-sm checkbox-primary" />
                    <span class="text-sm opacity-80">Ingat saya</span>
                </label>
                <a href="{{ route('lupa-password') }}" class="text-sm text-primary hover:underline">
                    Lupa password?
                </a>
            </div>

            <button type="submit" class="btn btn-primary w-full">Masuk</button>

            <button type="button" data-pwa-install class="btn btn-ghost btn-sm w-full hidden gap-2 opacity-80">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="5" y="2" width="14" height="20" rx="2" />
                    <path d="M12 18h.01M12 7v6m0 0-2.5-2.5M12 13l2.5-2.5" />
                </svg>
                <span>Pasang aplikasi</span>
            </button>
        </form>
    </div>

    @include('partials.pwa-ios-modal')

</body>

</html>