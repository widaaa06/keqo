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
      <div class="field">
        <label for="login-password"><span>Kata sandi</span></label>
        <div class="password-input">
          <input id="login-password" name="password" type="password" autocomplete="current-password">
          <button id="password-toggle" class="password-toggle" type="button" aria-controls="login-password"
                  aria-label="Tampilkan kata sandi" aria-pressed="false">
            <svg class="password-eye-open" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            <svg class="password-eye-closed" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a8.959 8.959 0 013.682-.793c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21M3 3l18 18"></path>
            </svg>
          </button>
        </div>
      </div>
      <p class="err" role="alert">{{ $errors->first('email') ?: $errors->first('password') }}</p>
      <button class="btn pri" type="submit">Masuk</button>
    </form>
  </div>
</section>
<script>
  const passwordInput = document.getElementById('login-password');
  const passwordToggle = document.getElementById('password-toggle');

  passwordToggle.addEventListener('click', () => {
    const shouldShowPassword = passwordInput.type === 'password';

    passwordInput.type = shouldShowPassword ? 'text' : 'password';
    passwordToggle.setAttribute('aria-pressed', String(shouldShowPassword));
    passwordToggle.setAttribute(
      'aria-label',
      shouldShowPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
    );
  });
</script>
</body>
</html>
