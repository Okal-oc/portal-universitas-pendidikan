@extends('layouts.public')

@section('title', $label)

@section('content')
<section class="bg-primary py-10 text-white sm:py-14">
    <div class="page-wrap">
        <nav class="mb-5 flex items-center gap-2 text-xs font-semibold text-blue-200" aria-label="Breadcrumb"><a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><span class="text-white">{{ $label }}</span></nav>
        <p class="eyebrow text-accent">Area Pengelola</p><h1 class="mt-2 font-display text-4xl font-bold">{{ $label }}</h1>
        <p class="mt-2 text-sm text-blue-100">{{ $records->total() }} data tersimpan.</p>
    </div>
</section>
<section class="page-wrap py-8 sm:py-10">
    <div class="overflow-hidden rounded-xl border border-border bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-subtle text-xs uppercase tracking-wide text-secondary"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Slug / Keterangan</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Dibuat</th></tr></thead>
                <tbody class="divide-y divide-border">
                    @forelse ($records as $record)
                        <tr><td class="px-5 py-4 font-semibold text-ink">{{ $record->name ?? $record->title ?? $record->label ?? $record->page_key ?? $record->author_name }}</td><td class="px-5 py-4 text-secondary">{{ $record->slug ?? $record->category ?? $record->role ?? $record->group_name ?? '—' }}</td><td class="px-5 py-4"><span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-bold text-green-800">{{ isset($record->is_published) ? ($record->is_published ? 'Terbit' : 'Draft') : ($record->role ?? 'Aktif') }}</span></td><td class="px-5 py-4 text-secondary">{{ $record->created_at?->format('d M Y') ?? '—' }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-12 text-center text-secondary">Belum ada data pada modul ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($records->hasPages())<div class="border-t border-border px-5 py-4">{{ $records->links() }}</div>@endif
    </div>
    <a href="{{ route('admin.dashboard') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline"><x-public.icon name="chevron-left" class="h-4 w-4" />Kembali ke dashboard</a>
</section>
@endsection
