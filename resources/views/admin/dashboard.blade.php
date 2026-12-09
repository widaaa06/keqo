@extends('admin.layouts.app')
@section('title', 'Ringkasan')

@section('content')
<div class="head">
  <h2>KEQO punya <em>{{ $totalTemplates }} template</em> dan {{ $activeUsers }} pengguna aktif saat ini.</h2>
  <form id="pdf-report-form" method="GET" action="{{ route('admin.laporan.pdf') }}">
    <button class="btn pri" type="submit" aria-busy="false">
      <svg class="pdf-download-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
        <path d="m7 10 5 5 5-5"></path>
        <path d="M12 15V3"></path>
      </svg>
      <svg class="pdf-loading-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" hidden>
        <path d="M12 2v4"></path>
        <path d="m16.2 7.8 2.8-2.8"></path>
        <path d="M18 12h4"></path>
        <path d="m16.2 16.2 2.8 2.8"></path>
        <path d="M12 18v4"></path>
        <path d="m4.9 19.1 2.9-2.9"></path>
        <path d="M2 12h4"></path>
        <path d="m4.9 4.9 2.9 2.9"></path>
      </svg>
      <span data-pdf-button-label>Unduh Laporan PDF</span>
    </button>
  </form>
</div>

<div class="stats">
  <div class="stat"><span>Total pengguna</span><strong>{{ $totalUsers }}</strong></div>
  <div class="stat"><span>Pengguna aktif</span><strong>{{ $activeUsers }}</strong></div>
  <div class="stat"><span>Template</span><strong>{{ $totalTemplates }}</strong></div>
</div>

<div class="grid">
  <div class="panel">
    <h3>Aktivitas sistem 7 hari terakhir</h3>
    <div class="bars">
      @foreach ($week as $d)
        <div style="height:{{ $d['count'] / $max * 100 }}%"><span>{{ $d['count'] }}</span></div>
      @endforeach
    </div>
    <div class="days">@foreach ($week as $d)<span>{{ $d['label'] }}</span>@endforeach</div>
    <p style="margin:14px 0 0;color:var(--mute)">{{ $weekTotal }} aktivitas pekan ini, {{ $totalLogs }} tercatat seluruhnya.</p>
  </div>

  <div class="panel">
    <h3>Template per jenis</h3>
    @if ($totalTemplates)
      <div class="mix">
        @foreach ($mix as $c => [$nama, $n])
          @if ($n)<div style="width:{{ $n / $totalTemplates * 100 }}%;background:var(--{{ $c }})">{{ $n }}</div>@endif
        @endforeach
      </div>
    @endif
    <div class="legend">
      @foreach ($mix as $c => [$nama, $n])
        <p><span><span class="dot" style="background:var(--{{ $c }})"></span>{{ $nama }}</span><strong>{{ $n }}</strong></p>
      @endforeach
    </div>
    <p style="margin:18px 0 0;color:var(--mute)">{{ $totalUsers }} akun pengguna terdaftar.</p>
  </div>

  <div class="panel" style="grid-column:1/-1">
    <h3>Baru saja terjadi</h3>
    <ul class="feed">
      @forelse ($recent as $l)
        <li><time>{{ $l->created_at->diffForHumans() }}</time>
          <span><strong>{{ $l->actor?->name ?? 'Sistem' }}</strong> {{ $l->aktivitas }}</span></li>
      @empty
        <li><span style="grid-column:1/-1;color:var(--mute)">Belum ada aktivitas tercatat. Aktivitas muncul di sini setelah ada yang login atau mengubah template.</span></li>
      @endforelse
    </ul>
    <p style="margin:12px 0 0"><a href="{{ route('admin.activity.index') }}" style="color:var(--ac);font-weight:600">Buka semua aktivitas</a></p>
  </div>
</div>
@endsection

@push('scripts')
<script>
const reportForm = document.getElementById('pdf-report-form');

if (reportForm) {
  const reportButton = reportForm.querySelector('button');
  const buttonLabel = reportForm.querySelector('[data-pdf-button-label]');
  const downloadIcon = reportForm.querySelector('.pdf-download-icon');
  const loadingIcon = reportForm.querySelector('.pdf-loading-icon');

  reportForm.addEventListener('submit', async event => {
    event.preventDefault();

    if (reportButton.disabled) {
      return;
    }

    reportButton.disabled = true;
    reportButton.setAttribute('aria-busy', 'true');
    buttonLabel.textContent = 'Membuat PDF...';
    downloadIcon.hidden = true;
    loadingIcon.hidden = false;
    loadingIcon.classList.add('pdf-spinner');

    try {
      const response = await fetch(reportForm.action, {
        headers: { Accept: 'application/pdf' },
        credentials: 'same-origin',
      });

      if (!response.ok || !response.headers.get('content-type')?.includes('application/pdf')) {
        throw new Error('Respons laporan PDF tidak valid.');
      }

      const blob = await response.blob();
      const disposition = response.headers.get('content-disposition') || '';
      const filenameMatch = disposition.match(/filename="?([^";]+)"?/i);
      const filename = filenameMatch ? filenameMatch[1] : 'Laporan-Keqo.pdf';
      const url = URL.createObjectURL(blob);
      const downloadLink = document.createElement('a');

      downloadLink.href = url;
      downloadLink.download = filename;
      document.body.append(downloadLink);
      downloadLink.click();
      downloadLink.remove();
      setTimeout(() => URL.revokeObjectURL(url), 1000);
    } catch (error) {
      console.error('Gagal mengunduh laporan PDF.', error);
      toast('Laporan PDF gagal dibuat. Silakan coba lagi.');
    } finally {
      reportButton.disabled = false;
      reportButton.setAttribute('aria-busy', 'false');
      buttonLabel.textContent = 'Unduh Laporan PDF';
      downloadIcon.hidden = false;
      loadingIcon.hidden = true;
      loadingIcon.classList.remove('pdf-spinner');
    }
  });
}
</script>
@endpush
