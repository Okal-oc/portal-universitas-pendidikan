@props(['post', 'compact' => false])

@if ($compact)
    <article class="surface-card flex h-full min-h-[132px] overflow-hidden">
        <a href="{{ route('news.show', $post['slug']) }}" class="group block w-24 shrink-0 overflow-hidden bg-subtle sm:w-28" aria-label="Baca: {{ $post['title'] }}">
            @if ($post['image'])
                <img src="{{ asset($post['image']) }}" alt="" class="h-full min-h-[132px] w-full object-cover transition duration-300 group-hover:scale-[1.04]" loading="lazy">
            @else
                <x-public.image-placeholder class="h-full min-h-[132px] w-full" />
            @endif
        </a>
        <div class="flex min-w-0 flex-1 flex-col justify-center p-3 sm:p-4">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-semibold text-secondary">
                <span class="rounded-sm bg-primary-container px-2 py-0.5 text-primary">{{ $post['type'] }}</span>
                <span>{{ $post['date'] }}</span>
            </div>
            <h3 class="mt-2 line-clamp-2 text-sm font-bold leading-5 text-ink">
                <a href="{{ route('news.show', $post['slug']) }}" class="transition hover:text-primary">{{ $post['title'] }}</a>
            </h3>
            <p class="mt-1 line-clamp-2 text-xs leading-5 text-secondary">{{ $post['excerpt'] }}</p>
        </div>
    </article>
@else
    <article class="surface-card flex h-full flex-col overflow-hidden">
        <a href="{{ route('news.show', $post['slug']) }}" class="group block overflow-hidden bg-subtle" aria-label="Baca: {{ $post['title'] }}">
            @if ($post['image'])
                <img src="{{ asset($post['image']) }}" alt="" class="h-48 w-full object-cover transition duration-300 group-hover:scale-[1.03]" loading="lazy">
            @else
                <x-public.image-placeholder class="h-48 w-full" />
            @endif
        </a>
        <div class="flex flex-1 flex-col p-5 sm:p-6">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-secondary">
                <span class="rounded-sm bg-primary-container px-2.5 py-1 text-primary">{{ $post['type'] }}</span>
                <span>{{ $post['date'] }}</span>
            </div>
            <h3 class="mt-3 font-semibold leading-6 text-ink">
                <a href="{{ route('news.show', $post['slug']) }}" class="transition hover:text-primary">{{ $post['title'] }}</a>
            </h3>
            <p class="mt-2 flex-1 text-sm leading-6 text-secondary">{{ $post['excerpt'] }}</p>
            <a href="{{ route('news.show', $post['slug']) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-primary-hover">
                Baca selengkapnya <x-public.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </article>
@endif
