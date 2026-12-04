<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkflowAnalyticsController extends Controller
{
    public function index()
    {
        // Data inisialisasi awal bernilai 0 / riil (clean state)
        $totalExecutions = 0;
        $avgLatency = 0.0;
        $successRate = 100;
        $failedCount = 0;

        return view('admin.workflows.index', compact(
            'totalExecutions', 
            'avgLatency', 
            'successRate', 
            'failedCount'
        ));
    }
}