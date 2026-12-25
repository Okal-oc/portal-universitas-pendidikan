@extends('layouts.public')

@section('title', 'Profil Universitas')

@section('content')
<section class="bg-primary py-14 text-white sm:py-20">
    <div class="page-wrap">
        <p class="eyebrow text-accent">Tentang Kami</p>
        <h1 class="mt-3 max-w-3xl font-display text-4xl font-bold leading-tight sm:text-5xl">Profil Universitas Pendidikan</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-100">Bergerak bersama untuk memajukan pendidikan melalui pembelajaran, penelitian, dan pengabdian yang berdampak.</p>
    </div>
</section>

<section class="page-wrap section-space">
    <div class="grid gap-6 lg:grid-cols-12">
        <article class="relative overflow-hidden rounded-2xl bg-primary p-7 text-white sm:p-10 lg:col-span-5">
            <div class="absolute -right-12 -top-14 h-48 w-48 rounded-full border-[28px] border-white/5"></div>
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent text-primary"><x-public.icon name="sparkles" class="h-6 w-6" /></span>
            <p class="mt-8 text-xs font-bold uppercase tracking-[0.18em] text-accent">Visi Universitas</p>
            <h2 class="mt-4 font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $vision }}</h2>
            <p class="mt-6 text-sm leading-6 text-blue-100">Menjadi bagian dari perubahan pendidikan yang memberikan kesempatan tumbuh bagi setiap orang.</p>
        </article>
        <article class="rounded-2xl border border-border bg-white p-7 sm:p-10 lg:col-span-7">
            <p class="eyebrow">Arah Pengabdian</p>
            <h2 class="mt-3 font-display text-3xl font-bold text-primary">Misi</h2>
            <ol class="mt-7 grid gap-5">
                @foreach ($mission as $item)
                    <li class="flex gap-4"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-container text-sm font-bold text-primary">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><p class="pt-1 text-sm leading-6 text-secondary sm:text-base">{{ $item }}</p></li>
                @endforeach
            </ol>
        </article>
    </div>
</section>

<section class="bg-white py-16 sm:py-20">
    <div class="page-wrap">
        <x-public.section-title eyebrow="Komitmen Kami" title="Tujuan Universitas" description="Komitmen yang mengarahkan langkah kami dalam mengembangkan pendidikan yang bermutu dan relevan." />
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($goals as $goal)
                <article class="rounded-xl border border-border bg-surface p-5 sm:p-6">
                    <span class="font-display text-4xl font-bold text-accent">0{{ $loop->iteration }}</span>
                    <p class="mt-4 text-sm leading-6 text-secondary">{{ $goal }}</p>
                </article>
            @endforeach
        </div>
        <div class="mt-10 flex flex-col items-start justify-between gap-5 rounded-xl bg-primary-container p-6 sm:flex-row sm:items-center sm:p-8">
            <div><p class="font-display text-2xl font-bold text-primary">Kenali pilihan belajar di kampus kami</p><p class="mt-1 text-sm text-secondary">Jelajahi berbagai bidang ilmu dan temukan ruang untuk bertumbuh.</p></div>
            <a href="{{ route('programs.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-hover">Lihat program studi <x-public.icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
    </div>
</section>
@endsection
