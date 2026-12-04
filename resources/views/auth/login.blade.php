<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Masuk · KEQO Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<section id="login">
  <div class="stage">
    <div class="logo">keqo<b>.</b>admin</div>
    <div>
      <h1>Rapikan ruang kerja semua pengguna.</h1>
      <p>Lihat data pengguna, kelola template, dan pantau aktivitas KEQO dari satu meja kerja.</p>
    </div>
    <div class="sheets" aria-hidden="true">
      <div class="sheet a"><i></i><i></i><i></i><i></i></div>
      <div class="sheet b"><i></i><i></i><i></i><i></i></div>
      <div class="sheet c"><i></i><i></i><i></i><i></i></div>
    </div>
  </div>
  <div class="formside">
    <form class="formbox" method="POST" action="{{ route('login.submit') }}" novalidate>
      @csrf
      <h2>Masuk sebagai admin</h2>
      <p class="hint">Gunakan akun admin yang diberikan pihak berwenang.</p>
      <label class="field"><span>Email</span>
        <input name="email" type="email" autocomplete="username" value="{{ old('email') }}" autofocus></label>
      <label class="field"><span>Kata sandi</span>
        <input name="password" type="password" autocomplete="current-password"></label>
      <p class="err" role="alert">{{ $errors->first('email') ?: $errors->first('password') }}</p>
      <button class="btn pri" type="submit">Masuk</button>
    </form>
  </div>
</section>
</body>
</html>
