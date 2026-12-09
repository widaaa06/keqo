<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_redirects_to_login(): void
    {
        $this->get(route('admin.laporan.pdf'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_download_the_report(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'User']));

        $this->get(route('admin.laporan.pdf'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_downloads_a_pdf_report_with_current_system_data(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 9)->setTime(15, 0));
        $admin = User::factory()->create(['role' => 'Administrator', 'status' => 'Active']);
        $user = User::factory()->create([
            'name' => 'Pengguna Laporan',
            'email' => 'pengguna-laporan@example.com',
            'role' => 'User',
            'status' => 'Active',
        ]);
        Template::create(['name' => 'Template Laporan', 'category' => 'Word (.docx)']);
        ActivityLog::record('Login', 'Pengguna masuk', $user->id);

        $response = $this->actingAs($admin)->get(route('admin.laporan.pdf'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'Laporan-Keqo-2026-12-09.pdf',
            $response->headers->get('content-disposition'),
        );
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_empty_report_sections_show_placeholder_text(): void
    {
        $this->view('admin.laporan.pdf', [
            'adminName' => 'Admin Keqo',
            'printedAt' => now(),
            'totalUsers' => 0,
            'activeUsers' => 0,
            'totalTemplates' => 0,
            'totalLogs' => 0,
            'week' => collect(),
            'weekTotal' => 0,
            'max' => 1,
            'mix' => [],
            'users' => collect(),
            'templates' => collect(),
            'recent' => collect(),
        ])->assertSeeText('Belum ada data');
    }
}
