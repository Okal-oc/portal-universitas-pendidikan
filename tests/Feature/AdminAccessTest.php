<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_and_public_registration_does_not_exist(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get('/register')->assertNotFound();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $password = Str::random(40);
        $user = User::factory()->create([
            'role' => 'admin',
            'password' => $password,
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => $password,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_repeated_failed_login_attempts_are_rate_limited(): void
    {
        Cache::flush();
        $user = User::factory()->create(['role' => 'admin']);
        $wrongPassword = Str::random(40);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => $wrongPassword,
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => $wrongPassword,
        ])->assertTooManyRequests();
    }

    public function test_editor_is_denied_user_management_with_forbidden_response(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_editor_can_open_posts_and_teaching_materials_but_not_core_modules(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get(route('admin.posts.index'))
            ->assertOk();
        $this->get(route('admin.teaching-materials.index'))->assertOk();

        foreach ([
            'admin.pages.index',
            'admin.study-programs.index',
            'admin.facilities.index',
            'admin.hero-slides.index',
            'admin.testimonials.index',
            'admin.site-links.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertForbidden();
        }

        $dashboard = $this->get(route('admin.dashboard'))->assertOk();
        $dashboard->assertSee('Berita &amp; Pengumuman', false);
        $dashboard->assertDontSee('Manajemen Pengguna');
    }

    public function test_admin_can_access_every_content_and_user_module(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);

        foreach ([
            'admin.users.index',
            'admin.pages.index',
            'admin.posts.index',
            'admin.study-programs.index',
            'admin.facilities.index',
            'admin.hero-slides.index',
            'admin.testimonials.index',
            'admin.site-links.index',
            'admin.teaching-materials.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_public_teaching_material_download_increments_download_count(): void
    {
        $diskName = 'public';
        config(['filesystems.default' => $diskName]);
        Storage::fake($diskName);

        $program = StudyProgram::factory()->create();
        $path = 'teaching-materials/feature-test.pdf';
        Storage::disk($diskName)->put($path, '%PDF-1.4 sample');
        $material = TeachingMaterial::factory()->for($program)->create([
            'file_path' => $path,
            'file_type' => 'PDF',
            'download_count' => 0,
            'is_published' => true,
        ]);

        $this->get(route('materials.download', $material->slug))
            ->assertDownload(Str::slug($material->title).'.pdf');

        $this->assertSame(1, $material->fresh()->download_count);
    }
}
