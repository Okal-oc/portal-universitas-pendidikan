<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_search_update_and_delete_posts(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.posts.store'), [
            'title' => 'Berita Baru dari Kampus',
            'type' => 'Berita',
            'author_name' => 'Humas',
            'excerpt' => 'Ringkasan berita ini.',
            'body' => 'Isi lengkap berita ini.',
            'is_published' => true,
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->sole();
        $this->assertSame('berita-baru-dari-kampus', $post->slug);

        $this->get(route('admin.posts.index', ['q' => 'Kampus']))
            ->assertOk()
            ->assertSee('Berita Baru dari Kampus');

        $this->put(route('admin.posts.update', $post), [
            'title' => 'Berita Kampus Diperbarui',
            'slug' => 'berita-kampus-diperbarui',
            'type' => 'Pengumuman',
            'author_name' => 'Biro Akademik',
            'excerpt' => 'Ringkasan baru.',
            'body' => 'Konten baru.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'slug' => 'berita-kampus-diperbarui',
            'type' => 'Pengumuman',
        ]);

        $this->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_upload_rektor_photo_to_configured_disk_and_it_is_shown_on_home(): void
    {
        config(['filesystems.default' => 's3']);
        Storage::fake('s3');
        $page = Page::factory()->create([
            'page_key' => 'welcome',
            'title' => 'Sambutan Rektor',
            'content' => [
                'heading' => 'Sambutan untuk sivitas akademika.',
                'body' => 'Selamat datang di universitas.',
                'author' => 'Rektor Universitas',
                'position' => 'Rektor',
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('bg-gradient-to-br from-primary-container', false);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.pages.edit', $page))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="content[heading]"', false)
            ->assertSee('value="Sambutan untuk sivitas akademika."', false)
            ->assertSee('name="content[author]"', false)
            ->assertSee('name="image"', false);

        $this->put(route('admin.pages.update', $page), [
            'page_key' => 'welcome',
            'title' => 'Sambutan Rektor',
            'content' => [
                'heading' => 'Sambutan untuk sivitas akademika.',
                'body' => 'Selamat datang di universitas.',
                'author' => 'Rektor Universitas',
                'position' => 'Rektor',
            ],
            'image' => UploadedFile::fake()->image('rektor.jpg', 120, 160),
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.index'));

        $page->refresh();
        $this->assertNotNull($page->image_path);
        Storage::disk('s3')->assertExists($page->image_path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Foto Rektor Universitas')
            ->assertSee($page->image_path);
    }

    public function test_rektor_photo_upload_requires_an_allowed_image_type_and_maximum_two_megabytes(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        $page = Page::factory()->create([
            'page_key' => 'welcome',
            'content' => [
                'heading' => 'Sambutan.',
                'body' => 'Isi sambutan.',
                'author' => 'Rektor',
                'position' => 'Rektor',
            ],
        ]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $data = [
            'page_key' => 'welcome',
            'title' => 'Sambutan Rektor',
            'content' => [
                'heading' => 'Sambutan.',
                'body' => 'Isi sambutan.',
                'author' => 'Rektor',
                'position' => 'Rektor',
            ],
        ];

        $this->put(route('admin.pages.update', $page), [
            ...$data,
            'image' => UploadedFile::fake()->create('rektor.gif', 100, 'image/gif'),
        ])->assertSessionHasErrors('image');

        $this->put(route('admin.pages.update', $page), [
            ...$data,
            'image' => UploadedFile::fake()->image('rektor.jpg', 100, 100)->size(2049),
        ])->assertSessionHasErrors('image');
    }

    public function test_admin_can_manage_teaching_material_uploads_on_configured_disk(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $program = StudyProgram::factory()->create();

        $this->actingAs($admin)->post(route('admin.teaching-materials.store'), [
            'title' => 'Modul Pembelajaran Digital',
            'category' => 'Modul',
            'study_program_id' => $program->id,
            'author_name' => 'Dosen Pengampu',
            'description' => 'Deskripsi modul.',
            'file' => UploadedFile::fake()->create('modul.pdf', 128, 'application/pdf'),
            'cover' => UploadedFile::fake()->image('sampul.jpg', 120, 90),
            'is_published' => '1',
        ])->assertRedirect(route('admin.teaching-materials.index'));

        $material = TeachingMaterial::query()->sole();
        $this->assertSame('modul-pembelajaran-digital', $material->slug);
        $this->assertSame('PDF', $material->file_type);
        Storage::disk('public')->assertExists($material->file_path);
        Storage::disk('public')->assertExists($material->cover_path);
        $this->get(route('media.show', ['path' => $material->cover_path]))->assertOk();

        $this->get(route('materials.download', $material->slug))
            ->assertDownload('modul-pembelajaran-digital.pdf');
        $this->assertSame(1, $material->fresh()->download_count);
    }

    public function test_seeded_material_download_falls_back_to_bundled_pdf_and_increments_count(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        $seedPath = 'teaching-materials/contoh-perangkat-ajar.pdf';
        $material = TeachingMaterial::factory()->create([
            'title' => 'Perangkat Ajar Seeder',
            'slug' => 'perangkat-ajar-seeder',
            'file_path' => $seedPath,
            'file_type' => 'PDF',
            'download_count' => 0,
            'is_published' => true,
        ]);

        Storage::disk('public')->assertMissing($seedPath);

        $response = $this->get(route('materials.download', $material->slug))
            ->assertDownload('perangkat-ajar-seeder.pdf');

        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', (string) $response->headers->get('Content-Disposition'));

        $this->assertSame(1, $material->fresh()->download_count);
        $this->assertStringStartsWith('%PDF-', file_get_contents(public_path('samples/teaching-material.pdf')));
    }

    public function test_missing_uploaded_material_does_not_use_the_seeder_fallback(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        $material = TeachingMaterial::factory()->create([
            'file_path' => 'portal/teaching-materials/missing.pdf',
            'file_type' => 'PDF',
            'download_count' => 0,
            'is_published' => true,
        ]);

        $this->get(route('materials.download', $material->slug))->assertNotFound();
        $this->assertSame(0, $material->fresh()->download_count);
    }

    public function test_upload_validation_enforces_image_and_teaching_material_size_limits(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.posts.store'), [
            'title' => 'Berita dengan gambar besar',
            'type' => 'Berita',
            'author_name' => 'Humas',
            'excerpt' => 'Ringkasan.',
            'body' => 'Isi.',
            'image' => UploadedFile::fake()->image('terlalu-besar.jpg', 100, 100)->size(2049),
        ])->assertSessionHasErrors('image');

        $this->post(route('admin.teaching-materials.store'), [
            'title' => 'Materi dengan berkas besar',
            'category' => 'Modul',
            'author_name' => 'Dosen',
            'description' => 'Deskripsi.',
            'file' => UploadedFile::fake()->create('terlalu-besar.pdf', 10241, 'application/pdf'),
        ])->assertSessionHasErrors('file');
    }

    public function test_public_material_repository_renders_category_filters_and_applies_them(): void
    {
        $program = StudyProgram::factory()->create(['is_published' => true]);
        TeachingMaterial::factory()->for($program)->create([
            'title' => 'RPS yang dapat difilter',
            'slug' => 'rps-yang-dapat-difilter',
            'category' => 'RPS',
            'is_published' => true,
        ]);
        TeachingMaterial::factory()->for($program)->create([
            'title' => 'Modul yang tidak dipilih',
            'slug' => 'modul-yang-tidak-dipilih',
            'category' => 'Modul',
            'is_published' => true,
        ]);

        $this->get(route('materials.index'))
            ->assertOk()
            ->assertSee('RPS')
            ->assertSee('Modul');

        $this->get(route('materials.index', ['kategori' => 'RPS']))
            ->assertOk()
            ->assertSee('RPS yang dapat difilter')
            ->assertDontSee('Modul yang tidak dipilih');
    }

    public function test_public_images_use_bundled_assets_or_storage_urls_without_duplicate_prefixes(): void
    {
        config(['filesystems.default' => 's3']);
        $bundledPost = Post::factory()->create([
            'title' => 'Berita dengan gambar bawaan',
            'slug' => 'berita-gambar-bawaan',
            'image_path' => 'images/berita-simposium.jpg',
            'is_published' => true,
        ]);

        $this->get(route('news.show', $bundledPost->slug))
            ->assertOk()
            ->assertSee(asset('images/berita-simposium.jpg'));

        Storage::fake('s3');
        $uploadedPost = Post::factory()->create([
            'title' => 'Berita dengan sampul Storage',
            'slug' => 'berita-sampul-storage',
            'image_path' => 'portal/portal/posts/sampul.png',
            'is_published' => true,
        ]);

        $response = $this->get(route('news.show', $uploadedPost->slug))->assertOk();
        $response->assertSee('portal/posts/sampul.png');
        $response->assertDontSee('portal/portal/posts/sampul.png');

        $placeholderPost = Post::factory()->create([
            'title' => 'Berita tanpa sampul',
            'slug' => 'berita-tanpa-sampul',
            'image_path' => null,
            'is_published' => true,
        ]);

        $this->get(route('news.show', $placeholderPost->slug))
            ->assertOk()
            ->assertSee(asset('images/placeholder-campus.svg'));
    }

    public function test_public_news_and_program_pages_only_use_published_database_records(): void
    {
        Post::factory()->create([
            'title' => 'Berita Database Tayang',
            'slug' => 'berita-database-tayang',
            'is_published' => true,
            'published_at' => now(),
        ]);
        Post::factory()->create([
            'title' => 'Berita Database Draft',
            'slug' => 'berita-database-draft',
            'is_published' => false,
            'published_at' => now(),
        ]);
        StudyProgram::factory()->create([
            'name' => 'Program Database Aktif',
            'slug' => 'program-database-aktif',
            'is_published' => true,
        ]);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Berita Database Tayang')
            ->assertDontSee('Berita Database Draft');
        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('Program Database Aktif');
    }

    public function test_editor_is_forbidden_from_creating_admin_only_module_content(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'editor']))
            ->get(route('admin.facilities.create'))
            ->assertForbidden();

        $this->post(route('admin.facilities.store'), [])->assertForbidden();
    }
}
