@extends('layouts.public')

@section('title', 'Dashboard Pengelola')

@section('content')
<section class="bg-primary py-10 text-white sm:py-14">
    <div class="page-wrap flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="eyebrow text-accent">Area Pengelola</p><h1 class="mt-2 font-display text-4xl font-bold">Dashboard</h1><p class="mt-2 text-sm text-blue-100">Selamat datang, {{ auth()->user()->name }}.</p></div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="inline-flex min-h-10 items-center gap-2 rounded-md border border-white/30 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10" type="submit">Keluar</button></form>
    </div>
</section>
<section class="page-wrap py-8 sm:py-10">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-xl border border-border bg-white p-5"><p class="text-xs font-semibold uppercase tracking-wide text-secondary">Berita &amp; Pengumuman</p><p class="mt-3 font-display text-3xl font-bold text-primary">{{ number_format($stats['posts']) }}</p></article>
        <article class="rounded-xl border border-border bg-white p-5"><p class="text-xs font-semibold uppercase tracking-wide text-secondary">Perangkat Ajar</p><p class="mt-3 font-display text-3xl font-bold text-primary">{{ number_format($stats['teaching_materials']) }}</p></article>
        <article class="rounded-xl border border-border bg-white p-5"><p class="text-xs font-semibold uppercase tracking-wide text-secondary">Total Unduhan</p><p class="mt-3 font-display text-3xl font-bold text-primary">{{ number_format($stats['downloads']) }}</p></article>
        @isset($stats['users'])<article class="rounded-xl border border-border bg-white p-5"><p class="text-xs font-semibold uppercase tracking-wide text-secondary">Pengguna</p><p class="mt-3 font-display text-3xl font-bold text-primary">{{ number_format($stats['users']) }}</p></article>@endisset
    </div>
    <div class="mt-10 flex items-end justify-between gap-4"><div><p class="eyebrow">Konten Kampus</p><h2 class="mt-2 font-display text-3xl font-bold text-primary">Modul yang dapat Anda kelola</h2></div></div>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($modules as $module)
            <a href="{{ route('admin.'.$module['key'].'.index') }}" class="group rounded-xl border border-border bg-white p-5 transition hover:border-primary hover:shadow-md">
                <span class="flex items-center justify-between gap-3"><span class="font-semibold text-ink group-hover:text-primary">{{ $module['label'] }}</span><span class="rounded-full bg-primary-container px-3 py-1 text-xs font-bold text-primary">{{ number_format($module['count']) }}</span></span>
                <span class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-primary">Buka modul <x-public.icon name="arrow-right" class="h-4 w-4" /></span>
            </a>
        @endforeach
    </div>
</section>
@endsection
