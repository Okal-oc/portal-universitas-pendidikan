<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_portal_tables_and_expected_teaching_material_columns_exist(): void
    {
        foreach ([
            'users',
            'pages',
            'posts',
            'study_programs',
            'facilities',
            'hero_slides',
            'testimonials',
            'site_links',
            'teaching_materials',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }

        $this->assertTrue(Schema::hasColumns('teaching_materials', [
            'title',
            'slug',
            'category',
            'study_program_id',
            'author_name',
            'description',
            'file_path',
            'file_size',
            'file_type',
            'cover_path',
            'download_count',
            'is_published',
        ]));
        $this->assertTrue(Schema::hasColumn('users', 'role'));
    }

    public function test_teaching_material_belongs_to_program_and_program_has_many_materials(): void
    {
        $program = StudyProgram::factory()->create();
        $material = TeachingMaterial::factory()->for($program)->create();

        $this->assertTrue($material->studyProgram->is($program));
        $this->assertTrue($program->teachingMaterials->contains($material));

        $program->delete();
        $this->assertNull($material->fresh()->study_program_id);
    }

    public function test_factories_create_each_portal_content_model(): void
    {
        $this->assertInstanceOf(Page::class, Page::factory()->create());
        $this->assertInstanceOf(Post::class, Post::factory()->create());
        $this->assertInstanceOf(StudyProgram::class, StudyProgram::factory()->create());
        $this->assertInstanceOf(Facility::class, Facility::factory()->create());
        $this->assertInstanceOf(HeroSlide::class, HeroSlide::factory()->create());
        $this->assertInstanceOf(Testimonial::class, Testimonial::factory()->create());
        $this->assertInstanceOf(SiteLink::class, SiteLink::factory()->create());
        $this->assertInstanceOf(TeachingMaterial::class, TeachingMaterial::factory()->create());
    }

    public function test_user_factory_hashes_passwords_and_supports_roles(): void
    {
        $password = Str::random(40);
        $user = User::factory()->create([
            'role' => 'admin',
            'password' => $password,
        ]);

        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertSame('editor', User::factory()->create()->role);
    }

    public function test_database_seeder_creates_configured_admin_editor_and_portal_content_idempotently(): void
    {
        $adminPassword = Str::random(40);
        $editorPassword = Str::random(40);
        $adminEmail = fake()->unique()->safeEmail();
        $editorEmail = fake()->unique()->safeEmail();
        $disk = config('filesystems.default');

        config([
            'portal.admin.email' => $adminEmail,
            'portal.admin.password' => $adminPassword,
            'portal.editor.email' => $editorEmail,
            'portal.editor.password' => $editorPassword,
        ]);
        Storage::fake($disk);

        $seeder = new DatabaseSeeder;
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseHas('users', ['email' => $adminEmail, 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => $editorEmail, 'role' => 'editor']);
        $this->assertTrue(Hash::check($adminPassword, User::where('email', $adminEmail)->firstOrFail()->password));
        $this->assertTrue(Hash::check($editorPassword, User::where('email', $editorEmail)->firstOrFail()->password));
        $this->assertSame(2, User::count());
        $this->assertSame(2, Page::count());
        $this->assertSame(6, Post::count());
        $this->assertSame(6, StudyProgram::count());
        $this->assertSame(4, Facility::count());
        $this->assertSame(3, HeroSlide::count());
        $this->assertSame(3, Testimonial::count());
        $this->assertSame(4, SiteLink::count());
        $this->assertSame(12, TeachingMaterial::count());
        Storage::disk($disk)->assertExists('teaching-materials/contoh-perangkat-ajar.pdf');
    }
}
