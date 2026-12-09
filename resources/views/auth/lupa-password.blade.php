<!DOCTYPE html>
<html lang="id" data-theme="lab-gelap" data-mode="gelap">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0d110f">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <title>Lupa Password | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-base-200 text-base-content min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="w-full max-w-sm bg-base-100 border border-base-300 rounded-2xl shadow-xl p-7 masuk-halaman">
        <div class="flex items-center gap-3 mb-5">
            <span class="grid place-items-center size-10 rounded-lg bg-primary text-primary-content">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8 12 3 3 8l9 5 9-5Z" />
                    <path d="M3 8v8l9 5 9-5V8M12 13v8" />
                </svg>
            </span>
            <div>
                <h1 class="text-lg font-semibold tracking-tight leading-tight">Lupa Password</h1>
                <p class="text-sm opacity-60">Ajukan reset ke Admin Labkom</p>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="mb-4 rounded-lg border border-success/40 bg-success/10 px-3 py-2.5 text-sm text-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-lg border border-error/40 bg-error/10 px-3 py-2 text-sm text-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('lupa-password.kirim') }}" class="space-y-4">
            @csrf

            <label class="block">
                <span class="text-sm opacity-70 mb-1.5 block">Email akun Anda</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="field" placeholder="nama@inventralis.test" />
            </label>

            <label class="block">
                <span class="text-sm opacity-70 mb-1.5 block">Catatan untuk Admin <span class="opacity-60">(opsional)</span></span>
                <input type="text" name="catatan" value="{{ old('catatan') }}" maxlength="255"
                    class="field" placeholder="Contoh: Lupa sandi setelah ganti perangkat" />
            </label>

            <button type="submit" class="btn btn-primary w-full">Ajukan Reset Password</button>

            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm w-full opacity-80">
                Kembali ke halaman masuk
            </a>
        </form>
    </div>

</body>

</html>
