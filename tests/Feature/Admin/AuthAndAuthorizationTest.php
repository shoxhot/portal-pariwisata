<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_feature_tests_use_sqlite_in_memory(): void
    {
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_editor_can_manage_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.index', ['type' => 'berita']))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.index', ['type' => 'pengumuman']))->assertOk();
    }

    public function test_policies_limit_editor_to_posts_only(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('create', Post::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', TourPackage::class));

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', TourPackage::class));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'rahasia123',
        ]);

        $this->get(route('login'))->assertOk();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('portal.home'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'rahasia123',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'rahasia123',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_public_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Baru',
            'email' => 'baru@example.test',
            'password' => 'password',
        ])->assertNotFound();
    }
}
