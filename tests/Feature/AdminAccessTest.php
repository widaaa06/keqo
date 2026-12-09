<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private const TURNSTILE_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_page_renders_an_accessible_password_visibility_toggle(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('id="password-toggle"', false)
            ->assertSee('aria-label="Tampilkan kata sandi"', false)
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('data-sitekey="test-site-key"', false)
            ->assertSee('data-size="flexible"', false)
            ->assertSee('id="login-submit" class="btn pri" type="submit" disabled', false)
            ->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js', false);
    }

    public function test_admin_can_login_and_logout(): void
    {
        User::factory()->create(['email' => 'a@keqo.id', 'password' => Hash::make('rahasia123'), 'role' => 'Administrator']);
        $this->fakeSuccessfulTurnstile();

        $this->post(route('login.submit'), $this->loginPayload('a@keqo.id', 'rahasia123'))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('activity_logs', ['jenis' => 'Login']);
        Http::assertSent(fn (Request $request): bool => $request->url() === self::TURNSTILE_URL
            && $request['secret'] === 'test-secret-key'
            && $request['response'] === 'valid-turnstile-token');

        $this->post(route('admin.logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_regular_user_cannot_login_as_admin(): void
    {
        User::factory()->create(['email' => 'u@keqo.id', 'password' => Hash::make('rahasia123'), 'role' => 'User']);
        $this->fakeSuccessfulTurnstile();

        $this->post(route('login.submit'), $this->loginPayload('u@keqo.id', 'rahasia123'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rejected_when_turnstile_token_is_missing(): void
    {
        $this->configureTurnstile();
        Http::preventStrayRequests();

        $this->post(route('login.submit'), ['email' => 'a@keqo.id', 'password' => 'rahasia123'])
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Selesaikan CAPTCHA sebelum masuk.',
            ]);

        $this->assertGuest();
    }

    public function test_login_fails_closed_when_turnstile_is_not_configured(): void
    {
        config([
            'services.turnstile.site_key' => null,
            'services.turnstile.secret_key' => null,
        ]);
        Http::preventStrayRequests();

        $this->post(route('login.submit'), ['email' => 'a@keqo.id', 'password' => 'rahasia123'])
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'CAPTCHA belum dikonfigurasi. Hubungi administrator.',
            ]);

        $this->assertGuest();
    }

    public function test_login_is_rejected_when_turnstile_token_is_invalid_or_expired(): void
    {
        User::factory()->create(['email' => 'a@keqo.id', 'password' => Hash::make('rahasia123'), 'role' => 'Administrator']);
        $this->configureTurnstile();
        Http::preventStrayRequests();
        Http::fake([
            self::TURNSTILE_URL => Http::response(['success' => false, 'error-codes' => ['timeout-or-duplicate']]),
        ]);

        $this->post(route('login.submit'), $this->loginPayload('a@keqo.id', 'rahasia123'))
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'CAPTCHA gagal atau kedaluwarsa. Silakan coba lagi.',
            ]);

        $this->assertGuest();
    }

    public function test_login_shows_a_retry_message_when_turnstile_is_unavailable(): void
    {
        $this->configureTurnstile();
        Http::preventStrayRequests();
        Http::fake([self::TURNSTILE_URL => Http::failedConnection()]);

        $this->post(route('login.submit'), $this->loginPayload('a@keqo.id', 'rahasia123'))
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Layanan CAPTCHA tidak tersedia. Coba lagi sebentar lagi.',
            ]);

        $this->assertGuest();
    }

    public function test_login_keeps_the_existing_invalid_credentials_message_after_captcha_passes(): void
    {
        $this->fakeSuccessfulTurnstile();

        $this->post(route('login.submit'), $this->loginPayload('a@keqo.id', 'salah'))
            ->assertSessionHasErrors([
                'email' => 'Email atau kata sandi tidak cocok. Periksa lalu coba lagi.',
            ]);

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

    private function configureTurnstile(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
    }

    private function fakeSuccessfulTurnstile(): void
    {
        $this->configureTurnstile();
        Http::preventStrayRequests();
        Http::fake([self::TURNSTILE_URL => Http::response(['success' => true])]);
    }

    /**
     * @return array{email: string, password: string, 'cf-turnstile-response': string}
     */
    private function loginPayload(string $email, string $password): array
    {
        return [
            'email' => $email,
            'password' => $password,
            'cf-turnstile-response' => 'valid-turnstile-token',
        ];
    }
}
