<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminModuleController extends Controller
{
    /** @var array<string, class-string<Model>> */
    private const MODULES = [
        'pages' => Page::class,
        'posts' => Post::class,
        'study-programs' => StudyProgram::class,
        'facilities' => Facility::class,
        'hero-slides' => HeroSlide::class,
        'testimonials' => Testimonial::class,
        'site-links' => SiteLink::class,
        'teaching-materials' => TeachingMaterial::class,
        'users' => User::class,
    ];

    /** @var array<string, string> */
    private const LABELS = [
        'pages' => 'Halaman Profil',
        'posts' => 'Berita & Pengumuman',
        'study-programs' => 'Program Studi',
        'facilities' => 'Fasilitas',
        'hero-slides' => 'Hero Slider',
        'testimonials' => 'Testimoni',
        'site-links' => 'Tautan Situs',
        'teaching-materials' => 'Perangkat Ajar',
        'users' => 'Manajemen Pengguna',
    ];

    public function dashboard(Request $request): View
    {
        $modules = collect(self::MODULES)
            ->filter(fn (string $model): bool => Gate::allows('viewAny', $model))
            ->map(fn (string $model, string $key): array => [
                'key' => $key,
                'label' => self::LABELS[$key],
                'count' => $model::query()->count(),
            ])
            ->values();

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

    public function index(string $module): View
    {
        abort_unless(isset(self::MODULES[$module]), 404);

        $model = self::MODULES[$module];
        Gate::authorize('viewAny', $model);
        $records = $model::query()->latest()->paginate(15);

        return view('admin.modules.index', [
            'module' => $module,
            'label' => self::LABELS[$module],
            'records' => $records,
        ]);
    }
}
