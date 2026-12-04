<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Template;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Process\Process;

class TemplateController extends Controller
{
    private const OFFICE_DOCUMENT_EXTENSIONS = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

    // Menampilkan daftar template (Read)
    public function index(Request $request)
    {
        $templates = Template::query()
            ->when($request->kategori, fn ($q, $k) => $q->where('category', $k))
            ->latest()->get();

        return view('admin.templates.index', [
            'templates' => $templates,
            'total' => Template::count(),
        ]);
    }

    // Menampilkan berkas template
    public function show(Template $template): Response
    {
        $disk = Storage::disk('public');

        abort_unless($template->file_path && $disk->exists($template->file_path), 404);

        $extension = strtolower(pathinfo($template->file_path, PATHINFO_EXTENSION));

        if (in_array($extension, self::OFFICE_DOCUMENT_EXTENSIONS, true)) {
            return $this->officeDocumentPreview($template, $disk);
        }

        return response()->file($disk->path($template->file_path), [
            'Content-Disposition' => 'inline; filename="'.basename($template->file_path).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function officeDocumentPreview(Template $template, FilesystemAdapter $disk): StreamedResponse
    {
        $temporaryDirectory = str_replace(
            ['/', '\\'],
            DIRECTORY_SEPARATOR,
            storage_path('framework/cache/template-previews/'.Str::uuid()),
        );

        if (! mkdir($temporaryDirectory, 0700, true) && ! is_dir($temporaryDirectory)) {
            throw new RuntimeException('Unable to create a temporary directory for the template preview.');
        }

        $profileDirectory = $temporaryDirectory.DIRECTORY_SEPARATOR.'profile';
        $extension = strtolower(pathinfo($template->file_path, PATHINFO_EXTENSION));
        $sourcePath = $temporaryDirectory.DIRECTORY_SEPARATOR.'source.'.$extension;
        $pdfPath = $temporaryDirectory.DIRECTORY_SEPARATOR.'source.pdf';
        $responseCreated = false;

        try {
            if (! mkdir($profileDirectory, 0700) && ! is_dir($profileDirectory)) {
                throw new RuntimeException('Unable to create a LibreOffice profile for the template preview.');
            }

            if (! copy($disk->path($template->file_path), $sourcePath)) {
                throw new RuntimeException('Unable to stage the template for preview conversion.');
            }

            $process = new Process([
                config('services.libreoffice.binary'),
                '-env:UserInstallation='.$this->fileUri($profileDirectory),
                '--headless',
                '--convert-to',
                'pdf',
                '--outdir',
                $temporaryDirectory,
                $this->fileUri($sourcePath),
            ]);
            $process->setTimeout(120);
            $process->mustRun();

            if (! is_file($pdfPath)) {
                throw new RuntimeException('LibreOffice did not create a PDF preview for the template.');
            }

            $stream = fopen($pdfPath, 'rb');

            if ($stream === false) {
                throw new RuntimeException('Unable to open the generated PDF preview.');
            }

            $filename = 'template-preview.pdf';
            $response = response()->stream(function () use ($stream, $temporaryDirectory): void {
                try {
                    if (fpassthru($stream) === false) {
                        throw new RuntimeException('Unable to stream the generated PDF preview.');
                    }
                } finally {
                    fclose($stream);
                    $this->removePreviewDirectory($temporaryDirectory);
                }
            }, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'"',
                'X-Content-Type-Options' => 'nosniff',
            ]);

            $responseCreated = true;

            return $response;
        } finally {
            if (! $responseCreated) {
                $this->removePreviewDirectory($temporaryDirectory);
            }
        }
    }

    private function fileUri(string $path): string
    {
        $segments = array_map('rawurlencode', explode('/', trim(str_replace('\\', '/', $path), '/')));

        if (preg_match('/^[A-Za-z]%3A$/', $segments[0]) === 1) {
            $segments[0] = substr($segments[0], 0, 1).':';
        }

        return 'file:///'.implode('/', $segments);
    }

    private function removePreviewDirectory(string $directory): void
    {
        if (File::isDirectory($directory) && ! File::deleteDirectory($directory)) {
            Log::warning('Failed to remove temporary template preview files.', [
                'directory' => $directory,
            ]);
        }
    }

    // FR-13.01 Menambahkan template
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['file_path'] = null;

        if ($request->hasFile('template_file')) {
            $path = $request->file('template_file')->store('templates', 'public');

            if ($path === false) {
                return back()->withInput()->withErrors(['template_file' => 'File gagal disimpan. Silakan coba kembali.']);
            }
            $data['file_path'] = $path;
        }

        $template = Template::create($data);
        ActivityLog::record('Template', 'menambahkan template '.$template->name);

        return redirect()->route('admin.templates.index')->with('success', 'Template baru berhasil ditambahkan.');
    }

    // FR-13.02 Mengubah template
    public function update(Request $request, Template $template)
    {
        $data = $this->validated($request);
        $data['file_path'] = $template->file_path;

        if ($request->hasFile('template_file')) {
            $new = $request->file('template_file')->store('templates', 'public');

            if ($new === false) {
                return back()->withInput()->withErrors(['template_file' => 'File gagal disimpan. Silakan coba kembali.']);
            }

            if ($template->file_path && Storage::disk('public')->exists($template->file_path)) {
                Storage::disk('public')->delete($template->file_path);
            }
            $data['file_path'] = $new;
        }

        $template->update($data);
        ActivityLog::record('Template', 'mengubah template '.$template->name);

        return redirect()->route('admin.templates.index')->with('success', 'Template berhasil diperbarui.');
    }

    // FR-13.03 Menghapus template
    public function destroy(Template $template)
    {
        if ($template->file_path && Storage::disk('public')->exists($template->file_path)) {
            Storage::disk('public')->delete($template->file_path);
        }

        $name = $template->name;
        $template->delete();
        ActivityLog::record('Template', 'menghapus template '.$name);

        return redirect()->route('admin.templates.index')->with('success', 'Template berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|min:3|max:255',
            'category' => ['required', 'string', 'max:100', Rule::in(Template::KATEGORI)],
            'description' => 'nullable|string',
            'template_file' => 'nullable|file|mimes:png,jpg,jpeg,gif,webp,zip,pdf,doc,docx,xls,xlsx,ppt,pptx,csv|max:10240',
        ], [
            'name.required' => 'Nama template wajib diisi.',
            'name.min' => 'Nama template minimal 3 karakter.',
            'category.in' => 'Pilih jenis dokumen yang tersedia.',
            'template_file.mimes' => 'Format berkas belum didukung.',
            'template_file.max' => 'Ukuran berkas maksimal 10 MB.',
        ]);
    }
}
