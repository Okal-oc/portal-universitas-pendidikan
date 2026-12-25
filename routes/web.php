<?php

use App\Http\Controllers\Admin\AdminModuleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicMediaController;
use App\Http\Controllers\PublicPortalController;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/media/{path}', [PublicMediaController::class, 'show'])->where('path', '.*')->name('media.show');

Route::controller(PublicPortalController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'programs')->name('programs.index');
    Route::get('/program-studi/{slug}', 'programDetail')->name('programs.show');
    Route::get('/fasilitas', 'facilities')->name('facilities.index');
    Route::get('/berita', 'news')->name('news.index');
    Route::get('/berita/{slug}', 'newsDetail')->name('news.show');
    Route::get('/repositori-perangkat-ajar', 'materials')->name('materials.index');
    Route::get('/repositori-perangkat-ajar/{slug}/unduh', 'download')->name('materials.download');
    Route::get('/repositori-perangkat-ajar/{slug}', 'materialDetail')->name('materials.show');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {
    Route::get('/', [AdminModuleController::class, 'dashboard'])->name('dashboard');

    $modules = [
        'hero-slides', 'pages', 'study-programs', 'facilities', 'posts',
        'testimonials', 'site-links', 'users', 'teaching-materials',
    ];

    foreach ($modules as $module) {
        Route::get('/'.$module, [AdminModuleController::class, 'index'])
            ->defaults('module', $module)
            ->can('viewAny', match ($module) {
                'hero-slides' => HeroSlide::class,
                'pages' => Page::class,
                'study-programs' => StudyProgram::class,
                'facilities' => Facility::class,
                'posts' => Post::class,
                'testimonials' => Testimonial::class,
                'site-links' => SiteLink::class,
                'users' => User::class,
                'teaching-materials' => TeachingMaterial::class,
            })
            ->name($module.'.index');
        Route::get('/'.$module.'/create', [AdminModuleController::class, 'create'])
            ->defaults('module', $module)->name($module.'.create');
        Route::post('/'.$module, [AdminModuleController::class, 'store'])
            ->defaults('module', $module)->name($module.'.store');
        Route::get('/'.$module.'/{record}/edit', [AdminModuleController::class, 'edit'])
            ->defaults('module', $module)->name($module.'.edit');
        Route::put('/'.$module.'/{record}', [AdminModuleController::class, 'update'])
            ->defaults('module', $module)->name($module.'.update');
        Route::delete('/'.$module.'/{record}', [AdminModuleController::class, 'destroy'])
            ->defaults('module', $module)->name($module.'.destroy');
    }
});
