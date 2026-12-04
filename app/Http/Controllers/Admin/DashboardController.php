<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Template;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());

        $perDay = ActivityLog::where('created_at', '>=', $days->first())
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');

        $week = $days->map(fn ($d) => [
            'label' => $d->translatedFormat('D'),
            'count' => (int) ($perDay[$d->toDateString()] ?? 0),
        ]);

        // jumlah template per jenis dokumen
        $mix = ['w' => ['Word', 0], 'x' => ['Excel', 0], 'p' => ['PowerPoint', 0], 'o' => ['Lainnya', 0]];
        foreach (Template::all(['id', 'category']) as $t) {
            $mix[$t->css][1]++;
        }

        return view('admin.dashboard', [
            'week' => $week,
            'weekTotal' => $week->sum('count'),
            'max' => max(1, $week->max('count')),
            'mix' => $mix,
            'totalTemplates' => Template::count(),
            'totalUsers' => User::pengguna()->count(),
            'activeUsers' => User::pengguna()->where(fn ($q) => $q->whereNull('status')->orWhere('status', 'Active'))->count(),
            'totalLogs' => ActivityLog::count(),
            'recent' => ActivityLog::with('actor')->latest()->take(6)->get(),
        ]);
    }
}
