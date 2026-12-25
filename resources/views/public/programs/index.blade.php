@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
<section class="bg-primary py-14 text-white sm:py-20">
    <div class="page-wrap">
        <p class="eyebrow text-accent">Temukan Bidangmu</p>
        <h1 class="mt-3 font-display text-4xl font-bold leading-tight sm:text-5xl">Program Studi</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-100">Beragam program yang menyiapkan generasi pendidik, peneliti, dan inovator pembelajaran masa depan.</p>
    </div>
</section>

<section class="page-wrap section-space">
    <x-public.section-title eyebrow="Belajar dan Berkarya" title="Pilihan program akademik" description="Kenali fokus pembelajaran dan temukan program yang sejalan dengan aspirasi Anda." />
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($programs as $program)
            <a href="{{ route('programs.show', $program['slug']) }}" class="surface-card group flex h-full flex-col overflow-hidden">
                <div class="relative flex h-36 items-end overflow-hidden bg-gradient-to-br from-blue-100 via-primary-container to-white p-6">
                    @if($program['image'])<img src="{{ $program['image'] }}" alt="" class="absolute inset-0 h-full w-full object-cover">@else<span class="absolute -right-3 -top-10 text-primary/10"><x-public.icon name="school" class="h-48 w-48" /></span>@endif
                    <span class="relative rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-primary">{{ $program['degree'] }}@if($program['accreditation']) · Akreditasi {{ $program['accreditation'] }}@endif</span>
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <p class="text-xs font-bold uppercase tracking-wide text-secondary">{{ $program['faculty'] }}</p>
                    <h2 class="mt-2 font-display text-2xl font-bold leading-tight text-primary group-hover:text-primary-hover">{{ $program['name'] }}</h2>
                    <p class="mt-3 flex-1 text-sm leading-6 text-secondary">{{ $program['description'] }}</p>
                    <div class="mt-5 flex items-center justify-end border-t border-border pt-4"><span class="inline-flex items-center gap-2 text-sm font-bold text-primary">Pelajari <x-public.icon name="arrow-right" class="h-4 w-4" /></span></div>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endsection
