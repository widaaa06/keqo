<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class TemplateController extends Controller
{
    private const BROWSER_PREVIEW_EXTENSIONS = ['docx', 'xls', 'xlsx', 'pptx', 'csv'];

    private const FILE_MIME_TYPES = [
        'csv' => 'text/csv; charset=UTF-8',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'gif' => 'image/gif',
        'jpeg' => 'image/jpeg',
        'jpg' => 'image/jpeg',
        'pdf' => 'application/pdf',
        'png' => 'image/png',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'webp' => 'image/webp',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'zip' => 'application/zip',
    ];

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

    // Serves the original file so browser-side viewers can read it without conversion.
    public function show(Template $template): Response
    {
        $disk = Storage::disk('public');

        abort_unless($template->file_path && $disk->exists($template->file_path), 404);

        $extension = strtolower(pathinfo($template->file_path, PATHINFO_EXTENSION));

        return response()->file($disk->path($template->file_path), [
            'Content-Type' => self::FILE_MIME_TYPES[$extension] ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.basename($template->file_path).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function preview(Template $template): Response
    {
        $disk = Storage::disk('public');

        abort_unless($template->file_path && $disk->exists($template->file_path), 404);

        $extension = strtolower(pathinfo($template->file_path, PATHINFO_EXTENSION));

        if (in_array($extension, ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'webp'], true)) {
            return $this->show($template);
        }

        if (! in_array($extension, self::BROWSER_PREVIEW_EXTENSIONS, true)) {
            return response()->download($disk->path($template->file_path), basename($template->file_path));
        }

        return response()->view('admin.templates.preview', [
            'template' => $template,
            'extension' => $extension,
            'fileUrl' => route('admin.templates.show', $template),
        ]);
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
