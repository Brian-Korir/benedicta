@props(['title' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Benedicta — the fast, mobile-first school management system for Kenyan CBC/CBE schools (PP1 to Senior School).">
    <meta name="theme-color" media="(prefers-color-scheme: light)" content="#f3f7f6">
    <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#060c11">
    <title>{{ $title ? $title . ' · ' : '' }}{{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">

    {{-- Apply theme + school brand before first paint (no flash) --}}
    <script>
        (function () {
            try {
                var q = new URLSearchParams(location.search);
                if (q.get('theme')) localStorage.setItem('benedict-theme', q.get('theme'));
                if (q.get('brand')) localStorage.setItem('benedict-brand', q.get('brand'));
                var t = q.get('theme') || localStorage.getItem('benedict-theme') || 'system';
                var b = q.get('brand') || localStorage.getItem('benedict-brand') || 'benedict';
                var dark = t === 'dark' || (t !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
                document.documentElement.dataset.theme = t;
                document.documentElement.dataset.brand = b;
            } catch (e) {}
        })();
    </script>
    <script>window.BENEDICT_SCHOOLS = @json(config('ui.brands'));</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh bg-canvas font-sans text-ink antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-xl focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-white">
        Skip to content
    </a>

    {{ $slot }}

    @livewireScripts
</body>
</html>
