<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_sees_admin_keko_name_after_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $this->post(route('login.submit'), [
            'email' => 'admin@keqo.id',
            'password' => 'admin123',
            'cf-turnstile-response' => 'valid-turnstile-token',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Admin Keko')
            ->assertSeeText('admin@keqo.id');
    }
}
