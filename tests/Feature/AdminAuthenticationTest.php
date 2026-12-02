<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_management_routes_redirect_guests_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.settings'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_authentication_pages_are_available_to_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('action="/admin/login"', false);

        $this->get(route('admin.register'))
            ->assertOk()
            ->assertSee('action="/admin/register"', false);
    }

    public function test_registration_requires_the_admin_key_and_creates_an_authenticated_user(): void
    {
        $key = 'test-admin-registration-key';
        config(['app.admin_register_key' => $key]);

        $this->post(route('admin.register.submit'), [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'admin_key' => $key,
        ])->assertRedirect(route('admin.dashboard'));

        $user = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_invalid_admin_key_does_not_create_an_account(): void
    {
        $this->from(route('admin.register'))
            ->post(route('admin.register.submit'), [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
                'admin_key' => 'incorrect-key',
            ])
            ->assertRedirect(route('admin.register'))
            ->assertSessionHasErrors('admin_key');

        $this->assertDatabaseMissing('users', ['email' => 'admin@example.com']);
    }

    public function test_login_and_logout_authenticate_and_end_the_session(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
