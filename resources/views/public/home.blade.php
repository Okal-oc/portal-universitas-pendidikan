@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
@if ($slides->isNotEmpty())
<section class="relative isolate overflow-hidden bg-primary text-white" x-data="{ slides: @js($slides), active: 0, next() { this.active = (this.active + 1) % this.slides.length }, previous() { this.active = (this.active - 1 + this.slides.length) % this.slides.length } }" aria-label="Sorotan utama">
    <div class="soft-grid absolute inset-0 -z-10 bg-cover bg-center opacity-60" x-bind:style="slides[active].image ? `background-image: linear-gradient(150deg, rgb(15 42 86 / 0%) 45%, rgb(15 42 86 / 72%) 100%), url('${slides[active].image}')` : ''"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-primary via-primary/95 to-primary/45"></div>
    <div class="page-wrap grid min-h-[590px] items-center gap-10 py-14 lg:grid-cols-12 lg:py-20">
        <div class="lg:col-span-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold tracking-wide text-accent">
                <span class="h-2 w-2 rounded-full bg-accent"></span><span x-text="slides[active].eyebrow">{{ $slides[0]['eyebrow'] }}</span>
            </div>
            <h1 class="mt-6 max-w-3xl font-display text-4xl font-bold leading-[1.08] text-balance sm:text-5xl lg:text-6xl" x-text="slides[active].title">{{ $slides[0]['title'] }}</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-blue-100 sm:text-lg sm:leading-8" x-text="slides[active].description">{{ $slides[0]['description'] }}</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a x-show="slides[active].primary_cta_label && slides[active].primary_cta_url" x-bind:href="slides[active].primary_cta_url" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md bg-accent px-5 py-3 text-sm font-bold text-ink transition hover:bg-yellow-300"><x-public.icon name="book" class="h-5 w-5" /><span x-text="slides[active].primary_cta_label">{{ $slides->first()['primary_cta_label'] }}</span></a>
                <a x-show="slides[active].secondary_cta_label && slides[active].secondary_cta_url" x-bind:href="slides[active].secondary_cta_url" class="inline-flex min-h-12 items-center justify-center rounded-md border border-white/40 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10"><span x-text="slides[active].secondary_cta_label">{{ $slides->first()['secondary_cta_label'] }}</span></a>
            </div>
            <div class="mt-9 flex items-center gap-3">
                <button type="button" @click="previous()" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/40 text-white transition hover:border-accent hover:text-accent" aria-label="Slide sebelumnya"><x-public.icon name="chevron-left" class="h-5 w-5" /></button>
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button type="button" @click="active = index" :aria-label="`Slide ${index + 1}`" :aria-selected="active === index" :class="active === index ? 'w-8 bg-accent' : 'w-2 bg-white/50'" class="h-2 rounded-full transition-all" role="tab"></button>
                    </template>
                </div>
                <button type="button" @click="next()" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/40 text-white transition hover:border-accent hover:text-accent" aria-label="Slide berikutnya"><x-public.icon name="chevron-right" class="h-5 w-5" /></button>
                <span class="ml-1 text-xs text-blue-100" x-text="`${active + 1} / ${slides.length}`">1 / 3</span>
            </div>
        </div>
        <div class="relative hidden lg:col-span-5 lg:block">
            <div class="absolute -inset-5 rotate-3 rounded-2xl border border-white/20"></div>
            <div class="relative overflow-hidden rounded-2xl border border-white/20 bg-white/10 p-3 shadow-2xl">
                <template x-if="slides[active].image"><img x-bind:src="slides[active].image" alt="" class="h-[390px] w-full rounded-xl object-cover" fetchpriority="high"></template>
                <div x-show="!slides[active].image" class="flex h-[390px] items-center justify-center bg-white/10"><x-public.icon name="school" class="h-24 w-24 text-white/40" /></div>
                <div class="absolute inset-x-7 bottom-7 rounded-xl border border-white/20 bg-primary/85 p-5 text-white backdrop-blur">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-accent" x-text="slides[active].eyebrow"></p>
                    <p class="mt-2 font-display text-2xl font-bold" x-text="slides[active].title"></p>
                </div>
            </div>
            <div class="absolute -right-6 -top-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-accent text-primary shadow-xl"><x-public.icon name="sparkles" class="h-8 w-8" /></div>
        </div>
    </div>
    <div class="absolute bottom-0 right-0 hidden h-24 w-1/3 rounded-tl-[5rem] bg-accent/10 lg:block"></div>
</section>
@else
<section class="bg-primary py-20 text-white"><div class="page-wrap"><h1 class="font-display text-4xl font-bold">Sorotan kampus akan segera hadir</h1></div></section>
@endif

@if (!empty($welcome))
<section id="sambutan-rektor" class="page-wrap section-space">
    <div class="grid overflow-hidden rounded-2xl border border-border bg-card shadow-sm lg:grid-cols-12">
        <div class="relative min-h-[320px] bg-subtle sm:min-h-[390px] lg:col-span-5">
            @if ($welcomeImage)
                <img src="{{ $welcomeImage }}" alt="Foto {{ $welcome['author'] ?? 'Rektor' }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
            @else
                <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-primary-container via-subtle to-accent-soft"><x-public.icon name="school" class="h-28 w-28 text-primary/30" /></div>
            @endif
            @if (!empty($welcome['author']))<div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-primary/90 to-transparent p-6 pt-20 text-white">
                <p class="font-display text-2xl font-bold">{{ $welcome['author'] }}</p>
                <p class="mt-1 text-sm text-blue-100">{{ $welcome['position'] ?? '' }}</p>
            </div>@endif
        </div>
        <div class="flex flex-col justify-center p-6 sm:p-10 lg:col-span-7 lg:p-12">
            <span class="eyebrow">Sambutan Rektor</span>
            <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-primary sm:text-4xl">{{ $welcome['heading'] ?? '' }}</h2>
            <div class="prose-copy mt-5 text-sm leading-7 text-secondary sm:text-base">
                <p>{{ $welcome['body'] ?? '' }}</p>
            </div>
            <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center gap-2 self-start text-sm font-bold text-primary hover:text-primary-hover">Kenali universitas kami <x-public.icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
    </div>
</section>
@endif

<section class="bg-white py-16 sm:py-20">
    <div class="page-wrap">
        <div class="mb-8 grid gap-10 lg:grid-cols-2">
            <div>
                <x-public.section-title eyebrow="Kabar Kampus" title="Berita Terbaru" link="{{ route('news.index', ['jenis' => 'Berita']) }}" link-label="Semua berita" />
                <div class="mt-6 grid gap-3">
                    @foreach ($news as $post)
                        <x-public.news-card :post="$post" :compact="true" />
                    @endforeach
                </div>
            </div>
            <div>
                <x-public.section-title eyebrow="Informasi Resmi" title="Pengumuman" link="{{ route('news.index', ['jenis' => 'Pengumuman']) }}" link-label="Semua pengumuman" />
                <div class="mt-6 grid gap-3">
                    @foreach ($announcements as $announcement)
                        <a href="{{ route('news.show', $announcement['slug']) }}" class="surface-card group flex min-h-[132px] overflow-hidden">
                            <span class="block w-24 shrink-0 overflow-hidden bg-subtle sm:w-28">
                                @if ($announcement['image'])
                                    <img src="{{ $announcement['image'] }}" alt="" class="h-full min-h-[132px] w-full object-cover" loading="lazy">
                                @else
                                    <x-public.image-placeholder class="h-full min-h-[132px] w-full" />
                                @endif
                            </span>
                            <span class="flex min-w-0 flex-1 flex-col justify-center p-3 sm:p-4"><span class="text-[11px] font-semibold text-secondary">{{ $announcement['date'] }}</span><span class="mt-1 line-clamp-2 font-semibold leading-5 text-ink group-hover:text-primary">{{ $announcement['title'] }}</span><span class="mt-1 line-clamp-2 text-xs leading-5 text-secondary">{{ $announcement['excerpt'] }}</span></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section id="program-studi" class="page-wrap section-space">
    <x-public.section-title eyebrow="Pendidikan Berkualitas" title="Program Studi Pilihan" description="Temukan bidang studi yang sesuai dengan minat dan cita-cita Anda." link="{{ route('programs.index') }}" link-label="Lihat semua program" />
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($programs as $program)
            <a href="{{ route('programs.show', $program['slug']) }}" class="surface-card group flex h-full flex-col p-6">
                <div class="flex items-start justify-between gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-container text-primary"><x-public.icon name="school" class="h-6 w-6" /></span>@if($program['accreditation'])<span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-800">Akreditasi {{ $program['accreditation'] }}</span>@endif</div>
                <p class="mt-5 text-xs font-bold uppercase tracking-wider text-secondary">{{ $program['degree'] }} · {{ $program['faculty'] }}</p>
                <h3 class="mt-2 font-display text-2xl font-bold leading-tight text-primary group-hover:text-primary-hover">{{ $program['name'] }}</h3>
                <p class="mt-3 flex-1 text-sm leading-6 text-secondary">{{ $program['description'] }}</p>
                <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-primary">Lihat program <x-public.icon name="arrow-right" class="h-4 w-4" /></span>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-primary py-16 text-white sm:py-20">
    <div class="page-wrap">
        <x-public.section-title eyebrow="Belajar di Kampus" title="Ruang untuk mencoba hal baru" description="Fasilitas yang mendukung pembelajaran, penelitian, dan kolaborasi setiap hari." link="{{ route('facilities.index') }}" link-label="Jelajahi fasilitas" :light="true" />
        <div class="mt-8 grid gap-5 md:grid-cols-2">
            @foreach ($facilities as $facility)
                <article class="overflow-hidden rounded-xl border border-white/15 bg-white/10 sm:grid sm:grid-cols-5">
                    @if ($facility['image'])
                        <img src="{{ $facility['image'] }}" alt="{{ $facility['name'] }}" class="h-48 w-full object-cover sm:col-span-2 sm:h-full" loading="lazy">
                    @else
                        <x-public.image-placeholder icon="book" class="h-48 w-full sm:h-full sm:min-h-48 sm:col-span-2" />
                    @endif
                    <div class="p-5 sm:col-span-3 sm:p-6"><span class="text-xs font-bold uppercase tracking-wider text-accent">{{ $facility['category'] }}</span><h3 class="mt-2 font-display text-2xl font-bold">{{ $facility['name'] }}</h3><p class="mt-2 text-sm leading-6 text-blue-100">{{ $facility['description'] }}</p></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="page-wrap section-space">
    <x-public.section-title eyebrow="Modul Khusus Akademik" title="Perangkat ajar terbaru" description="Akses bahan pembelajaran pilihan dari para pengajar Universitas Pendidikan." link="{{ route('materials.index') }}" link-label="Buka repositori" />
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($materials as $material)
            <x-public.material-card :material="$material" />
        @endforeach
    </div>
</section>

<section class="bg-[#f1f5f9] py-16 sm:py-20">
    <div class="page-wrap">
        <x-public.section-title eyebrow="Cerita Komunitas" title="Tumbuh bersama pendidikan" description="Pengalaman nyata dari mahasiswa, alumni, dan mitra kampus." />
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <figure class="rounded-xl border border-border bg-white p-6 sm:p-7">
                    <x-public.icon name="quote" class="h-7 w-7 text-accent" />
                    <blockquote class="mt-4 text-sm leading-6 text-secondary">“{{ $testimonial['quote'] }}”</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3 border-t border-border pt-5">
                        @if($testimonial['avatar'])<img src="{{ $testimonial['avatar'] }}" alt="" class="h-11 w-11 rounded-full object-cover">@else<span class="flex h-11 w-11 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">{{ $testimonial['initials'] }}</span>@endif
                        <span><span class="block text-sm font-bold text-ink">{{ $testimonial['name'] }}</span><span class="mt-1 block text-xs text-secondary">{{ $testimonial['role'] }}</span></span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endsection
