<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TourGallery;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_tour_package_with_gallery(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $response = $this->actingAs($admin)->post(route('admin.paket-wisata.store'), [
            'title' => 'Paket Wisata Uji Coba',
            'destination' => 'Banjarbaru',
            'duration_days' => 2,
            'price' => 1250000,
            'summary' => 'Ringkasan paket uji coba.',
            'description' => 'Deskripsi paket uji coba.',
            'cover_image' => UploadedFile::fake()->createWithContent('cover.png', $png),
            'cover_alt' => 'Sampul paket uji coba',
            'academic_companion' => 'Lab. Ekowisata',
            'is_published' => '1',
            'gallery_images' => [
                UploadedFile::fake()->createWithContent('galeri-1.png', $png),
                UploadedFile::fake()->createWithContent('galeri-2.png', $png),
            ],
            'gallery_captions' => ['Foto pertama', 'Foto kedua'],
        ]);

        $response->assertRedirect(route('admin.paket-wisata.index'));
        $response->assertSessionHasNoErrors();

        $package = TourPackage::where('title', 'Paket Wisata Uji Coba')->firstOrFail();

        $this->assertSame('paket-wisata-uji-coba', $package->slug);
        $this->assertTrue($package->is_published);
        $this->assertCount(2, $package->galleries);
        $this->assertSame('Foto pertama', $package->galleries->first()->caption);

        Storage::disk('public')->assertExists($package->cover_image);
        foreach ($package->galleries as $gallery) {
            Storage::disk('public')->assertExists($gallery->image);
        }
    }

    public function test_validation_rejects_tour_package_without_title(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.paket-wisata.store'), [
            'destination' => 'Banjarbaru',
            'duration_days' => 2,
            'price' => 1250000,
            'description' => 'Deskripsi tanpa judul.',
            'is_published' => '1',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertSame(0, TourPackage::count());
    }

    public function test_validation_rejects_invalid_image_upload(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.paket-wisata.store'), [
            'title' => 'Paket dengan Gambar Salah',
            'destination' => 'Banjarbaru',
            'duration_days' => 1,
            'price' => 500000,
            'description' => 'Deskripsi paket.',
            'is_published' => '1',
            'cover_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('cover_image');
        $this->assertSame(0, TourPackage::count());
    }

    public function test_unpublished_tour_package_returns_404(): void
    {
        $draft = TourPackage::factory()->unpublished()->create([
            'title' => 'Paket Rahasia Belum Terbit',
        ]);

        $this->get(route('portal.paket.show', $draft->slug))->assertNotFound();
        $this->get(route('portal.paket.index'))->assertOk()->assertDontSee('Paket Rahasia Belum Terbit');
    }

    public function test_published_tour_package_is_visible_on_public_pages(): void
    {
        $package = TourPackage::factory()->published()->create([
            'title' => 'Paket Wisata Terbit',
        ]);

        $this->get(route('portal.paket.show', $package->slug))
            ->assertOk()
            ->assertSee('Paket Wisata Terbit');

        $this->get(route('portal.paket.index'))
            ->assertOk()
            ->assertSee('Paket Wisata Terbit');
    }

    public function test_duplicate_tour_package_titles_get_unique_slugs(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Paket Judul Sama',
            'destination' => 'Banjarbaru',
            'duration_days' => 1,
            'price' => 500000,
            'description' => 'Deskripsi paket.',
            'is_published' => '1',
        ];

        $this->actingAs($admin)->post(route('admin.paket-wisata.store'), $payload)->assertSessionHasNoErrors();
        $this->actingAs($admin)->post(route('admin.paket-wisata.store'), $payload)->assertSessionHasNoErrors();

        $slugs = TourPackage::where('title', 'Paket Judul Sama')->orderBy('id')->pluck('slug')->all();

        $this->assertCount(2, $slugs);
        $this->assertSame('paket-judul-sama', $slugs[0]);
        $this->assertSame('paket-judul-sama-2', $slugs[1]);
    }

    public function test_editor_gets_403_on_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.paket-wisata.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.program-studi.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.fasilitas.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.hero-slides.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.sambutan.edit'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.paket-wisata.store'), [
            'title' => 'Tidak Boleh',
            'destination' => 'Banjarbaru',
            'duration_days' => 1,
            'price' => 100000,
            'description' => 'Tidak boleh dibuat editor.',
        ])->assertForbidden();
    }

    public function test_deleting_tour_package_deletes_galleries_and_files(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $package = TourPackage::factory()->create([
            'cover_image' => 'tour-packages/cover.png',
        ]);
        $gallery = TourGallery::factory()->create([
            'tour_package_id' => $package->id,
            'image' => 'tour-galleries/foto.png',
        ]);

        Storage::disk('public')->put($package->cover_image, 'cover');
        Storage::disk('public')->put($gallery->image, 'foto');

        $this->actingAs($admin)
            ->delete(route('admin.paket-wisata.destroy', $package))
            ->assertRedirect(route('admin.paket-wisata.index'));

        $this->assertDatabaseMissing('tour_packages', ['id' => $package->id]);
        $this->assertDatabaseMissing('tour_galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing($package->cover_image);
        Storage::disk('public')->assertMissing($gallery->image);
    }

    public function test_admin_can_create_update_and_delete_user(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'editor.baru@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $user->role);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.baru@example.test',
            'role' => User::ROLE_ADMIN,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame(User::ROLE_ADMIN, $user->fresh()->role);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_public_pages_render_database_content(): void
    {
        $post = Post::factory()->berita()->published()->create([
            'title' => 'Berita Dari Database',
            'slug' => 'berita-dari-database',
        ]);
        $draft = Post::factory()->berita()->draft()->create([
            'title' => 'Berita Draf Tersembunyi',
        ]);
        $program = StudyProgram::factory()->create(['name' => 'Program Uji Database']);
        $facility = Facility::factory()->create(['name' => 'Fasilitas Uji Database']);
        $page = Page::factory()->visiMisi()->create([
            'body' => 'Pengantar visi misi dari database.',
            'meta' => [
                'eyebrow' => 'Arah Kampus',
                'intro' => 'Pengantar visi misi dari database.',
                'vision' => 'Visi dari database.',
                'missions' => ['Misi pertama dari database.'],
            ],
        ]);

        $this->get(route('portal.home'))->assertOk()->assertSee('Berita Dari Database');
        $this->get(route('portal.berita.index'))->assertOk()->assertSee('Berita Dari Database');
        $this->get(route('portal.berita.show', $post->slug))->assertOk()->assertSee('Berita Dari Database');
        $this->get(route('portal.berita.show', $draft->slug))->assertNotFound();
        $this->get(route('portal.program-studi'))->assertOk()->assertSee('Program Uji Database');
        $this->get(route('portal.fasilitas'))->assertOk()->assertSee('Fasilitas Uji Database');
        $this->get(route('portal.visi-misi'))->assertOk()->assertSee('Visi dari database.');
        $this->assertNotNull($page->fresh());
    }

    public function test_public_berita_search_uses_database_query(): void
    {
        Post::factory()->berita()->published()->create(['title' => 'Berita Tentang Loksado']);
        Post::factory()->berita()->published()->create(['title' => 'Berita Tentang Banjarmasin']);

        $this->get(route('portal.berita.index', ['q' => 'Loksado']))
            ->assertOk()
            ->assertSee('Berita Tentang Loksado')
            ->assertDontSee('Berita Tentang Banjarmasin');
    }

    public function test_admin_can_manage_other_content_modules(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.program-studi.store'), [
            'name' => 'D4 Usaha Perjalanan Wisata',
            'level' => 'D4',
            'description' => 'Program studi uji coba.',
        ])->assertRedirect(route('admin.program-studi.index'));

        $this->actingAs($admin)->post(route('admin.fasilitas.store'), [
            'name' => 'Laboratorium Uji',
            'description' => 'Fasilitas uji coba.',
        ])->assertRedirect(route('admin.fasilitas.index'));

        $this->actingAs($admin)->put(route('admin.sambutan.update'), [
            'title' => 'Sambutan Direktur',
            'eyebrow' => 'Sambutan',
            'quote' => 'Kutipan uji coba.',
            'body' => 'Isi sambutan uji coba.',
            'person_name' => 'Direktur Uji',
            'person_role' => 'Direktur',
        ])->assertRedirect(route('admin.sambutan.edit'));

        $this->actingAs($admin)->put(route('admin.visi-misi.update'), [
            'title' => 'Visi & Misi',
            'eyebrow' => 'Arah',
            'intro' => 'Pengantar uji coba.',
            'vision' => 'Visi uji coba.',
            'missions' => "Misi satu.\nMisi dua.",
        ])->assertRedirect(route('admin.visi-misi.edit'));

        $this->assertDatabaseHas('study_programs', ['name' => 'D4 Usaha Perjalanan Wisata']);
        $this->assertDatabaseHas('facilities', ['name' => 'Laboratorium Uji']);
        $this->assertSame('Isi sambutan uji coba.', Page::where('key', Page::KEY_SAMBUTAN)->value('body'));
        $this->assertSame(['Misi satu.', 'Misi dua.'], Page::where('key', Page::KEY_VISI_MISI)->first()->meta['missions']);
    }

    public function test_admin_can_open_all_admin_management_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->berita()->create();
        $announcement = Post::factory()->pengumuman()->create();
        $slide = HeroSlide::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $package = TourPackage::factory()->create();
        $gallery = TourGallery::factory()->create(['tour_package_id' => $package->id]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.berita.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.berita.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.berita.edit', $post))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengumuman.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengumuman.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengumuman.edit', $announcement))->assertOk();
        $this->actingAs($admin)->get(route('admin.hero-slides.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.hero-slides.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.hero-slides.edit', $slide))->assertOk();
        $this->actingAs($admin)->get(route('admin.sambutan.edit'))->assertOk();
        $this->actingAs($admin)->get(route('admin.visi-misi.edit'))->assertOk();
        $this->actingAs($admin)->get(route('admin.program-studi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.program-studi.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.program-studi.edit', $program))->assertOk();
        $this->actingAs($admin)->get(route('admin.fasilitas.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.fasilitas.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.fasilitas.edit', $facility))->assertOk();
        $this->actingAs($admin)->get(route('admin.paket-wisata.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.paket-wisata.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.paket-wisata.edit', $package))->assertOk()->assertSee($gallery->caption);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $admin))->assertOk();
    }

    public function test_editor_can_create_berita_and_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.berita.store'), [
            'title' => 'Berita Baru Editor',
            'body' => 'Isi berita baru.',
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.berita.index'));

        $this->actingAs($editor)->post(route('admin.pengumuman.store'), [
            'title' => 'Pengumuman Baru Editor',
            'body' => 'Isi pengumuman baru.',
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseHas('posts', ['title' => 'Berita Baru Editor', 'type' => Post::TYPE_BERITA]);
        $this->assertDatabaseHas('posts', ['title' => 'Pengumuman Baru Editor', 'type' => Post::TYPE_PENGUMUMAN]);
    }

    public function test_search_is_case_insensitive_and_published_scope_uses_boolean(): void
    {
        Post::factory()->berita()->published()->create(['title' => 'Ekspedisi Meratus']);
        Post::factory()->berita()->published()->create(['title' => 'Kegiatan Kampus']);

        $this->get(route('portal.berita.index', ['q' => 'meratus']))
            ->assertOk()
            ->assertSee('Ekspedisi Meratus')
            ->assertDontSee('Kegiatan Kampus');

        $published = TourPackage::factory()->published()->create();
        $draft = TourPackage::factory()->unpublished()->create();

        $this->assertSame([$published->id], TourPackage::published()->pluck('id')->all());
        $this->assertTrue($published->fresh()->is_published);
        $this->assertFalse($draft->fresh()->is_published);
    }

    public function test_postgresql_query_builder_compiles_where_like_to_ilike(): void
    {
        $query = DB::connection('pgsql')->table('tour_packages')->whereLike('title', '%loksado%');

        $this->assertStringContainsString('ilike', strtolower($query->toSql()));
        $this->assertSame(['%loksado%'], $query->getBindings());
    }

    public function test_feature_tests_use_sqlite_in_memory(): void
    {
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
    }
}
