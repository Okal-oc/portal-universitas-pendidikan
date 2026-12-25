@extends('layouts.public')

@section('title', $post['title'])

@section('content')
<div class="page-wrap py-8 sm:py-10">
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-secondary" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><a href="{{ route('news.index') }}" class="hover:text-primary">Berita &amp; Pengumuman</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><span class="text-primary">Detail</span></nav>
    <div class="grid items-start gap-8 lg:grid-cols-12">
        <article class="overflow-hidden rounded-xl border border-border bg-white lg:col-span-8">
            @if ($post['image'])
                <img src="{{ asset($post['image']) }}" alt="" class="h-64 w-full object-cover sm:h-96" fetchpriority="high">
            @else
                <div class="flex h-56 items-end bg-[radial-gradient(circle_at_78%_22%,#eab308_0,transparent_24%),linear-gradient(135deg,#d8e2ff,#f1f5f9_58%,#cbd5e1)] p-6 sm:h-72"><span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-primary">{{ $post['type'] }}</span></div>
            @endif
            <div class="p-6 sm:p-9">
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-secondary"><span class="rounded-sm bg-primary-container px-2.5 py-1 text-primary">{{ $post['type'] }}</span><span class="inline-flex items-center gap-1.5"><x-public.icon name="calendar" class="h-4 w-4" />{{ $post['date'] }}</span></div>
                <h1 class="mt-5 font-display text-3xl font-bold leading-tight text-primary sm:text-4xl">{{ $post['title'] }}</h1>
                <p class="mt-4 border-b border-border pb-5 text-sm text-secondary">Ditulis oleh <span class="font-semibold text-ink">{{ $post['author'] }}</span></p>
                <div class="prose-copy mt-6 text-base leading-7 text-secondary">
                    <p class="font-semibold text-ink">{{ $post['excerpt'] }}</p>
                    @foreach ($post['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <a href="{{ route('news.index') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-primary-hover"><x-public.icon name="chevron-left" class="h-4 w-4" />Kembali ke berita</a>
            </div>
        </article>
        <aside class="rounded-xl border border-border bg-white p-5 sm:p-6 lg:col-span-4">
            <p class="eyebrow">Baca juga</p><h2 class="mt-2 font-display text-2xl font-bold text-primary">Informasi lainnya</h2>
            <div class="mt-4 divide-y divide-border">
                @foreach ($relatedPosts as $related)
                    <a href="{{ route('news.show', $related['slug']) }}" class="block py-4 first:pt-1 last:pb-1">
                        <span class="text-xs font-semibold text-secondary">{{ $related['type'] }} · {{ $related['date'] }}</span>
                        <span class="mt-1 block font-semibold leading-5 text-ink transition hover:text-primary">{{ $related['title'] }}</span>
                    </a>
                @endforeach
            </div>
            <a href="{{ route('news.index') }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-md border border-border px-4 py-3 text-sm font-bold text-primary hover:bg-subtle">Semua berita <x-public.icon name="arrow-right" class="h-4 w-4" /></a>
        </aside>
    </div>
</div>
@endsection
