@extends('layouts.public')

@section('title', 'Repositori Perangkat Ajar')

@section('content')
<section class="bg-primary py-14 text-white sm:py-20">
    <div class="page-wrap">
        <p class="eyebrow text-accent">Modul Khusus Akademik</p>
        <h1 class="mt-3 font-display text-4xl font-bold leading-tight sm:text-5xl">Repositori Perangkat Ajar</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-100">Temukan RPS, modul, bahan tayang, dan lembar kerja pilihan dari para pengajar Universitas Pendidikan.</p>
    </div>
</section>

<section class="page-wrap pt-8">
    <div class="rounded-xl border border-border bg-white p-4 sm:p-6">
        <form method="GET" action="{{ route('materials.index') }}" class="grid gap-4 lg:grid-cols-12 lg:items-end">
            <label class="grid gap-2 text-sm font-semibold text-ink lg:col-span-6">Cari perangkat ajar
                <span class="relative"><x-public.icon name="search" class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-outline" /><input type="search" name="q" value="{{ $search }}" placeholder="Judul dokumen, mata kuliah, atau nama dosen..." class="min-h-11 w-full rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm font-normal text-ink placeholder:text-outline focus:border-primary focus:ring-2 focus:ring-primary/15"></span>
            </label>
            <label class="grid gap-2 text-sm font-semibold text-ink lg:col-span-4">Program studi
                <select name="program_studi" class="min-h-11 rounded-md border border-border bg-surface px-3 text-sm font-normal text-ink focus:border-primary focus:ring-2 focus:ring-primary/15">
                    <option value="Semua">Semua Program Studi</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program['slug'] }}" @selected($selectedProgram === $program['slug'])>{{ $program['degree'] }} {{ $program['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex gap-2 lg:col-span-2">
                <button type="submit" class="min-h-11 flex-1 rounded-md bg-primary px-4 text-sm font-bold text-white transition hover:bg-primary-hover">Terapkan</button>
                <a href="{{ route('materials.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-border px-3 text-sm font-semibold text-secondary transition hover:bg-subtle" aria-label="Atur ulang filter">Reset</a>
            </div>
        </form>
        <div class="mt-5 flex flex-col gap-3 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between">
            @php
                $categoryList = $categories instanceof \Illuminate\Support\Collection
                    ? $categories->all()
                    : (array) $categories;
                $categoryOptions = array_values(array_unique(array_merge(['Semua'], $categoryList)));
            @endphp
            <div class="flex flex-wrap items-center gap-2" aria-label="Filter kategori perangkat ajar">
                <span class="mr-1 text-sm font-semibold text-ink">Kategori:</span>
                @foreach ($categoryOptions as $categoryOption)
                    <a href="{{ request()->fullUrlWithQuery(['kategori' => $categoryOption === 'Semua' ? null : $categoryOption, 'page' => null]) }}" @class(['rounded-full px-3.5 py-2 text-xs font-bold transition', 'bg-primary text-white' => $category === $categoryOption, 'bg-subtle text-secondary hover:bg-muted' => $category !== $categoryOption])>{{ $categoryOption }}</a>
                @endforeach
            </div>
            <span class="self-start rounded-sm bg-primary-container px-3 py-1.5 text-xs font-bold text-primary sm:self-auto">{{ $resultCount }} perangkat ajar</span>
        </div>
    </div>
</section>

<section class="page-wrap pb-16 pt-8 sm:pb-20">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-2 text-sm text-secondary"><p>Dokumen untuk mendukung pengalaman belajar berkualitas.</p><p>Menampilkan {{ $materials->firstItem() ?? 0 }}–{{ $materials->lastItem() ?? 0 }} dari {{ $materials->total() }}</p></div>
    @if ($materials->isNotEmpty())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($materials as $material)
                <x-public.material-card :material="$material" />
            @endforeach
        </div>
        <div class="mt-8">{{ $materials->onEachSide(1)->links() }}</div>
    @else
        <div class="rounded-xl border border-dashed border-border bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary-container text-primary"><x-public.icon name="search" class="h-7 w-7" /></span>
            <h2 class="mt-4 font-display text-2xl font-bold text-primary">Perangkat ajar belum ditemukan</h2>
            <p class="mt-2 text-sm text-secondary">Ubah kata kunci atau filter untuk melihat dokumen lainnya.</p>
        </div>
    @endif
</section>
@endsection