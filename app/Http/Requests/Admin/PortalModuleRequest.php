<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortalModuleRequest extends FormRequest
{
    /** @var array<string, class-string> */
    private const MODELS = [
        'hero-slides' => HeroSlide::class,
        'pages' => Page::class,
        'study-programs' => StudyProgram::class,
        'facilities' => Facility::class,
        'posts' => Post::class,
        'testimonials' => Testimonial::class,
        'site-links' => SiteLink::class,
        'users' => User::class,
        'teaching-materials' => TeachingMaterial::class,
    ];

    public function authorize(): bool
    {
        $model = self::MODELS[$this->module()] ?? abort(404);
        $ability = in_array($this->method(), ['POST'], true) || $this->routeIs('admin.*.create') ? 'create' : 'update';
        $arguments = [$model];

        if ($ability === 'update') {
            $arguments = [$model::query()->findOrFail($this->route('record'))];
        }

        return Gate::allows($ability, $arguments);
    }

    protected function prepareForValidation(): void
    {
        $module = $this->module();
        $values = $this->all();

        if ($module === 'pages') {
            $content = $values['content'] ?? [];
            foreach (['mission', 'goals'] as $key) {
                if (isset($content[$key]) && is_string($content[$key])) {
                    $content[$key] = array_values(array_filter(array_map('trim', preg_split('/\\R/', $content[$key]) ?: [])));
                }
            }
            $this->merge(['content' => $content]);
        }

        $source = match ($module) {
            'posts', 'teaching-materials' => $values['title'] ?? null,
            'study-programs', 'facilities' => $values['name'] ?? null,
            default => null,
        };

        if ($source !== null) {
            $model = self::MODELS[$module];
            $currentId = $this->route('record');
            $baseSlug = Str::slug((string) (! empty($values['slug']) ? $values['slug'] : $source)) ?: 'konten';
            $slug = $baseSlug;
            $suffix = 2;
            $query = fn (string $candidate) => $model::query()->where('slug', $candidate)
                ->when($currentId, fn ($query) => $query->where('id', '!=', $currentId));

            while ($query($slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            $this->merge(['slug' => $slug]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $module = $this->module();
        $currentId = $this->route('record');
        $pageKey = (string) $this->input('page_key');
        $unique = fn (string $table, string $column = 'slug') => Rule::unique($table, $column)->ignore($currentId);
        $image = ['nullable', 'image', 'max:2048'];
        $welcomeImage = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $published = ['sometimes', 'boolean'];
        $order = ['required', 'integer', 'min:0'];
        $safeUrl = function (string $attribute, mixed $value, \Closure $fail): void {
            $scheme = parse_url((string) $value, PHP_URL_SCHEME);
            $isInternalPath = str_starts_with((string) $value, '/') && ! str_starts_with((string) $value, '//');
            $isWebUrl = in_array($scheme, ['http', 'https'], true) && filter_var($value, FILTER_VALIDATE_URL) !== false;

            if (! $isInternalPath && ! $isWebUrl) {
                $fail('Masukkan URL HTTP(S) atau path internal yang diawali dengan /.');
            }
        };

        return match ($module) {
            'hero-slides' => [
                'eyebrow' => ['nullable', 'string', 'max:255'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'image' => $image,
                'primary_cta_label' => ['nullable', 'string', 'max:255'],
                'primary_cta_url' => ['nullable', 'string', 'max:255', $safeUrl],
                'secondary_cta_label' => ['nullable', 'string', 'max:255'],
                'secondary_cta_url' => ['nullable', 'string', 'max:255', $safeUrl],
                'sort_order' => $order,
                'is_published' => $published,
            ],
            'pages' => [
                'page_key' => ['required', Rule::in(['welcome', 'vision-mission']), Rule::unique('pages', 'page_key')->ignore($currentId)],
                'title' => ['required', 'string', 'max:255'],
                'content' => ['required', 'array'],
                'content.heading' => [$pageKey === 'welcome' ? 'required' : 'nullable', 'string'],
                'content.body' => [$pageKey === 'welcome' ? 'required' : 'nullable', 'string'],
                'content.author' => ['nullable', 'string', 'max:255'],
                'content.position' => ['nullable', 'string', 'max:255'],
                'content.vision' => [$pageKey === 'vision-mission' ? 'required' : 'nullable', 'string'],
                'content.mission' => [$pageKey === 'vision-mission' ? 'required' : 'nullable', 'array', 'min:1'],
                'content.mission.*' => ['required', 'string'],
                'content.goals' => [$pageKey === 'vision-mission' ? 'required' : 'nullable', 'array', 'min:1'],
                'content.goals.*' => ['required', 'string'],
                'image' => $pageKey === 'welcome' ? $welcomeImage : ['prohibited'],
                'is_published' => $published,
            ],
            'study-programs' => [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', $unique('study_programs')],
                'degree' => ['required', 'string', 'max:20'],
                'faculty' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'accreditation' => ['nullable', 'string', 'max:50'],
                'image' => $image,
                'sort_order' => $order,
                'is_published' => $published,
            ],
            'facilities' => [
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', $unique('facilities')],
                'category' => ['required', 'string', 'max:100'],
                'description' => ['required', 'string'],
                'image' => $image,
                'location' => ['nullable', 'string', 'max:255'],
                'sort_order' => $order,
                'is_published' => $published,
            ],
            'posts' => [
                'title' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', $unique('posts')],
                'type' => ['required', Rule::in(['Berita', 'Pengumuman'])],
                'author_name' => ['required', 'string', 'max:255'],
                'excerpt' => ['required', 'string'],
                'body' => ['required', 'string'],
                'image' => $image,
                'published_at' => ['nullable', 'date'],
                'is_published' => $published,
            ],
            'testimonials' => [
                'quote' => ['required', 'string'],
                'author_name' => ['required', 'string', 'max:255'],
                'author_role' => ['required', 'string', 'max:255'],
                'image' => $image,
                'sort_order' => $order,
                'is_published' => $published,
            ],
            'site-links' => [
                'label' => ['required', 'string', 'max:255'],
                'url' => ['required', 'string', 'max:255', $safeUrl],
                'group_name' => ['required', 'string', 'max:100'],
                'sort_order' => $order,
                'is_published' => $published,
            ],
            'users' => [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($currentId)],
                'role' => ['required', Rule::in(['admin', 'editor'])],
                'password' => [$currentId ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            ],
            'teaching-materials' => [
                'title' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', $unique('teaching_materials')],
                'category' => ['required', 'string', 'max:50'],
                'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
                'author_name' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'file' => [$currentId ? 'nullable' : 'required', 'file', 'mimes:pdf,docx,pptx', 'max:10240'],
                'cover' => $image,
                'is_published' => $published,
            ],
            default => abort(404),
        };
    }

    private function module(): string
    {
        return (string) $this->route('module');
    }
}
