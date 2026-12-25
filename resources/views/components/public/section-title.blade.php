@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'link' => null,
    'linkLabel' => 'Lihat semua',
    'light' => false,
])

<div {{ $attributes->class(['flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="max-w-2xl">
        @if ($eyebrow)
            <p @class(['eyebrow mb-3', 'text-accent' => $light])>{{ $eyebrow }}</p>
        @endif
        <h2 @class(['font-display text-3xl font-bold leading-tight sm:text-4xl', 'text-white' => $light, 'text-primary' => ! $light])>{{ $title }}</h2>
        @if ($description)
            <p @class(['mt-3 max-w-2xl text-sm leading-6 sm:text-base sm:leading-7', 'text-blue-100' => $light, 'text-secondary' => ! $light])>{{ $description }}</p>
        @endif
    </div>
    @if ($link)
        <a href="{{ $link }}" @class([
            'inline-flex shrink-0 items-center gap-2 self-start rounded-md border px-4 py-2.5 text-sm font-bold transition sm:self-auto',
            'border-accent/70 text-accent hover:border-accent hover:bg-white/10 hover:text-white' => $light,
            'border-border text-primary hover:border-primary hover:bg-white' => ! $light,
        ])>
            {{ filled($linkLabel) ? $linkLabel : 'Lihat semua' }} <x-public.icon name="arrow-right" class="h-4 w-4" />
        </a>
    @endif
</div>
