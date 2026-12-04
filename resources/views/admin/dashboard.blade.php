@extends('admin.layouts.app')
@section('title', 'Ringkasan')

@section('content')
<div class="head">
  <h2>KEQO punya <em>{{ $totalTemplates }} template</em> dan {{ $activeUsers }} pengguna aktif saat ini.</h2>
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
