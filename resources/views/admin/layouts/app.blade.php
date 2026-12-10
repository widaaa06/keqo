<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Ringkasan') · KEQO Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<section id="admin">
  <header class="bar">
    <div class="logo">keqo<b>.</b></div>
    <nav class="tabs" aria-label="Menu admin">
      @foreach ([
        'admin.dashboard' => ['Ringkasan', 'admin.dashboard'],
        'admin.users.index' => ['Pengguna', 'admin.users.*'],
        'admin.templates.index' => ['Template', 'admin.templates.*'],
        'admin.activity.index' => ['Aktivitas sistem', 'admin.activity.*'],
      ] as $route => [$label, $pattern])
        <a class="tab" href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>
    <div class="who">
      <div><strong>{{ auth()->user()->name }}</strong><br><small>{{ auth()->user()->email }}</small></div>
      <button class="btn sm" type="button" data-open="dlgLogout">Keluar</button>
    </div>
  </header>
  <main>@yield('content')</main>
</section>

<dialog id="dlgLogout">
  <h3>Keluar dari sesi?</h3>
  <p>Sesi admin akan diakhiri dan Anda kembali ke halaman login.</p>
  <form method="POST" action="{{ route('admin.logout') }}" class="dact">
    @csrf
    <button type="button" class="btn" data-close>Batal</button>
    <button class="btn pri">Keluar</button>
  </form>
</dialog>

<div id="toast" role="status" data-message="{{ session('success') }}"></div>
<script>
const toast = m => { const t = document.getElementById('toast'); t.textContent = m; t.classList.add('on');
  clearTimeout(toast.h); toast.h = setTimeout(() => t.classList.remove('on'), 2600); };
// isi dialog dari atribut data-* pada tombol pemicu
function fill(d, o) {
  for (const [k, v] of Object.entries(o.dataset)) {
    d.querySelectorAll('[data-f="' + k + '"]').forEach(el => {
      if (el.tagName === 'FORM') el.action = v;
      else if (el.matches('input:not([type=file]),select,textarea')) el.value = v;
      else el.textContent = v;
    });
  }
  const m = d.querySelector('[name=_method]');
  if (m) m.disabled = o.dataset.mode === 'create';
}
document.addEventListener('click', e => {
  const o = e.target.closest('[data-open]');
  if (o) { const d = document.getElementById(o.dataset.open); fill(d, o); d.showModal(); }
  if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
  if (e.target.tagName === 'DIALOG') e.target.close();
});
const initialMessage = document.getElementById('toast').dataset.message;
if (initialMessage) toast(initialMessage);
</script>
@stack('scripts')
</body>
</html>
