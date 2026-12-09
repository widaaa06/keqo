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
    <div class="stage-copy">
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
      <div class="captcha-block">
        @if (filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key')))
          <div class="captcha-widget cf-turnstile"
                 data-sitekey="{{ config('services.turnstile.site_key') }}"
                 data-size="flexible"
                 data-callback="turnstileSuccess"
                 data-expired-callback="turnstileExpired"
                 data-error-callback="turnstileError"
                 style="opacity: 0; transition: opacity 0.3s;"
                 id="captcha-widget"></div>
          <p id="captcha-error" class="err captcha-error" role="alert" aria-live="polite">{{ $errors->first('cf-turnstile-response') }}</p>
        @else
          <p class="err captcha-error" role="alert">CAPTCHA belum dikonfigurasi. Hubungi administrator.</p>
        @endif
      </div>
      <button id="login-submit" class="btn pri" type="submit" disabled>Masuk</button>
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

  @if (filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key')))
    const loginSubmit = document.getElementById('login-submit');
    const captchaError = document.getElementById('captcha-error');

    window.turnstileSuccess = token => {
      loginSubmit.disabled = !token;
      captchaError.textContent = '';
    };

    window.turnstileExpired = () => {
      loginSubmit.disabled = true;
      captchaError.textContent = 'CAPTCHA kedaluwarsa. Silakan verifikasi ulang.';
      if (window.turnstile) {
        window.turnstile.reset();
      }
    };

    window.turnstileError = () => {
      loginSubmit.disabled = true;
      captchaError.textContent = 'CAPTCHA gagal dimuat. Periksa koneksi lalu coba lagi.';
      if (window.turnstile) {
        window.turnstile.reset();
      }
    };

    window.turnstileLoadError = () => {
      loginSubmit.disabled = true;
      captchaError.textContent = 'Gagal memuat CAPTCHA, coba lagi dalam beberapa detik.';
      // Coba muat ulang script Turnstile setelah 3 detik
      setTimeout(loadTurnstileScript, 3000);
    };

    // Fungsi untuk memuat script Turnstile
    function loadTurnstileScript() {
      const existingScript = document.querySelector('script[src*="turnstile/v0/api.js"]');
      if (existingScript) {
        existingScript.remove();
      }
      const newScript = document.createElement('script');
      newScript.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js';
      newScript.async = true;
      newScript.defer = true;
      newScript.onload = onTurnstileScriptLoad;
      newScript.onerror = onTurnstileScriptError;
      document.head.appendChild(newScript);
    }

    function onTurnstileScriptLoad() {
      // Wait for Turnstile API to be ready before enabling widget
      function waitForTurnstile(callback, maxAttempts = 50, interval = 150) {
        let attempts = 0;
        const check = () => {
          attempts++;
          if (window.turnstile || attempts >= maxAttempts) {
            callback();
          } else {
            setTimeout(check, interval);
          }
        };
        check();
      }

      // Fade in widget after Turnstile is initialized
      waitForTurnstile(() => {
        const widget = document.getElementById('captcha-widget');
        if (widget) {
          widget.style.opacity = '1';
        }
      });
    }

    // Fallback: jika script sudah dimuat sebelumnya atau callback tidak terpanggil, tampilkan widget
    setTimeout(() => {
      const widget = document.getElementById('captcha-widget');
      if (widget && widget.style.opacity === '0') {
        widget.style.opacity = '1';
      }
    }, 2000);

    function onTurnstileScriptError() {
      captchaError.textContent = 'Gagal memuat script CAPTCHA. Periksa koneksi internet.';
      loginSubmit.disabled = true;
    }

    // Load Turnstile script if not already loaded
    let script = document.getElementById('turnstile-script');
    if (!script) {
      script = document.createElement('script');
      script.id = 'turnstile-script';
      script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js';
      script.async = true;
      script.defer = true;
      script.onload = onTurnstileScriptLoad;
      script.onerror = onTurnstileScriptError;
      document.head.appendChild(script);
    }
  @endif
</script>
</body>
</html>