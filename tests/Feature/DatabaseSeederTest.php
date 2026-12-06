<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_sees_admin_keko_name_after_login(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login.submit'), [
            'email' => 'admin@keqo.id',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Admin Keko')
            ->assertSeeText('admin@keqo.id');
    }
}
