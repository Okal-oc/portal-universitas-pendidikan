@extends('layouts.public')

@section('title', 'Berita & Pengumuman')

@section('content')
<section class="bg-primary py-14 text-white sm:py-20">
    <div class="page-wrap">
        <p class="eyebrow text-accent">Informasi Resmi Kampus</p>
        <h1 class="mt-3 font-display text-4xl font-bold leading-tight sm:text-5xl">Berita &amp; Pengumuman</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-100">Warta akademik, agenda kampus, dan informasi resmi bagi mahasiswa, dosen, alumni, serta mitra pendidikan.</p>
    </div>
</section>

<section class="page-wrap pt-8">
    <form method="GET" action="{{ route('news.index') }}" class="grid gap-4 rounded-xl border border-border bg-white p-4 sm:p-5 md:grid-cols-[1fr_220px_auto] md:items-end">
        <label class="grid gap-2 text-sm font-semibold text-ink">
            Cari berita atau pengumuman
            <span class="relative"><x-public.icon name="search" class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-outline" /><input type="search" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..." class="min-h-11 w-full rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm font-normal text-ink placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/15"></span>
        </label>
        <label class="grid gap-2 text-sm font-semibold text-ink">Jenis informasi
            <select name="jenis" class="min-h-11 rounded-md border border-border bg-surface px-3 text-sm font-normal text-ink focus:border-primary focus:ring-2 focus:ring-primary/15">
                <option value="Semua" @selected($type === 'Semua')>Semua informasi</option>
                <option value="Berita" @selected($type === 'Berita')>Berita</option>
                <option value="Pengumuman" @selected($type === 'Pengumuman')>Pengumuman</option>
            </select>
        </label>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 flex-1 rounded-md bg-primary px-5 text-sm font-bold text-white transition hover:bg-primary-hover md:flex-none">Cari</button>
            <a href="{{ route('news.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-border px-4 text-sm font-semibold text-secondary transition hover:bg-subtle">Atur ulang</a>
        </div>
    </form>
</section>

<section class="page-wrap pb-16 pt-8 sm:pb-20">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-secondary">Menampilkan <span class="font-bold text-ink">{{ $posts->total() }}</span> informasi</p>
        <div class="flex flex-wrap gap-2" aria-label="Filter jenis berita">
            @foreach (['Semua', 'Berita', 'Pengumuman'] as $filter)
                <a href="{{ route('news.index', array_filter(['q' => $search, 'jenis' => $filter === 'Semua' ? null : $filter])) }}" @class(['rounded-full px-4 py-2 text-xs font-bold transition', 'bg-primary text-white' => $type === $filter, 'bg-white text-secondary ring-1 ring-border hover:bg-subtle' => $type !== $filter])>{{ $filter }}</a>
            @endforeach
        </div>
    </div>
    @if ($posts->isNotEmpty())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <x-public.news-card :post="$post" />
            @endforeach
        </div>
        <div class="mt-8">{{ $posts->onEachSide(1)->links() }}</div>
    @else
        <div class="rounded-xl border border-dashed border-border bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary-container text-primary"><x-public.icon name="search" class="h-7 w-7" /></span>
            <h2 class="mt-4 font-display text-2xl font-bold text-primary">Informasi belum ditemukan</h2>
            <p class="mt-2 text-sm text-secondary">Coba kata kunci lain atau ubah filter yang dipilih.</p>
        </div>
    @endif
</section>
@endsection
