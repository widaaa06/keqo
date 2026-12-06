<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_homepage_renders_the_landing_page_and_admin_login_link(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Tulis, hitung, dan presentasikan di satu tempat.')
            ->assertSee('Word')
            ->assertSee('Excel')
            ->assertSee('PowerPoint dan poster')
            ->assertSee('AI Generate')
            ->assertSee('Aktivitas sistem')
            ->assertSee(url('/login'), false);
    }
}
