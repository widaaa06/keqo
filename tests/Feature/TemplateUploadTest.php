<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TemplateUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'Administrator', 'status' => 'Active']));
    }

    public function test_admin_can_upload_an_image_for_a_template(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.templates.store'), [
            'name' => 'Template Cover',
            'category' => 'Lainnya',
            'description' => 'Gambar template',
            'template_file' => UploadedFile::fake()->createWithContent(
                'cover.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/U3sAAAAASUVORK5CYII=', true),
            ),
        ]);

        $template = Template::firstOrFail();

        $response->assertRedirect(route('admin.templates.index'));
        $this->assertNotNull($template->file_path);
        Storage::disk('public')->assertExists($template->file_path);
    }

    public function test_admin_can_view_a_template_file_inline(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put(
            'templates/preview.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/U3sAAAAASUVORK5CYII=', true),
        );
        $template = Template::create([
            'name' => 'Template Preview',
            'category' => 'Lainnya',
            'file_path' => 'templates/preview.png',
        ]);

        $response = $this->get(route('admin.templates.show', $template));

        $response->assertOk();
        $response->assertHeaderContains('Content-Disposition', 'inline');
        $response->assertHeaderContains('Content-Disposition', 'preview.png');
        $response->assertHeader('Content-Type', 'image/png');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_admin_can_view_a_pdf_template_inline(): void
    {
        Storage::fake('public');
        $filePath = 'templates/preview.pdf';
        Storage::disk('public')->put($filePath, "%PDF-1.4\n");
        $template = Template::create([
            'name' => 'Template PDF',
            'category' => 'Lainnya',
            'file_path' => $filePath,
        ]);

        $response = $this->get(route('admin.templates.preview', $template));

        $response->assertOk();
        $response->assertHeaderContains('Content-Disposition', 'inline');
        $response->assertHeaderContains('Content-Disposition', 'preview.pdf');
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_admin_can_preview_a_docx_template_in_its_original_format(): void
    {
        Storage::fake('public');
        $filePath = 'templates/template-preview.docx';
        Storage::disk('public')->put(
            $filePath,
            file_get_contents(base_path('tests/Fixtures/template-preview.docx')),
        );
        $template = Template::create([
            'name' => 'Template Preview',
            'category' => 'Lainnya',
            'file_path' => $filePath,
        ]);

        $response = $this->get(route('admin.templates.preview', $template));

        $response->assertOk()
            ->assertSee('data-format="docx"', false)
            ->assertSee(route('admin.templates.show', $template), false);

        $this->get(route('admin.templates.show', $template))
            ->assertOk()
            ->assertHeader(
                'Content-Type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            )
            ->assertHeaderContains('Content-Disposition', 'inline');
    }

    public function test_admin_can_preview_a_pptx_template_in_its_original_format(): void
    {
        Storage::fake('public');
        $filePath = 'templates/presentation.pptx';
        Storage::disk('public')->put($filePath, 'original pptx contents');
        $template = Template::create([
            'name' => 'Template Presentasi',
            'category' => 'PowerPoint (.pptx)',
            'file_path' => $filePath,
        ]);

        $this->get(route('admin.templates.preview', $template))
            ->assertOk()
            ->assertSee('data-format="pptx"', false)
            ->assertSee(route('admin.templates.show', $template), false);
    }

    public function test_admin_can_preview_an_xlsx_template_in_its_original_format(): void
    {
        Storage::fake('public');
        $filePath = 'templates/spreadsheet.xlsx';
        Storage::disk('public')->put($filePath, 'original xlsx contents');
        $template = Template::create([
            'name' => 'Template Spreadsheet',
            'category' => 'Excel (.xlsx)',
            'file_path' => $filePath,
        ]);

        $this->get(route('admin.templates.preview', $template))
            ->assertOk()
            ->assertSee('data-format="xlsx"', false)
            ->assertSee(route('admin.templates.show', $template), false);
    }

    public function test_viewing_a_template_with_a_missing_file_returns_not_found(): void
    {
        Storage::fake('public');
        $template = Template::create([
            'name' => 'Template Without File',
            'category' => 'Lainnya',
            'file_path' => 'templates/missing.png',
        ]);

        $response = $this->get(route('admin.templates.show', $template));

        $response->assertNotFound();
    }

    public function test_admin_can_replace_a_template_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('templates/old.png', 'old image');
        $template = Template::create([
            'name' => 'Template Cover',
            'category' => 'Lainnya',
            'file_path' => 'templates/old.png',
        ]);

        $response = $this->put(route('admin.templates.update', $template), [
            'name' => $template->name,
            'category' => $template->category,
            'template_file' => UploadedFile::fake()->createWithContent(
                'new-cover.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/U3sAAAAASUVORK5CYII=', true),
            ),
        ]);

        $template->refresh();

        $response->assertRedirect(route('admin.templates.index'));
        $this->assertNotSame('templates/old.png', $template->file_path);
        Storage::disk('public')->assertMissing('templates/old.png');
        Storage::disk('public')->assertExists($template->file_path);
    }

    public function test_admin_can_delete_a_template_from_the_template_list(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('templates/to-delete.docx', 'template file');
        $template = Template::create([
            'name' => 'Template Hapus',
            'category' => 'Lainnya',
            'file_path' => 'templates/to-delete.docx',
        ]);

        $this->get(route('admin.templates.index'))
            ->assertOk()
            ->assertSee('data-mode="delete"', false);

        $this->delete(route('admin.templates.destroy', $template))
            ->assertRedirect(route('admin.templates.index'));

        $this->assertDatabaseMissing('templates', ['id' => $template->id]);
        Storage::disk('public')->assertMissing('templates/to-delete.docx');
    }

    public function test_admin_cannot_upload_an_unsupported_file_type(): void
    {
        Storage::fake('public');

        $response = $this->from(route('admin.templates.index'))->post(route('admin.templates.store'), [
            'name' => 'Invalid Template',
            'category' => 'Lainnya',
            'template_file' => UploadedFile::fake()->create('program.exe', 10, 'application/x-msdownload'),
        ]);

        $response->assertRedirect(route('admin.templates.index'));
        $response->assertSessionHasErrors('template_file');
        $this->assertDatabaseMissing('templates', ['name' => 'Invalid Template']);
    }
}
