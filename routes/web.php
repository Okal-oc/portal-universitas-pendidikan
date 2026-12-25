<?php

use App\Http\Controllers\Admin\AdminModuleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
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

    Route::get('/users', [AdminModuleController::class, 'index'])
        ->defaults('module', 'users')
        ->can('viewAny', User::class)
        ->name('users.index');
    Route::get('/pages', [AdminModuleController::class, 'index'])
        ->defaults('module', 'pages')
        ->can('viewAny', Page::class)
        ->name('pages.index');
    Route::get('/posts', [AdminModuleController::class, 'index'])
        ->defaults('module', 'posts')
        ->can('viewAny', Post::class)
        ->name('posts.index');
    Route::get('/study-programs', [AdminModuleController::class, 'index'])
        ->defaults('module', 'study-programs')
        ->can('viewAny', StudyProgram::class)
        ->name('study-programs.index');
    Route::get('/facilities', [AdminModuleController::class, 'index'])
        ->defaults('module', 'facilities')
        ->can('viewAny', Facility::class)
        ->name('facilities.index');
    Route::get('/hero-slides', [AdminModuleController::class, 'index'])
        ->defaults('module', 'hero-slides')
        ->can('viewAny', HeroSlide::class)
        ->name('hero-slides.index');
    Route::get('/testimonials', [AdminModuleController::class, 'index'])
        ->defaults('module', 'testimonials')
        ->can('viewAny', Testimonial::class)
        ->name('testimonials.index');
    Route::get('/site-links', [AdminModuleController::class, 'index'])
        ->defaults('module', 'site-links')
        ->can('viewAny', SiteLink::class)
        ->name('site-links.index');
    Route::get('/teaching-materials', [AdminModuleController::class, 'index'])
        ->defaults('module', 'teaching-materials')
        ->can('viewAny', TeachingMaterial::class)
        ->name('teaching-materials.index');
});
