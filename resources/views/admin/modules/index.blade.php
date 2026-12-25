@extends('layouts.public')

@section('title', $config['label'])

@section('content')
<section class="bg-primary py-10 text-white sm:py-14">
    <div class="page-wrap">
        <nav class="mb-5 flex items-center gap-2 text-xs font-semibold text-blue-200" aria-label="Breadcrumb"><a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><span class="text-white">{{ $config['label'] }}</span></nav>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="eyebrow text-accent">Area Pengelola</p><h1 class="mt-2 font-display text-4xl font-bold">{{ $config['label'] }}</h1><p class="mt-2 text-sm text-blue-100">{{ $records->total() }} data tersimpan.</p></div>
            <a href="{{ route('admin.'.$module.'.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-accent px-4 py-2 text-sm font-bold text-primary hover:bg-yellow-300"><span aria-hidden="true">+</span>Tambah data</a>
        </div>
    </div>
</section>
<section class="page-wrap py-8 sm:py-10">
    @if (session('status'))<div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">{{ session('status') }}</div>@endif
    <form method="GET" action="{{ route('admin.'.$module.'.index') }}" class="mb-5 flex flex-col gap-3 rounded-xl border border-border bg-white p-4 sm:flex-row">
        <label class="flex-1 text-sm font-semibold">Cari {{ strtolower($config['label']) }}
            <input type="search" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..." class="mt-2 min-h-11 w-full rounded-md border border-border bg-surface px-3 text-sm font-normal focus:border-primary focus:ring-2 focus:ring-primary/15">
        </label>
        <div class="flex items-end gap-2"><button class="min-h-11 rounded-md bg-primary px-5 text-sm font-bold text-white hover:bg-primary-hover" type="submit">Cari</button><a href="{{ route('admin.'.$module.'.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-border px-4 text-sm font-semibold text-secondary">Reset</a></div>
    </form>
    <div class="overflow-hidden rounded-xl border border-border bg-white">
        <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-subtle text-xs uppercase tracking-wide text-secondary"><tr><th class="px-5 py-4">Konten</th><th class="px-5 py-4">Slug / Keterangan</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Dibuat</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-border">
                @forelse ($records as $record)
                    @php($title = $record->name ?? $record->title ?? $record->label ?? $record->page_key ?? $record->author_name ?? \Illuminate\Support\Str::limit($record->quote ?? '', 55))
                    @php($detail = $record->slug ?? $record->category ?? $record->role ?? $record->group_name ?? $record->email ?? '')
                    <tr>
                        <td class="px-5 py-4 font-semibold text-ink">{{ $title }}</td>
                        <td class="px-5 py-4 text-secondary">{{ $detail ?: '—' }}</td>
                        <td class="px-5 py-4"><span @class(['rounded-full px-2.5 py-1 text-xs font-bold', 'bg-green-50 text-green-800' => !isset($record->is_published) || $record->is_published, 'bg-amber-50 text-amber-800' => isset($record->is_published) && !$record->is_published])>{{ isset($record->is_published) ? ($record->is_published ? 'Terbit' : 'Draft') : ($record->role ?? 'Aktif') }}</span></td>
                        <td class="px-5 py-4 text-secondary">{{ $record->created_at?->format('d M Y') ?? '—' }}</td>
                        <td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.'.$module.'.edit', $record->getKey()) }}" class="rounded-md border border-border px-3 py-2 text-xs font-bold text-primary hover:bg-subtle">Ubah</a><form method="POST" action="{{ route('admin.'.$module.'.destroy', $record->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit" class="rounded-md border border-red-200 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-50">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-secondary">Belum ada data yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        @if ($records->hasPages())<div class="border-t border-border px-5 py-4">{{ $records->links() }}</div>@endif
    </div>
    <a href="{{ route('admin.dashboard') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline"><x-public.icon name="chevron-left" class="h-4 w-4" />Kembali ke dashboard</a>
</section>
@endsection
