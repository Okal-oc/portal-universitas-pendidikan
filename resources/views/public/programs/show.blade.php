@extends('layouts.public')

@section('title', $program['name'])

@section('content')
<section class="bg-primary py-14 text-white sm:py-20">
    <div class="page-wrap">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-blue-200" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Beranda</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><a href="{{ route('programs.index') }}" class="hover:text-white">Program Studi</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><span class="text-white">{{ $program['name'] }}</span></nav>
        <p class="eyebrow text-accent">{{ $program['degree'] }} · Akreditasi {{ $program['accreditation'] }}</p>
        <h1 class="mt-3 max-w-4xl font-display text-4xl font-bold leading-tight sm:text-5xl">{{ $program['name'] }}</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-100">{{ $program['faculty'] }}</p>
    </div>
</section>
<section class="page-wrap section-space">
    <div class="grid gap-8 lg:grid-cols-12">
        <article class="rounded-2xl border border-border bg-white p-6 sm:p-9 lg:col-span-8">
            <p class="eyebrow">Tentang Program</p><h2 class="mt-3 font-display text-3xl font-bold text-primary">Belajar untuk memberi dampak</h2>
            <p class="mt-4 text-base leading-7 text-secondary">{{ $program['description'] }} Program ini memadukan landasan keilmuan, pengalaman praktik, dan pengembangan karakter profesional agar lulusan siap berkontribusi di beragam konteks pendidikan.</p>
            <h3 class="mt-8 text-lg font-bold text-primary">Yang akan Anda kembangkan</h3>
            <ul class="mt-4 grid gap-3 text-sm leading-6 text-secondary sm:grid-cols-2">
                <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-accent"></span>Pengetahuan keilmuan dan pedagogi</li>
                <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-accent"></span>Keterampilan merancang pembelajaran</li>
                <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-accent"></span>Pengalaman melalui praktik lapangan</li>
                <li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-accent"></span>Kolaborasi dan refleksi profesional</li>
            </ul>
        </article>
        <aside class="h-fit rounded-2xl border border-border bg-white p-6 lg:col-span-4">
            <h2 class="font-display text-2xl font-bold text-primary">Informasi Program</h2>
            <dl class="mt-5 divide-y divide-border text-sm">
                <div class="flex justify-between gap-4 py-3"><dt class="text-secondary">Jenjang</dt><dd class="font-semibold text-ink">{{ $program['degree'] }}</dd></div>
                <div class="flex justify-between gap-4 py-3"><dt class="text-secondary">Fakultas</dt><dd class="text-right font-semibold text-ink">{{ $program['faculty'] }}</dd></div>
                <div class="flex justify-between gap-4 py-3"><dt class="text-secondary">Akreditasi</dt><dd class="font-semibold text-ink">{{ $program['accreditation'] }}</dd></div>
                <div class="flex justify-between gap-4 py-3"><dt class="text-secondary">Mahasiswa aktif</dt><dd class="font-semibold text-ink">{{ $program['students'] }}</dd></div>
            </dl>
            <a href="{{ route('programs.index') }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-3 text-sm font-bold text-white transition hover:bg-primary-hover"><x-public.icon name="arrow-right" class="h-4 w-4" />Lihat program lainnya</a>
        </aside>
    </div>
</section>
@endsection
