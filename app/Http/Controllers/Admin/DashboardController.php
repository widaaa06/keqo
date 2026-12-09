<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Template;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', $this->dashboardData());
    }

    public function pdf(): Response
    {
        $printedAt = now();
        $data = $this->dashboardData();
        $data['adminName'] = auth()->user()->name;
        $data['printedAt'] = $printedAt;
        $data['users'] = User::pengguna()
            ->orderBy('name')
            ->get(['name', 'email', 'status']);
        $data['templates'] = Template::query()
            ->oldest()
            ->get(['name', 'category', 'created_at']);
        $data['recent'] = ActivityLog::with('actor')->latest()->take(20)->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['defaultFont' => 'DejaVu Sans']);

        $pdf->render();
        $domPdf = $pdf->getDomPDF();
        $canvas = $domPdf->getCanvas();
        $font = $domPdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');

        $canvas->page_text(
            40,
            $canvas->get_height() - 22,
            'Halaman {PAGE_NUM} dari {PAGE_COUNT} - Dibuat otomatis oleh sistem Keqo',
            $font,
            8,
            [0.36, 0.39, 0.45],
        );

        return $pdf->download('Laporan-Keqo-'.$printedAt->format('Y-m-d').'.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardData(): array
    {
        $now = now();
        $days = collect(range(6, 0))->map(fn (int $i) => $now->copy()->subDays($i)->startOfDay());

        $perDay = ActivityLog::where('created_at', '>=', $days->first())
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');

        $week = $days->map(fn ($d) => [
            'label' => $d->translatedFormat('D'),
            'date' => $d->copy()->locale('id')->translatedFormat('l, d M Y'),
            'count' => (int) ($perDay[$d->toDateString()] ?? 0),
        ]);

        // jumlah template per jenis dokumen
        $mix = ['w' => ['Word', 0], 'x' => ['Excel', 0], 'p' => ['PowerPoint', 0], 'o' => ['Lainnya', 0]];
        foreach (Template::all(['id', 'category']) as $t) {
            $mix[$t->css][1]++;
        }

        return [
            'week' => $week,
            'weekTotal' => $week->sum('count'),
            'max' => max(1, $week->max('count')),
            'mix' => $mix,
            'totalTemplates' => Template::count(),
            'totalUsers' => User::pengguna()->count(),
            'activeUsers' => User::pengguna()->where(fn ($q) => $q->whereNull('status')->orWhere('status', 'Active'))->count(),
            'totalLogs' => ActivityLog::count(),
            'recent' => ActivityLog::with('actor')->latest()->take(6)->get(),
        ];
    }
}
