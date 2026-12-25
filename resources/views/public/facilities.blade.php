@extends('layouts.public')

@section('title', 'Fasilitas Kampus')

@section('content')
<section class="bg-primary py-14 text-white sm:py-20">
    <div class="page-wrap">
        <p class="eyebrow text-accent">Ruang untuk Tumbuh</p>
        <h1 class="mt-3 font-display text-4xl font-bold leading-tight sm:text-5xl">Fasilitas Kampus</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-100">Sarana belajar dan ruang kolaborasi untuk mendukung kegiatan akademik, penelitian, dan kehidupan kampus.</p>
    </div>
</section>

<section class="page-wrap section-space">
    <x-public.section-title eyebrow="Sarana & Prasarana" title="Jelajahi lingkungan kampus" description="Dari ruang praktik hingga pusat sumber belajar, setiap fasilitas dirancang untuk mendukung pengalaman akademik yang menyeluruh." />
    <div class="mt-8 grid gap-5 md:grid-cols-2">
        @foreach ($facilities as $facility)
            <article class="surface-card overflow-hidden sm:grid sm:grid-cols-5">
                @if ($facility['image'])
                    <img src="{{ $facility['image'] }}" alt="{{ $facility['name'] }}" class="h-56 w-full object-cover sm:col-span-2 sm:h-full" loading="lazy">
                @else
                    <x-public.image-placeholder icon="book" class="h-56 w-full sm:h-full sm:min-h-56 sm:col-span-2" />
                @endif
                <div class="p-6 sm:col-span-3 sm:p-7">
                    <span class="rounded-full bg-primary-container px-3 py-1 text-xs font-bold text-primary">{{ $facility['category'] }}</span>
                    <h2 class="mt-4 font-display text-2xl font-bold leading-tight text-primary">{{ $facility['name'] }}</h2>
                    <p class="mt-3 text-sm leading-6 text-secondary">{{ $facility['description'] }}</p>
                    @if($facility['meta'])<p class="mt-5 border-t border-border pt-4 text-xs font-semibold text-secondary">{{ $facility['meta'] }}</p>@endif
                </div>
            </article>
        @endforeach
    </div>
</section>
<section class="bg-white py-14">
    <div class="page-wrap flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
        <div><p class="font-display text-2xl font-bold text-primary">Ruang belajar yang terbuka untuk semua</p><p class="mt-1 text-sm text-secondary">Kenali layanan dan program akademik di Universitas Pendidikan.</p></div>
        <a href="{{ route('programs.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Program Studi <x-public.icon name="arrow-right" class="h-4 w-4" /></a>
    </div>
</section>
@endsection
