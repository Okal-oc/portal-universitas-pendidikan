@extends('layouts.public')

@section('title', $material['title'])

@section('content')
<div class="page-wrap py-8 sm:py-10">
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-secondary" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><a href="{{ route('materials.index') }}" class="hover:text-primary">Repositori Perangkat Ajar</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><span class="text-primary">Detail</span></nav>
    <div class="grid items-start gap-6 lg:grid-cols-12">
        <article class="rounded-xl border border-border bg-white p-5 sm:p-8 lg:col-span-8">
            <div class="flex flex-wrap items-center gap-2"><span class="rounded-sm bg-primary-container px-3 py-1 text-xs font-bold text-primary">{{ $material['category'] }}</span><span class="text-xs font-semibold text-secondary">{{ $material['program'] }}</span><span class="text-secondary">·</span><span class="text-xs text-secondary">Diperbarui {{ $material['updated_at'] }}</span></div>
            <h1 class="mt-5 font-display text-3xl font-bold leading-tight text-primary sm:text-4xl">{{ $material['title'] }}</h1>
            <div class="mt-6 flex items-center gap-3 border-y border-border py-4">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">{{ \Illuminate\Support\Str::of($material['author'])->explode(' ')->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->take(2)->implode('') }}</span>
                <span><span class="block text-sm font-bold text-ink">{{ $material['author'] }}</span><span class="mt-0.5 block text-xs text-secondary">Dosen Pengampu · {{ $material['faculty'] }}</span></span>
            </div>
            <div class="mt-6">
                <h2 class="font-display text-2xl font-bold text-primary">Deskripsi Perangkat Ajar</h2>
                <p class="mt-3 text-sm leading-7 text-secondary sm:text-base">{{ $material['description'] }}</p>
                <p class="mt-4 text-sm leading-7 text-secondary">Dokumen ini dapat digunakan sebagai rujukan belajar dan disesuaikan dengan kebutuhan pembelajaran. Mohon mencantumkan sumber dan nama penyusun saat mengutip atau membagikan kembali materi.</p>
            </div>
            <div class="mt-7 rounded-lg bg-surface p-4 sm:p-5">
                <h2 class="text-sm font-bold text-ink">Tentang dokumen</h2>
                <dl class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-secondary">Mata kuliah</dt><dd class="mt-1 font-semibold text-ink">{{ $material['course'] }}</dd></div>
                    <div><dt class="text-xs text-secondary">Program studi</dt><dd class="mt-1 font-semibold text-ink">{{ $material['program'] }}</dd></div>
                    <div><dt class="text-xs text-secondary">Kategori</dt><dd class="mt-1 font-semibold text-ink">{{ $material['category'] }}</dd></div>
                    <div><dt class="text-xs text-secondary">Penyusun</dt><dd class="mt-1 font-semibold text-ink">{{ $material['author'] }}</dd></div>
                </dl>
            </div>
        </article>
        <aside class="rounded-xl border border-border bg-white p-5 sm:p-6 lg:col-span-4">
            <div class="flex h-40 items-center justify-center rounded-lg border border-border bg-gradient-to-br from-primary-container to-subtle"><span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white text-primary shadow-sm"><x-public.icon name="file" class="h-10 w-10" /></span></div>
            <div class="mt-5 flex items-center justify-between"><span class="text-sm font-semibold text-ink">Informasi berkas</span><span class="rounded-sm border border-border bg-subtle px-2.5 py-1 font-mono text-xs font-bold text-secondary">{{ $material['file_type'] }}</span></div>
            <dl class="mt-3 divide-y divide-border text-sm">
                <div class="flex justify-between gap-3 py-3"><dt class="text-secondary">Ukuran berkas</dt><dd class="font-mono font-semibold text-ink">{{ $material['size'] }}</dd></div>
                <div class="flex justify-between gap-3 py-3"><dt class="text-secondary">Jumlah unduhan</dt><dd class="font-mono font-semibold text-ink">{{ $material['downloads'] }}</dd></div>
                <div class="flex justify-between gap-3 py-3"><dt class="text-secondary">Format</dt><dd class="font-mono font-semibold text-ink">{{ $material['file_type'] }}</dd></div>
            </dl>
            <a href="{{ route('materials.download', $material['slug']) }}" class="mt-4 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-3 text-sm font-bold text-white transition hover:bg-primary-hover"><x-public.icon name="download" class="h-5 w-5" />Unduh Perangkat Ajar</a>
            <p class="mt-3 text-center text-xs leading-5 text-secondary">Unduhan demonstrasi · dokumen PDF contoh</p>
            <a href="{{ route('materials.index') }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 text-sm font-bold text-primary hover:text-primary-hover"><x-public.icon name="chevron-left" class="h-4 w-4" />Kembali ke repositori</a>
        </aside>
    </div>
</div>

<section class="border-t border-border bg-white py-12 sm:py-16">
    <div class="page-wrap">
        <x-public.section-title eyebrow="Untuk Program Studi yang Sama" title="Perangkat ajar terkait" link="{{ route('materials.index', ['program_studi' => $material['program_slug']]) }}" link-label="Lihat semuanya" />
        <div class="mt-7 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($relatedMaterials as $relatedMaterial)
                <x-public.material-card :material="$relatedMaterial" />
            @empty
                <p class="text-sm text-secondary">Belum ada perangkat ajar terkait lainnya.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
