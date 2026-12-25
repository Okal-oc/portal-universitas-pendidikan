<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PublicPortalController extends Controller
{
    public function home()
    {
        $slides = HeroSlide::query()->where('is_published', true)->orderBy('sort_order')->get()->map(fn (HeroSlide $slide): array => [
            'eyebrow' => $slide->eyebrow,
            'title' => $slide->title,
            'description' => $slide->description,
            'image' => $this->mediaUrl($slide->image_path),
            'primary_cta_label' => $slide->primary_cta_label,
            'primary_cta_url' => $slide->primary_cta_url,
            'secondary_cta_label' => $slide->secondary_cta_label,
            'secondary_cta_url' => $slide->secondary_cta_url,
        ]);
        $welcomePage = Page::query()->where('page_key', 'welcome')->where('is_published', true)->first();

        return view('public.home', [
            'slides' => $slides,
            'welcome' => $welcomePage?->content ?? [],
            'news' => Post::query()->where('is_published', true)->where('type', 'Berita')->latest('published_at')->limit(3)->get()->map(fn (Post $post): array => $this->postData($post)),
            'announcements' => Post::query()->where('is_published', true)->where('type', 'Pengumuman')->latest('published_at')->limit(3)->get()->map(fn (Post $post): array => $this->postData($post)),
            'programs' => StudyProgram::query()->where('is_published', true)->orderBy('sort_order')->limit(3)->get()->map(fn (StudyProgram $program): array => $this->programData($program)),
            'facilities' => Facility::query()->where('is_published', true)->orderBy('sort_order')->limit(2)->get()->map(fn (Facility $facility): array => $this->facilityData($facility)),
            'materials' => TeachingMaterial::query()->where('is_published', true)->with('studyProgram')->latest()->limit(3)->get()->map(fn (TeachingMaterial $material): array => $this->materialData($material)),
            'testimonials' => Testimonial::query()->where('is_published', true)->orderBy('sort_order')->get()->map(fn (Testimonial $testimonial): array => [
                'quote' => $testimonial->quote,
                'name' => $testimonial->author_name,
                'role' => $testimonial->author_role,
                'initials' => Str::of($testimonial->author_name)->explode(' ')->map(fn (string $part): string => Str::substr($part, 0, 1))->take(2)->implode(''),
                'avatar' => $this->mediaUrl($testimonial->avatar_path),
            ]),
        ]);
    }

    public function profile()
    {
        $page = Page::query()->where('page_key', 'vision-mission')->where('is_published', true)->first();
        $content = $page?->content ?? [];

        return view('public.profile', [
            'vision' => $content['vision'] ?? '',
            'mission' => $content['mission'] ?? [],
            'goals' => $content['goals'] ?? [],
        ]);
    }

    public function programs()
    {
        return view('public.programs.index', [
            'programs' => StudyProgram::query()->where('is_published', true)->orderBy('sort_order')->get()->map(fn (StudyProgram $program): array => $this->programData($program)),
        ]);
    }

    public function programDetail(string $slug)
    {
        $program = StudyProgram::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.programs.show', ['program' => $this->programData($program)]);
    }

    public function facilities()
    {
        return view('public.facilities', [
            'facilities' => Facility::query()->where('is_published', true)->orderBy('sort_order')->get()->map(fn (Facility $facility): array => $this->facilityData($facility)),
        ]);
    }

    public function news(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('jenis', 'Semua');
        $query = Post::query()->where('is_published', true);

        if (in_array($type, ['Berita', 'Pengumuman'], true)) {
            $query->where('type', $type);
        } else {
            $type = 'Semua';
        }

        if ($search !== '') {
            $query->where(fn (Builder $builder) => $builder
                ->whereLike('title', '%'.$search.'%')
                ->orWhereLike('excerpt', '%'.$search.'%')
                ->orWhereLike('body', '%'.$search.'%'));
        }

        $posts = $query->latest('published_at')->paginate(6)->withQueryString();
        $posts->through(fn (Post $post): array => $this->postData($post));

        return view('public.news.index', compact('posts', 'search', 'type'));
    }

    public function newsDetail(string $slug)
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $relatedPosts = Post::query()->where('is_published', true)->where('id', '!=', $post->id)->latest('published_at')->limit(3)->get()->map(fn (Post $related): array => $this->postData($related));

        return view('public.news.show', ['post' => $this->postData($post), 'relatedPosts' => $relatedPosts]);
    }

    public function materials(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');
        $programSlug = (string) $request->query('program_studi', 'Semua');
        $query = TeachingMaterial::query()->where('is_published', true)->with('studyProgram');
        $categories = TeachingMaterial::query()->where('is_published', true)->select('category')->distinct()->orderBy('category')->pluck('category');

        if ($search !== '') {
            $query->where(fn (Builder $builder) => $builder
                ->whereLike('title', '%'.$search.'%')
                ->orWhereLike('author_name', '%'.$search.'%')
                ->orWhereLike('description', '%'.$search.'%')
                ->orWhereHas('studyProgram', fn (Builder $programQuery) => $programQuery->whereLike('name', '%'.$search.'%')));
        }

        if ($category !== 'Semua' && $categories->contains($category)) {
            $query->where('category', $category);
        } else {
            $category = 'Semua';
        }

        $programs = StudyProgram::query()->where('is_published', true)->orderBy('name')->get();
        if ($programSlug !== 'Semua') {
            $selected = $programs->firstWhere('slug', $programSlug);
            if ($selected) {
                $query->where('study_program_id', $selected->id);
            } else {
                $programSlug = 'Semua';
            }
        }

        $resultCount = (clone $query)->count();
        $materials = $query->latest()->paginate(9)->withQueryString();
        $materials->through(fn (TeachingMaterial $material): array => $this->materialData($material));

        return view('public.materials.index', [
            'materials' => $materials,
            'search' => $search,
            'category' => $category,
            'selectedProgram' => $programSlug,
            'categories' => $categories,
            'programs' => $programs->map(fn (StudyProgram $program): array => $this->programData($program)),
            'resultCount' => $resultCount,
        ]);
    }

    public function materialDetail(string $slug)
    {
        $material = TeachingMaterial::query()->where('slug', $slug)->where('is_published', true)->with('studyProgram')->firstOrFail();
        $relatedQuery = TeachingMaterial::query()->where('is_published', true)->where('id', '!=', $material->id)->with('studyProgram');
        if ($material->study_program_id !== null) {
            $relatedQuery->where('study_program_id', $material->study_program_id);
        } else {
            $relatedQuery->whereNull('study_program_id');
        }
        $relatedMaterials = $relatedQuery->latest()->limit(3)->get()->map(fn (TeachingMaterial $related): array => $this->materialData($related));

        return view('public.materials.show', ['material' => $this->materialData($material), 'relatedMaterials' => $relatedMaterials]);
    }

    public function download(string $slug): StreamedResponse
    {
        $material = TeachingMaterial::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $diskName = (string) config('filesystems.default');
        $disk = Storage::disk($diskName);

        try {
            $fileExists = $disk->exists($material->file_path);
        } catch (Throwable) {
            $fileExists = false;
        }

        abort_unless($fileExists, 404);
        $material->increment('download_count');

        return $disk->download(
            $material->file_path,
            Str::slug($material->title).'.'.Str::lower($material->file_type),
        );
    }

    /** @return array<string, mixed> */
    private function postData(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'title' => $post->title,
            'type' => $post->type,
            'date' => $post->published_at?->translatedFormat('d F Y') ?? $post->created_at?->translatedFormat('d F Y'),
            'author' => $post->author_name,
            'excerpt' => $post->excerpt,
            'image' => $this->mediaUrl($post->image_path),
            'body' => array_values(array_filter(preg_split('/\\R{2,}/', $post->body) ?: [$post->body])),
        ];
    }

    /** @return array<string, mixed> */
    private function programData(StudyProgram $program): array
    {
        return [
            'slug' => $program->slug,
            'name' => $program->name,
            'degree' => $program->degree,
            'faculty' => $program->faculty,
            'description' => $program->description,
            'accreditation' => $program->accreditation,
            'image' => $this->mediaUrl($program->image_path),
        ];
    }

    /** @return array<string, mixed> */
    private function facilityData(Facility $facility): array
    {
        return [
            'slug' => $facility->slug,
            'name' => $facility->name,
            'category' => $facility->category,
            'description' => $facility->description,
            'image' => $this->mediaUrl($facility->image_path),
            'meta' => $facility->location,
        ];
    }

    /** @return array<string, mixed> */
    private function materialData(TeachingMaterial $material): array
    {
        $program = $material->studyProgram;

        return [
            'slug' => $material->slug,
            'title' => $material->title,
            'category' => $material->category,
            'program_slug' => $program?->slug,
            'program' => $program ? $program->degree.' '.$program->name : 'Umum',
            'program_name' => $program?->name ?? 'Umum',
            'course' => $material->category,
            'author' => $material->author_name,
            'size' => $this->humanFileSize($material->file_size),
            'file_type' => $material->file_type,
            'downloads' => number_format($material->download_count, 0, ',', '.'),
            'download_count' => $material->download_count,
            'updated_at' => $material->updated_at?->translatedFormat('d F Y'),
            'description' => $material->description,
            'faculty' => $program?->faculty ?? 'Universitas Pendidikan',
            'cover' => $this->mediaUrl($material->cover_path),
        ];
    }

    private function mediaUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        $diskName = (string) config('filesystems.default');
        $disk = Storage::disk($diskName);
        $driver = config('filesystems.disks.'.$diskName.'.driver');

        if ($driver !== 'local') {
            try {
                return $disk->url($path);
            } catch (Throwable) {
                return null;
            }
        }

        try {
            $fileExists = $disk->exists($path);
        } catch (Throwable) {
            $fileExists = false;
        }

        if (! $fileExists) {
            return Str::startsWith($path, 'portal/') ? null : asset($path);
        }

        return Str::startsWith($path, 'portal/') ? route('media.show', ['path' => $path]) : $disk->url($path);
    }

    private function humanFileSize(int $bytes): string
    {
        if ($bytes < 1_000_000) {
            return number_format($bytes / 1_000, 0, ',', '.').' KB';
        }

        return number_format($bytes / 1_000_000, 1, ',', '.').' MB';
    }
}
