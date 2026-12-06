<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_page_renders_an_accessible_password_visibility_toggle(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('id="password-toggle"', false)
            ->assertSee('aria-label="Tampilkan kata sandi"', false)
            ->assertSee('aria-pressed="false"', false);
    }

    public function test_admin_can_login_and_logout(): void
    {
        User::factory()->create(['email' => 'a@keqo.id', 'password' => Hash::make('rahasia123'), 'role' => 'Administrator']);

        $this->post(route('login.submit'), ['email' => 'a@keqo.id', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('activity_logs', ['jenis' => 'Login']);

        $this->post(route('admin.logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_regular_user_cannot_login_as_admin(): void
    {
        User::factory()->create(['email' => 'u@keqo.id', 'password' => Hash::make('rahasia123'), 'role' => 'User']);

        $this->post(route('login.submit'), ['email' => 'u@keqo.id', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'Administrator', 'status' => 'Active']));
        ActivityLog::record('Login', 'uji coba');

        foreach (['admin.dashboard', 'admin.users.index', 'admin.templates.index', 'admin.activity.index'] as $r) {
            $this->get(route($r))->assertOk();
        }
    }

    public function test_admin_users_page_renders_users_without_created_at(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'Administrator', 'status' => 'Active']));
        $user = User::factory()->create(['role' => 'User']);
        DB::table('users')->where('id', $user->id)->update(['created_at' => null]);

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSeeText('Tidak diketahui')
            ->assertSee('data-tgl="Tidak diketahui"', false);
    }
}
