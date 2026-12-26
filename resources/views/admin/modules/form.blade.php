@extends('layouts.public')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$config['label'])

@section('content')
<section class="bg-primary py-10 text-white sm:py-14"><div class="page-wrap"><nav class="mb-5 flex items-center gap-2 text-xs font-semibold text-blue-200" aria-label="Breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><a href="{{ route('admin.'.$module.'.index') }}">{{ $config['label'] }}</a><x-public.icon name="chevron-right" class="h-3.5 w-3.5" /><span class="text-white">{{ $record ? 'Ubah' : 'Tambah' }}</span></nav><p class="eyebrow text-accent">Area Pengelola</p><h1 class="mt-2 font-display text-4xl font-bold">{{ $record ? 'Ubah ' : 'Tambah ' }}{{ $config['label'] }}</h1></div></section>
<section class="page-wrap py-8 sm:py-10">
    <form method="POST" action="{{ $record ? route('admin.'.$module.'.update', $record->getKey()) : route('admin.'.$module.'.store') }}" enctype="multipart/form-data" class="grid gap-6 rounded-xl border border-border bg-white p-5 sm:p-8 lg:grid-cols-2">
        @csrf
        @if ($record) @method('PUT') @endif
        @foreach ($config['fields'] as $field)
            @continue($module === 'pages' && $field['name'] === 'image' && $record && $record->page_key !== 'welcome')
            @php
                $fieldName = $field['name'];
                $fieldValue = old($fieldName, data_get($record, $fieldName));
                if (in_array($field['type'], ['textarea-lines'], true) && is_array($fieldValue)) $fieldValue = implode("\n", $fieldValue);
                if ($field['type'] === 'datetime-local' && $fieldValue) $fieldValue = \Illuminate\Support\Carbon::parse($fieldValue)->format('Y-m-d\\TH:i');
                $isRequired = ($field['required'] ?? false) && !($record && in_array($field['type'], ['file', 'password'], true));
                $inputName = str_replace('.', '[', $fieldName);
                if (str_contains($inputName, '[')) $inputName .= ']';
            @endphp
            <div @class(['grid gap-2', 'lg:col-span-2' => in_array($field['type'], ['textarea', 'textarea-lines', 'image', 'file'], true)])>
                @if ($field['type'] === 'checkbox')
                    <label class="flex min-h-11 items-center gap-3 text-sm font-semibold text-ink"><input type="hidden" name="{{ $fieldName }}" value="0"><input type="checkbox" name="{{ $fieldName }}" value="1" @checked((bool) $fieldValue) class="rounded border-border text-primary focus:ring-primary">{{ $field['label'] }}</label>
                @else
                    <label for="field-{{ str_replace('.', '-', $fieldName) }}" class="text-sm font-semibold text-ink">{{ $field['label'] }} @if($isRequired)<span class="text-red-700">*</span>@endif</label>
                    @if ($field['type'] === 'textarea' || $field['type'] === 'textarea-lines')
                        <textarea id="field-{{ str_replace('.', '-', $fieldName) }}" name="{{ $inputName }}" rows="{{ $field['type'] === 'textarea-lines' ? 5 : 6 }}" @required($isRequired) class="w-full rounded-md border border-border bg-surface px-3 py-2 text-sm focus:border-primary focus:ring-2 focus:ring-primary/15">{{ $fieldValue }}</textarea>
                    @elseif ($field['type'] === 'select')
                        <select id="field-{{ $fieldName }}" name="{{ $fieldName }}" @required($isRequired) class="min-h-11 rounded-md border border-border bg-surface px-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/15"><option value="">Pilih...</option>@foreach($field['options'] as $optionValue => $optionLabel)<option value="{{ $optionValue }}" @selected((string)$fieldValue === (string)$optionValue)>{{ $optionLabel }}</option>@endforeach</select>
                    @elseif ($field['type'] === 'program-select')
                        <select id="field-{{ $fieldName }}" name="{{ $fieldName }}" class="min-h-11 rounded-md border border-border bg-surface px-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/15"><option value="">Tanpa program studi</option>@foreach($programs as $program)<option value="{{ $program->id }}" @selected((string)$fieldValue === (string)$program->id)>{{ $program->degree }} {{ $program->name }}</option>@endforeach</select>
                    @elseif (in_array($field['type'], ['image', 'file'], true))
                        @php
                            $currentPath = match ($fieldName) { 'image' => $record->image_path ?? $record->avatar_path ?? null, 'cover' => $record->cover_path ?? null, 'file' => $record->file_path ?? null, default => null };
                            $disk = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'));
                        @endphp
                        @if ($currentPath)
                            <p class="text-xs text-secondary">Berkas saat ini: {{ basename($currentPath) }}</p>
                            @if ($field['type'] === 'image')<img src="{{ $disk->exists($currentPath) ? (\Illuminate\Support\Str::startsWith($currentPath, 'portal/') ? route('media.show', ['path' => $currentPath]) : $disk->url($currentPath)) : asset($currentPath) }}" alt="Pratinjau {{ $field['label'] }}" class="h-32 w-fit max-w-full rounded-lg border border-border object-cover">@endif
                            @if ($fieldName === 'file')<span class="text-xs text-secondary">Berkas sudah tersimpan.</span>@endif
                        @endif
                        <input id="field-{{ $fieldName }}" type="file" name="{{ $fieldName }}" @required($isRequired) accept="{{ $field['type'] === 'image' ? ($field['accept'] ?? 'image/*') : '.pdf,.docx,.pptx' }}" class="block w-full rounded-md border border-border bg-surface text-sm file:mr-4 file:min-h-11 file:border-0 file:bg-primary-container file:px-4 file:font-semibold file:text-primary">
                        <span class="text-xs text-secondary">{{ $field['type'] === 'image' ? 'JPG, PNG, WebP, maks. 2 MB.' : 'PDF, DOCX, atau PPTX, maks. 10 MB.' }}</span>
                    @else
                        <input id="field-{{ $fieldName }}" type="{{ $field['type'] }}" name="{{ $fieldName }}" value="{{ $fieldValue }}" @required($isRequired) @if($field['type'] === 'password') autocomplete="new-password" @endif class="min-h-11 w-full rounded-md border border-border bg-surface px-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/15">
                    @endif
                @endif
                @error($fieldName)<span class="text-xs font-medium text-red-700">{{ $message }}</span>@enderror
            </div>
        @endforeach
        <div class="flex flex-wrap gap-3 border-t border-border pt-5 lg:col-span-2"><button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-primary px-5 text-sm font-bold text-white hover:bg-primary-hover">Simpan</button><a href="{{ route('admin.'.$module.'.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-border px-5 text-sm font-semibold text-secondary hover:bg-subtle">Batal</a></div>
    </form>
</section>
@endsection
