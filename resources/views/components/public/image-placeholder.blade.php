@props(['icon' => 'sparkles'])

<div {{ $attributes->class(['relative isolate flex min-h-40 items-center justify-center overflow-hidden bg-gradient-to-br from-primary-container via-subtle to-accent-soft']) }} aria-hidden="true">
    <span class="absolute -right-5 -top-7 h-24 w-24 rounded-full border-[14px] border-white/45"></span>
    <span class="absolute -bottom-8 -left-7 h-24 w-24 rounded-full bg-white/35"></span>
    <span class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-white/70 bg-white/75 text-primary shadow-sm">
        <x-public.icon :name="$icon" class="h-6 w-6" />
    </span>
</div>
