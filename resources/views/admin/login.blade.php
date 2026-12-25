<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2a56">
    <title>Masuk | Portal Universitas Pendidikan</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 py-10 text-ink">
    <main class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mx-auto flex w-fit items-center gap-3 text-primary">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent font-display text-2xl font-bold">UP</span>
            <span><span class="block font-display text-xl font-bold">Universitas Pendidikan</span><span class="block text-xs text-secondary">Portal Akademik</span></span>
        </a>
        <section class="mt-8 rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8">
            <p class="eyebrow">Area Pengelola</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-primary">Masuk ke portal</h1>
            <p class="mt-2 text-sm leading-6 text-secondary">Gunakan akun admin atau editor yang telah disiapkan.</p>
            <form method="POST" action="{{ route('login.store') }}" class="mt-7 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-semibold">Alamat email
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="min-h-11 rounded-md border border-border bg-surface px-3 text-sm font-normal focus:border-primary focus:ring-2 focus:ring-primary/15">
                    @error('email')<span class="text-xs font-medium text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-semibold">Kata sandi
                    <input type="password" name="password" required autocomplete="current-password" class="min-h-11 rounded-md border border-border bg-surface px-3 text-sm font-normal focus:border-primary focus:ring-2 focus:ring-primary/15">
                    @error('password')<span class="text-xs font-medium text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="flex items-center gap-2 text-sm text-secondary"><input type="checkbox" name="remember" value="1" class="rounded border-border text-primary focus:ring-primary">Ingat saya</label>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-md bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="mt-6 inline-flex text-sm font-semibold text-primary hover:underline">Kembali ke halaman utama</a>
        </section>
        <p class="mt-5 text-center text-xs text-secondary">Akses hanya untuk admin dan editor terdaftar.</p>
    </main>
</body>
</html>
