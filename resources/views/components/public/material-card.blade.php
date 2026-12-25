@props(['material'])

<article class="surface-card flex h-full flex-col p-5 sm:p-6">
    <div class="flex items-center justify-between gap-3">
        <span class="rounded-sm bg-primary-container px-2.5 py-1 text-xs font-bold text-primary">{{ $material['category'] }}</span>
        <span class="inline-flex items-center gap-1.5 rounded-sm border border-border bg-subtle px-2 py-1 font-mono text-xs font-semibold text-secondary">
            <x-public.icon name="file" class="h-3.5 w-3.5" />{{ $material['file_type'] }}
        </span>
    </div>
    <h3 class="mt-4 font-semibold leading-6 text-ink">
        <a href="{{ route('materials.show', $material['slug']) }}" class="transition hover:text-primary">{{ $material['title'] }}</a>
    </h3>
    <p class="mt-2 text-sm leading-5 text-secondary">{{ $material['program'] }}</p>
    <p class="mt-1 text-sm text-secondary">{{ $material['author'] }}</p>
    <div class="mt-5 flex items-center justify-between gap-2 border-t border-border pt-4 font-mono text-xs text-secondary">
        <span class="inline-flex items-center gap-1.5"><x-public.icon name="hard-drive" class="h-4 w-4" />{{ $material['size'] }}</span>
        <span class="inline-flex items-center gap-1.5"><x-public.icon name="download" class="h-4 w-4" />{{ $material['downloads'] }}</span>
    </div>
    <div class="mt-4 grid grid-cols-2 gap-2">
        <a href="{{ route('materials.show', $material['slug']) }}" class="inline-flex min-h-10 items-center justify-center rounded-md border border-border px-3 text-sm font-bold text-primary transition hover:bg-subtle">Detail</a>
        <a href="{{ route('materials.download', $material['slug']) }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-md bg-primary px-3 text-sm font-bold text-white transition hover:bg-primary-hover">
            <x-public.icon name="download" class="h-4 w-4" />Unduh
        </a>
    </div>
</article>
