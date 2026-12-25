<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2a56">
    <meta name="description" content="Portal resmi Universitas Pendidikan. Informasi kampus dan repositori perangkat ajar terbuka.">
    <title>@yield('title', 'Universitas Pendidikan') | Universitas Pendidikan</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface font-sans text-ink">
    <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-primary" href="#main-content">Lewati ke konten utama</a>
    <x-public.navbar />
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>
    <x-public.footer />
</body>
</html>
