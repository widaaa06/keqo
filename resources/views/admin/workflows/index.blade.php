@extends('admin.layouts.app')

@section('title', 'Workflow Analytics')
@section('search_placeholder', 'Search pipelines, latency tags...')

@section('content')
<!-- Header & Export Action -->
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Workflow Execution & Pipeline Analytics</h2>
        <p class="text-sm text-gray-500">Latency profiling, throughput bottlenecks, and end-to-end execution reliability.</p>
    </div>
    <div>
        <button class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium px-4 py-2.5 rounded-xl text-xs transition shadow-xs flex items-center space-x-2">
            <span>📥 Export Analytics</span>
        </button>
    </div>
</div>

<!-- Stat Cards Grid (Real/Clean Starting from 0) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
        <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Execution Throughput</p>
        <div class="flex items-baseline justify-between">
            <h3 class="text-2xl font-bold text-gray-900">0 <span class="text-xs font-normal text-gray-500">ops/m</span></h3>
            <span class="text-[11px] text-gray-400 font-medium">No active stream</span>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
        <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Avg Pipeline Latency</p>
        <div class="flex items-baseline justify-between">
            <h3 class="text-2xl font-bold text-gray-900">0.0 <span class="text-xs font-normal text-gray-500">ms</span></h3>
            <span class="text-[11px] text-gray-400 font-medium">Idle state</span>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
        <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Success Reliability</p>
        <div class="flex items-baseline justify-between">
            <h3 class="text-2xl font-bold text-gray-900">100%</h3>
            <span class="text-[11px] text-emerald-600 font-medium">Optimal</span>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
        <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Failed Executions</p>
        <div class="flex items-baseline justify-between">
            <h3 class="text-2xl font-bold text-gray-900">0 <span class="text-xs font-normal text-gray-500">Errors</span></h3>
            <span class="text-[11px] text-emerald-600 font-medium">Zero failure</span>
        </div>
    </div>
</div>

<!-- Main Content Grid: Empty State / Clean Monitoring View -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Weekly Volume Section -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm lg:col-span-2 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-base font-bold text-gray-900">Weekly Execution Volume & Peak Load</h3>
            <span class="text-xs text-gray-400">Total 0 Operations</span>
        </div>
        <div class="h-64 flex flex-col items-center justify-center border-2 border-dashed border-gray-100 rounded-xl bg-gray-50/50">
            <span class="text-2xl mb-2">📊</span>
            <p class="text-xs font-medium text-gray-500">Belum ada data eksekusi workflow minggu ini.</p>
            <p class="text-[11px] text-gray-400 mt-1">Grafik akan terisi otomatis saat pipeline mulai berjalan.</p>
        </div>
    </div>

    <!-- Pipeline Latency by Stage -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
        <h3 class="text-base font-bold text-gray-900 mb-6">Pipeline Latency by Stage</h3>
        <div class="space-y-4 text-xs text-gray-500">
            <div>
                <div class="flex justify-between mb-1">
                    <span>1. Ingest & Validate</span>
                    <span class="font-semibold text-gray-700">0.0 ms (0%)</span>
                </div>
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-indigo-600 h-full w-0"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-1">
                    <span>2. Business Logic & Sync</span>
                    <span class="font-semibold text-gray-700">0.0 ms (0%)</span>
                </div>
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-indigo-600 h-full w-0"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between, mb-1">
                    <span>3. Ledger Signature</span>
                    <span class="font-semibold text-gray-700">0.0 ms (0%)</span>
                </div>
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-indigo-600 h-full w-0"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-1">
                    <span>4. Cold Vault Persist</span>
                    <span class="font-semibold text-gray-700">0.0 ms (0%)</span>
                </div>
                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-indigo-600 h-full w-0"></div>
                </div>
            </div>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-100 text-[11px] text-gray-400 text-center">
            Monitoring pipeline dalam keadaan siaga.
        </div>
    </div>
</div>
@endsection