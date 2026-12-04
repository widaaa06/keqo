@extends('admin.layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="head">
  <h2>{{ $total }} pengguna terdaftar di KEQO.</h2>
  <form class="tools" method="GET">
    <input name="search" type="search" value="{{ $search }}" placeholder="Cari nama atau email" aria-label="Cari pengguna">
    <select name="status" aria-label="Filter status" onchange="this.form.submit()">
      <option value="">Semua status</option>
      @foreach (['Active' => 'Aktif', 'Invited' => 'Diundang', 'Suspended' => 'Ditangguhkan'] as $v => $l)
        <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
      @endforeach
    </select>
    <button class="btn">Cari</button>
  </form>
</div>

<div class="tblw">
<table class="tbl">
  <thead><tr><th>Pengguna</th><th>Bergabung</th><th>Terakhir aktif</th><th>Status</th><th></th></tr></thead>
  <tbody>
  @forelse ($users as $u)
    <tr>
      <td><span class="av">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span><strong>{{ $u->name }}</strong><br>
          <small style="color:var(--mute);margin-left:42px">{{ $u->email }}</small></td>
      <td>{{ $u->created_at?->translatedFormat('j M Y') ?? 'Tidak diketahui' }}</td>
      <td>{{ $u->last_active_at ? $u->last_active_at->diffForHumans() : 'Belum pernah masuk' }}</td>
      <td><span class="tag {{ $u->status_css }}">{{ $u->status_label }}</span></td>
      <td><button class="btn sm" type="button" data-open="dlgUser"
            data-nama="{{ $u->name }}" data-email="{{ $u->email }}" data-peran="{{ $u->role ?: 'User' }}"
            data-tgl="{{ $u->created_at?->translatedFormat('j F Y') ?? 'Tidak diketahui' }}"
            data-aktif="{{ $u->last_active_at ? $u->last_active_at->translatedFormat('j F Y, H:i') : 'Belum pernah masuk' }}"
            data-status="{{ $u->status_label }}">Lihat detail</button></td>
    </tr>
  @empty
    <tr><td colspan="5" class="empty">Tidak ada pengguna yang cocok. Ubah kata kunci atau filter.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
{{ $users->links('vendor.pagination.keqo') }}

<dialog id="dlgUser">
  <h3 data-f="nama"></h3>
  <dl>
    <dt>Email</dt><dd data-f="email"></dd>
    <dt>Peran</dt><dd data-f="peran"></dd>
    <dt>Bergabung</dt><dd data-f="tgl"></dd>
    <dt>Terakhir aktif</dt><dd data-f="aktif"></dd>
    <dt>Status</dt><dd data-f="status"></dd>
  </dl>
  <div class="dact"><button class="btn pri" type="button" data-close>Tutup</button></div>
</dialog>
@endsection
