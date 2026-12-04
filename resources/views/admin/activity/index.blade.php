@extends('admin.layouts.app')
@section('title', 'Aktivitas sistem')

@section('content')
<div class="head">
  <h2>Jejak aktivitas sistem, terbaru di atas.</h2>
  <form class="tools" method="GET">
    <input name="tanggal" type="date" value="{{ request('tanggal') }}" aria-label="Filter tanggal" onchange="this.form.submit()">
    <select name="jenis" aria-label="Filter jenis" onchange="this.form.submit()">
      <option value="">Semua jenis</option>
      @foreach ($jenis as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach
    </select>
    <a class="btn" href="{{ route('admin.activity.index') }}" style="text-decoration:none">Reset filter</a>
  </form>
</div>

<div class="tblw">
<table class="tbl">
  <thead><tr><th>Waktu</th><th>Pelaku</th><th>Jenis</th><th>Aktivitas</th></tr></thead>
  <tbody>
  @forelse ($logs as $l)
    <tr>
      <td>{{ $l->created_at->translatedFormat('j M, H:i') }}</td>
      <td>{{ $l->actor?->name ?? 'Sistem' }}</td>
      <td><span class="tag {{ \App\Models\ActivityLog::TAG[$l->jenis] ?? 'off' }}">{{ $l->jenis }}</span></td>
      <td>{{ $l->aktivitas }}</td>
    </tr>
  @empty
    <tr><td colspan="4" class="empty">Tidak ada aktivitas pada filter ini. Pilih tanggal atau jenis lain.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
{{ $logs->links('vendor.pagination.keqo') }}
@endsection
