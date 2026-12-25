<footer class="bg-primary text-white">
    <div class="page-wrap grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4 lg:gap-8 lg:py-16">
        <div class="lg:col-span-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-accent text-primary"><x-public.icon name="school" class="h-7 w-7" /></span>
                <span class="font-display text-2xl font-bold">Universitas Pendidikan</span>
            </a>
            <p class="mt-4 max-w-md text-sm leading-6 text-blue-100">Mendidik dengan hati, mengembangkan pengetahuan, dan menghadirkan pendidikan yang bermakna bagi semua.</p>
        </div>
        <div>
            <h2 class="text-sm font-bold uppercase tracking-[0.14em] text-accent">Jelajahi</h2>
            <ul class="mt-4 grid gap-3 text-sm text-blue-100">
                <li><a class="transition hover:text-accent" href="{{ route('profile') }}">Profil Universitas</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('programs.index') }}">Program Studi</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('facilities.index') }}">Fasilitas Kampus</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('news.index') }}">Berita &amp; Pengumuman</a></li>
            </ul>
        </div>
        @foreach ($siteLinkGroups as $group => $links)
            <div>
                <h2 class="text-sm font-bold uppercase tracking-[0.14em] text-accent">{{ $group }}</h2>
                <ul class="mt-4 grid gap-3 text-sm text-blue-100">
                    @foreach ($links as $link)
                        <li><a class="transition hover:text-accent" href="{{ $link->url }}">{{ $link->label }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
    <div class="border-t border-white/15">
        <div class="page-wrap flex flex-col gap-2 py-5 text-xs text-blue-200 sm:flex-row sm:items-center sm:justify-between">
            <span>© {{ date('Y') }} Universitas Pendidikan. Hak cipta dilindungi.</span>
            <span>Belajar bersama, berdampak untuk semua.</span>
        </div>
    </div>
</footer>
