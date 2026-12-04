<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

/** FR-14: memantau aktivitas sistem, dengan filter tanggal dan jenis. */
class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('actor')
            ->when($request->jenis, fn ($q, $j) => $q->where('jenis', $j))
            ->when($request->tanggal, fn ($q, $d) => $q->whereDate('created_at', $d))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.activity.index', [
            'logs' => $logs,
            'jenis' => ActivityLog::select('jenis')->distinct()->orderBy('jenis')->pluck('jenis'),
        ]);
    }
}
