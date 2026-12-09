<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keseluruhan Sistem Keqo</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 14mm 20mm;
        }

        body {
            color: #18202f;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9pt;
            line-height: 1.4;
        }

        h1, h2, p {
            margin: 0;
        }

        h1 {
            margin: 5px 0 8px;
            color: #18202f;
            font-size: 18pt;
        }

        h2 {
            margin: 18px 0 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #dde2ea;
            color: #312e81;
            font-size: 12pt;
        }

        .brand {
            color: #4f46e5;
            font-size: 16pt;
            font-weight: bold;
        }

        .muted {
            color: #697386;
            font-size: 8pt;
        }

        .summary,
        .data-table,
        .activity-chart {
            width: 100%;
            border-collapse: collapse;
        }

        .summary {
            margin-top: 10px;
            table-layout: fixed;
        }

        .summary td {
            width: 25%;
            padding: 9px;
            border: 1px solid #dde2ea;
            background: #f7f8fc;
        }

        .summary strong {
            display: block;
            margin-top: 3px;
            color: #4f46e5;
            font-size: 15pt;
        }

        .data-table th,
        .data-table td,
        .activity-chart td {
            padding: 6px 7px;
            border-bottom: 1px solid #e7eaf0;
            text-align: left;
            vertical-align: top;
        }

        .data-table th {
            background: #eef0ff;
            color: #312e81;
            font-size: 8pt;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .empty {
            color: #697386;
            text-align: center !important;
        }

        .chart-track {
            display: block;
            width: 100%;
            height: 8px;
            background: #eef0ff;
        }

        .chart-fill {
            display: block;
            height: 8px;
            background: #4f46e5;
        }

        .number {
            text-align: right !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="brand">keqo</div>
        <h1>Laporan Keseluruhan Sistem Keqo</h1>
        <p class="muted">Dicetak {{ $printedAt->copy()->locale('id')->translatedFormat('d F Y, H:i') }} oleh {{ $adminName }}</p>
    </header>

    <section>
        <h2>Ringkasan</h2>
        <table class="summary">
            <tbody>
                <tr>
                    <td>Total pengguna<strong>{{ $totalUsers }}</strong></td>
                    <td>Pengguna aktif<strong>{{ $activeUsers }}</strong></td>
                    <td>Jumlah template<strong>{{ $totalTemplates }}</strong></td>
                    <td>Total aktivitas<strong>{{ $totalLogs }}</strong></td>
                </tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Aktivitas sistem 7 hari terakhir</h2>
        @if ($weekTotal === 0)
            <p class="muted">Belum ada data aktivitas pada periode ini.</p>
        @endif
        <table class="activity-chart">
            <tbody>
                @foreach ($week as $day)
                    <tr>
                        <td>{{ $day['date'] }}</td>
                        <td>
                            <span class="chart-track">
                                <span class="chart-fill" style="width: {{ $day['count'] / $max * 100 }}%"></span>
                            </span>
                        </td>
                        <td class="number">{{ $day['count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section>
        <h2>Template per jenis</h2>
        <table class="data-table">
            <thead>
                <tr><th>Jenis</th><th class="number">Jumlah</th></tr>
            </thead>
            <tbody>
                @forelse ($mix as [$name, $count])
                    <tr><td>{{ $name }}</td><td class="number">{{ $count }}</td></tr>
                @empty
                    <tr><td class="empty" colspan="2">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        @if ($totalTemplates === 0)
            <p class="muted">Belum ada data template.</p>
        @endif
    </section>

    <section>
        <h2>Daftar pengguna</h2>
        <table class="data-table">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->status_label }}</td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="3">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2>Daftar template</h2>
        <table class="data-table">
            <thead>
                <tr><th>Nama</th><th>Jenis</th><th>Tanggal dibuat</th></tr>
            </thead>
            <tbody>
                @forelse ($templates as $template)
                    <tr>
                        <td>{{ $template->name }}</td>
                        <td>{{ $template->category }}</td>
                        <td>{{ $template->created_at?->copy()->locale('id')->translatedFormat('d M Y') ?? 'Tidak diketahui' }}</td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="3">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2>Aktivitas terbaru</h2>
        <table class="data-table">
            <thead>
                <tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @forelse ($recent as $log)
                    <tr>
                        <td>{{ $log->created_at?->copy()->locale('id')->translatedFormat('d M Y H:i') ?? 'Tidak diketahui' }}</td>
                        <td>{{ $log->actor?->name ?? 'Sistem' }}</td>
                        <td>{{ $log->jenis }}</td>
                        <td>{{ $log->aktivitas }}</td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</body>
</html>
