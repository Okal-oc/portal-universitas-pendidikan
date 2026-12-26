<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortalModuleRequest;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class AdminModuleController extends Controller
{
    /** @var array<string, array{model: class-string<Model>, label: string, search: list<string>, fields: list<array<string, mixed>>}> */
    private const MODULES = [
        'hero-slides' => ['model' => HeroSlide::class, 'label' => 'Hero Slider', 'search' => ['title', 'eyebrow', 'description'], 'fields' => [
            ['name' => 'eyebrow', 'label' => 'Label kecil', 'type' => 'text'], ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true], ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
            ['name' => 'primary_cta_label', 'label' => 'Label tombol utama', 'type' => 'text'], ['name' => 'primary_cta_url', 'label' => 'URL tombol utama', 'type' => 'text'],
            ['name' => 'secondary_cta_label', 'label' => 'Label tombol kedua', 'type' => 'text'], ['name' => 'secondary_cta_url', 'label' => 'URL tombol kedua', 'type' => 'text'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'required' => true], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'pages' => ['model' => Page::class, 'label' => 'Halaman Profil', 'search' => ['title', 'page_key'], 'fields' => [
            ['name' => 'page_key', 'label' => 'Kunci halaman', 'type' => 'text', 'required' => true], ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
            ['name' => 'content.heading', 'label' => 'Heading sambutan (welcome)', 'type' => 'text'], ['name' => 'content.body', 'label' => 'Isi sambutan (welcome)', 'type' => 'textarea'],
            ['name' => 'content.author', 'label' => 'Nama rektor (welcome)', 'type' => 'text'], ['name' => 'content.position', 'label' => 'Jabatan (welcome)', 'type' => 'text'],
            ['name' => 'image', 'label' => 'Foto rektor (JPG, PNG, WebP; maks. 2 MB)', 'type' => 'image', 'accept' => '.jpg,.jpeg,.png,.webp'],
            ['name' => 'content.vision', 'label' => 'Visi (vision-mission)', 'type' => 'textarea'], ['name' => 'content.mission', 'label' => 'Misi (satu butir per baris)', 'type' => 'textarea-lines'],
            ['name' => 'content.goals', 'label' => 'Tujuan (satu butir per baris)', 'type' => 'textarea-lines'], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'study-programs' => ['model' => StudyProgram::class, 'label' => 'Program Studi', 'search' => ['name', 'slug', 'faculty', 'description'], 'fields' => [
            ['name' => 'name', 'label' => 'Nama program', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'degree', 'label' => 'Jenjang', 'type' => 'text', 'required' => true], ['name' => 'faculty', 'label' => 'Fakultas', 'type' => 'text', 'required' => true],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true], ['name' => 'accreditation', 'label' => 'Akreditasi', 'type' => 'text'],
            ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'], ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'required' => true], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'facilities' => ['model' => Facility::class, 'label' => 'Fasilitas', 'search' => ['name', 'slug', 'category', 'description', 'location'], 'fields' => [
            ['name' => 'name', 'label' => 'Nama fasilitas', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'required' => true], ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
            ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text'], ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'required' => true], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'posts' => ['model' => Post::class, 'label' => 'Berita & Pengumuman', 'search' => ['title', 'slug', 'type', 'author_name', 'excerpt', 'body'], 'fields' => [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'type', 'label' => 'Jenis', 'type' => 'select', 'required' => true, 'options' => ['Berita' => 'Berita', 'Pengumuman' => 'Pengumuman']],
            ['name' => 'author_name', 'label' => 'Penulis', 'type' => 'text', 'required' => true], ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'required' => true],
            ['name' => 'body', 'label' => 'Isi berita', 'type' => 'textarea', 'required' => true], ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
            ['name' => 'published_at', 'label' => 'Tanggal terbit', 'type' => 'datetime-local'], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'testimonials' => ['model' => Testimonial::class, 'label' => 'Testimoni', 'search' => ['quote', 'author_name', 'author_role'], 'fields' => [
            ['name' => 'quote', 'label' => 'Testimoni', 'type' => 'textarea', 'required' => true], ['name' => 'author_name', 'label' => 'Nama pemberi testimoni', 'type' => 'text', 'required' => true],
            ['name' => 'author_role', 'label' => 'Peran / afiliasi', 'type' => 'text', 'required' => true], ['name' => 'image', 'label' => 'Foto profil', 'type' => 'image'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'required' => true], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'site-links' => ['model' => SiteLink::class, 'label' => 'Tautan Situs', 'search' => ['label', 'url', 'group_name'], 'fields' => [
            ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true], ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'required' => true],
            ['name' => 'group_name', 'label' => 'Grup', 'type' => 'text', 'required' => true], ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'required' => true], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
        'users' => ['model' => User::class, 'label' => 'Manajemen Pengguna', 'search' => ['name', 'email', 'role'], 'fields' => [
            ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true], ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ['name' => 'role', 'label' => 'Peran', 'type' => 'select', 'required' => true, 'options' => ['admin' => 'Admin', 'editor' => 'Editor']], ['name' => 'password', 'label' => 'Kata sandi', 'type' => 'password'],
            ['name' => 'password_confirmation', 'label' => 'Ulangi kata sandi', 'type' => 'password'],
        ]],
        'teaching-materials' => ['model' => TeachingMaterial::class, 'label' => 'Perangkat Ajar', 'search' => ['title', 'slug', 'category', 'author_name', 'description'], 'fields' => [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true], ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
            ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'required' => true], ['name' => 'study_program_id', 'label' => 'Program studi', 'type' => 'program-select'],
            ['name' => 'author_name', 'label' => 'Nama penyusun', 'type' => 'text', 'required' => true], ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
            ['name' => 'file', 'label' => 'Berkas PDF/DOCX/PPTX (maks. 10 MB)', 'type' => 'file', 'required' => true], ['name' => 'cover', 'label' => 'Sampul (maks. 2 MB)', 'type' => 'image'], ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
        ]],
    ];

    public function dashboard(Request $request): View
    {
        $modules = collect(self::MODULES)
            ->filter(fn (array $config): bool => Gate::allows('viewAny', $config['model']))
            ->map(fn (array $config, string $key): array => [
                'key' => $key,
                'label' => $config['label'],
                'count' => $config['model']::query()->count(),
            ])->values();

        $stats = [
            'posts' => Post::query()->count(),
            'teaching_materials' => TeachingMaterial::query()->count(),
            'downloads' => TeachingMaterial::query()->sum('download_count'),
        ];

        if ($request->user()->isAdmin()) {
            $stats['users'] = User::query()->count();
        }

        return view('admin.dashboard', compact('modules', 'stats'));
    }

    public function index(Request $request): View
    {
        $module = $this->module($request);
        $config = self::MODULES[$module];
        $model = $config['model'];
        Gate::authorize('viewAny', $model);
        $search = trim((string) $request->query('q', ''));
        $query = $model::query();

        if ($search !== '') {
            $query->where(fn ($builder) => collect($config['search'])->each(
                fn (string $column, int $index) => $index === 0
                    ? $builder->whereLike($column, '%'.$search.'%')
                    : $builder->orWhereLike($column, '%'.$search.'%'),
            ));
        }

        $records = $query->latest()->paginate(15)->withQueryString();

        return view('admin.modules.index', compact('module', 'config', 'records', 'search'));
    }

    public function create(Request $request): View
    {
        return $this->form($request, null);
    }

    public function store(PortalModuleRequest $request): RedirectResponse
    {
        $module = $this->module($request);
        $model = self::MODULES[$module]['model'];
        $data = $this->prepareData($request, $module, $request->validated());
        $record = $model::query()->create($data);

        return redirect()->route('admin.'.$module.'.index')->with('status', self::MODULES[$module]['label'].' berhasil ditambahkan.');
    }

    public function edit(Request $request): View
    {
        $module = $this->module($request);
        $model = self::MODULES[$module]['model'];
        $record = $model::query()->findOrFail($request->route('record'));
        Gate::authorize('update', $record);

        return $this->form($request, $record);
    }

    public function update(PortalModuleRequest $request): RedirectResponse
    {
        $module = $this->module($request);
        $model = self::MODULES[$module]['model'];
        $record = $model::query()->findOrFail($request->route('record'));
        $data = $this->prepareData($request, $module, $request->validated(), $record);
        $oldFiles = collect($this->fileAttributes($module))
            ->filter(fn (string $attribute): bool => array_key_exists($attribute, $data) && $record->{$attribute} !== null && $record->{$attribute} !== $data[$attribute])
            ->mapWithKeys(fn (string $attribute): array => [$attribute => $record->{$attribute}]);
        $record->update($data);

        foreach ($oldFiles as $path) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }

        return redirect()->route('admin.'.$module.'.index')->with('status', self::MODULES[$module]['label'].' berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $module = $this->module($request);
        $model = self::MODULES[$module]['model'];
        $record = $model::query()->findOrFail($request->route('record'));
        Gate::authorize('delete', $record);

        $oldFiles = collect($this->fileAttributes($module))
            ->mapWithKeys(fn (string $attribute): array => [$attribute => $record->{$attribute}])
            ->filter();
        $record->delete();

        foreach ($oldFiles as $path) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }

        return redirect()->route('admin.'.$module.'.index')->with('status', self::MODULES[$module]['label'].' berhasil dihapus.');
    }

    private function form(Request $request, ?Model $record): View
    {
        $module = $this->module($request);
        $config = self::MODULES[$module];
        Gate::authorize($record === null ? 'create' : 'update', $record === null ? $config['model'] : $record);
        $programs = StudyProgram::query()->orderBy('name')->get(['id', 'name', 'degree']);

        return view('admin.modules.form', compact('module', 'config', 'record', 'programs'));
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function prepareData(PortalModuleRequest $request, string $module, array $data, ?Model $record = null): array
    {
        $uploadFields = $module === 'teaching-materials'
            ? ['file' => 'file_path', 'cover' => 'cover_path']
            : ['image' => match ($module) {
                'posts', 'study-programs', 'facilities', 'hero-slides', 'pages' => 'image_path',
                'testimonials' => 'avatar_path',
                default => null,
            }];

        foreach ($uploadFields as $input => $attribute) {
            if ($attribute === null) {
                continue;
            }
            if ($request->hasFile($input)) {
                $disk = (string) config('filesystems.default');

                try {
                    $newPath = $request->file($input)->store('portal/'.$module, $disk);
                } catch (Throwable $exception) {
                    Log::error('Unggahan berkas gagal disimpan ke storage.', [
                        'disk' => $disk,
                        'module' => $module,
                        'field' => $input,
                        'exception_message' => $exception->getMessage(),
                        'exception' => $exception,
                    ]);

                    throw new RuntimeException('Unggahan berkas gagal disimpan.', previous: $exception);
                }

                if (! is_string($newPath)) {
                    Log::error('Storage gagal menyimpan berkas dan tidak mengembalikan path.', [
                        'disk' => $disk,
                        'module' => $module,
                        'field' => $input,
                    ]);

                    throw new RuntimeException('Unggahan berkas gagal disimpan.');
                }

                $data[$attribute] = $newPath;
            } elseif ($record !== null) {
                unset($data[$attribute]);
            }
            unset($data[$input]);
        }

        if ($module === 'teaching-materials' && $request->hasFile('file')) {
            $data['file_size'] = $request->file('file')->getSize();
            $data['file_type'] = Str::upper($request->file('file')->getClientOriginalExtension());
        }

        if ($module === 'users') {
            if (($data['password'] ?? '') === '') {
                unset($data['password']);
            }
            unset($data['password_confirmation']);
        }

        if ($module !== 'users' && ! array_key_exists('is_published', $data)) {
            $data['is_published'] = false;
        }

        return $data;
    }

    /** @return list<string> */
    private function fileAttributes(string $module): array
    {
        return match ($module) {
            'hero-slides', 'study-programs', 'facilities', 'posts', 'pages' => ['image_path'],
            'testimonials' => ['avatar_path'],
            'teaching-materials' => ['file_path', 'cover_path'],
            default => [],
        };
    }

    private function module(Request $request): string
    {
        $module = (string) $request->route('module');
        abort_unless(isset(self::MODULES[$module]), 404);

        return $module;
    }
}
