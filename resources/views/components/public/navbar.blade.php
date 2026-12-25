<header class="sticky top-0 z-40 border-b border-white/10 bg-primary text-white shadow-lg shadow-primary/10" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="page-wrap flex min-h-[76px] items-center justify-between gap-4 py-3">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 rounded-md" aria-label="Universitas Pendidikan, beranda">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                <x-public.icon name="school" class="h-7 w-7" />
            </span>
            <span class="flex min-w-0 flex-col">
                <span class="truncate font-display text-xl font-bold leading-tight sm:text-2xl">Universitas Pendidikan</span>
                <span class="hidden text-xs text-primary-container sm:block">Portal Akademik &amp; Perangkat Ajar</span>
            </span>
        </a>

        <nav class="hidden items-center gap-5 xl:flex" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" @class(['py-2 text-sm font-semibold transition-colors hover:text-accent', 'text-accent' => request()->routeIs('home'), 'text-white' => ! request()->routeIs('home')])>Beranda</a>
            <a href="{{ route('profile') }}" @class(['py-2 text-sm font-semibold transition-colors hover:text-accent', 'text-accent' => request()->routeIs('profile'), 'text-white' => ! request()->routeIs('profile')])>Profil</a>
            <a href="{{ route('programs.index') }}" @class(['py-2 text-sm font-semibold transition-colors hover:text-accent', 'text-accent' => request()->routeIs('programs.*'), 'text-white' => ! request()->routeIs('programs.*')])>Program Studi</a>
            <a href="{{ route('facilities.index') }}" @class(['py-2 text-sm font-semibold transition-colors hover:text-accent', 'text-accent' => request()->routeIs('facilities.*'), 'text-white' => ! request()->routeIs('facilities.*')])>Fasilitas</a>
            <a href="{{ route('news.index') }}" @class(['py-2 text-sm font-semibold transition-colors hover:text-accent', 'text-accent' => request()->routeIs('news.*'), 'text-white' => ! request()->routeIs('news.*')])>Berita</a>
            <a href="{{ route('materials.index') }}" @class(['py-2 text-sm font-semibold transition-colors hover:text-accent', 'text-accent' => request()->routeIs('materials.*'), 'text-white' => ! request()->routeIs('materials.*')])>Perangkat Ajar</a>
        </nav>

        <div class="hidden shrink-0 items-center gap-3 xl:flex">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-md border border-white/30 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/10">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-md border border-white/30 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/10">Login</a>
            @endauth
            <a href="{{ route('materials.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-accent px-4 py-2.5 text-sm font-bold text-ink transition hover:bg-yellow-300">
                Jelajahi Repositori <x-public.icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>
        <button type="button" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-white/20 text-white transition hover:bg-white/10 xl:hidden" :aria-expanded="open.toString()" aria-controls="mobile-navigation" aria-label="Buka menu" @click="open = !open">
            <span x-show="!open"><x-public.icon name="menu" class="h-6 w-6" /></span>
            <span x-cloak x-show="open"><x-public.icon name="close" class="h-6 w-6" /></span>
        </button>
    </div>

    <nav id="mobile-navigation" class="page-wrap border-t border-white/10 pb-4 pt-2 xl:hidden" x-cloak x-show="open" x-transition.origin.top aria-label="Navigasi mobile">
        <div class="grid gap-1">
            <a @click="open = false" href="{{ route('home') }}" class="rounded px-3 py-3 text-sm font-semibold hover:bg-white/10">Beranda</a>
            <a @click="open = false" href="{{ route('profile') }}" class="rounded px-3 py-3 text-sm font-semibold hover:bg-white/10">Profil</a>
            <a @click="open = false" href="{{ route('programs.index') }}" class="rounded px-3 py-3 text-sm font-semibold hover:bg-white/10">Program Studi</a>
            <a @click="open = false" href="{{ route('facilities.index') }}" class="rounded px-3 py-3 text-sm font-semibold hover:bg-white/10">Fasilitas</a>
            <a @click="open = false" href="{{ route('news.index') }}" class="rounded px-3 py-3 text-sm font-semibold hover:bg-white/10">Berita &amp; Pengumuman</a>
            <a @click="open = false" href="{{ route('materials.index') }}" class="rounded bg-accent px-3 py-3 text-sm font-bold text-ink hover:bg-yellow-300">Repositori Perangkat Ajar</a>
            @auth
                <a @click="open = false" href="{{ route('admin.dashboard') }}" class="rounded border border-white/25 px-3 py-3 text-sm font-bold text-white hover:bg-white/10">Dashboard</a>
            @else
                <a @click="open = false" href="{{ route('login') }}" class="rounded border border-white/25 px-3 py-3 text-sm font-bold text-white hover:bg-white/10">Login</a>
            @endauth
        </div>
    </nav>
</header>
