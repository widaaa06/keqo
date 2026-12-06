<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="KEQO menyatukan workspace dokumen, AI, dan kolaborasi untuk hasil kerja yang lebih baik.">
    <title>KEQO — Tulis, hitung, dan presentasikan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .document-stack {
            position: absolute;
            right: -120px;
            bottom: -250px;
            width: 440px;
            height: 430px;
            pointer-events: none;
        }

        .document-stack__card {
            position: absolute;
            bottom: 30px;
            width: min(230px, 62vw);
            height: 292px;
            padding: 22px;
            border: 1px solid rgb(255 255 255 / 18%);
            border-radius: 16px;
            box-shadow: 0 24px 50px rgb(0 0 0 / 28%);
            animation: document-appear 700ms cubic-bezier(.2, .75, .25, 1) both;
        }

        .document-stack__word {
            left: 0;
            background: #3975d6;
            transform: rotate(-9deg);
            animation-delay: 80ms;
        }

        .document-stack__excel {
            left: 100px;
            bottom: 78px;
            background: #14866a;
            transform: rotate(-1deg);
            animation-delay: 180ms;
        }

        .document-stack__powerpoint {
            left: 200px;
            bottom: 126px;
            background: #d66b32;
            transform: rotate(8deg);
            animation-delay: 280ms;
        }

        @@keyframes document-appear {
            from {
                opacity: 0;
                translate: 0 24px;
            }

            to {
                opacity: 1;
                translate: 0 0;
            }
        }

        @@media (min-width: 1024px) {
            .document-stack {
                right: -12px;
                bottom: -110px;
                width: 440px;
            }
        }

        @@media (prefers-reduced-motion: reduce) {
            .document-stack__card {
                animation: none;
            }
        }
    </style>
</head>
<body class="bg-white font-sans antialiased text-slate-900" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <section id="beranda" class="relative isolate min-h-[760px] overflow-hidden bg-[#161a2e] text-white lg:min-h-[650px]">
        <div class="pointer-events-none absolute -right-36 -top-48 h-[440px] w-[440px] rounded-full border-[64px] border-white/[0.04]"></div>
        <header class="relative z-20 mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-8 gap-y-4 px-6 py-6 sm:px-8 lg:px-12">
            <a href="{{ url('/') }}" class="text-xl font-extrabold tracking-[-0.06em] text-white sm:text-2xl" aria-label="KEQO Admin, beranda">
                keqo<span class="text-[#8b83ff]">.</span>admin
            </a>
            <nav aria-label="Navigasi utama" class="order-3 flex w-full flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-slate-300 sm:order-none sm:w-auto">
                <a href="#workspace" class="hover:text-white">Workspace</a>
                <a href="#fitur" class="hover:text-white">Fitur</a>
                <a href="#admin" class="hover:text-white">Admin</a>
            </nav>
            <a href="{{ url('/login') }}" class="rounded-lg bg-[#4f46e5] px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Masuk</a>
        </header>

        <main class="relative mx-auto flex min-h-[680px] max-w-7xl items-start px-6 pb-12 pt-14 sm:px-8 lg:min-h-[570px] lg:items-center lg:py-12 lg:px-12">
            <div class="relative z-10 max-w-2xl lg:max-w-xl lg:pb-10">
                <p class="mb-5 text-xs font-bold uppercase tracking-[0.2em] text-indigo-300">Knowledge &amp; Efficiency for Quality Output</p>
                <h1 class="max-w-[15ch] text-4xl font-extrabold leading-[1.13] tracking-[-0.055em] sm:text-5xl lg:text-6xl">
                    Tulis, hitung, dan presentasikan di satu tempat.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-7 text-slate-300 sm:text-lg sm:leading-8">
                    Buat dokumen, olah data, dan siapkan presentasi dengan AI serta alat kolaborasi dalam satu workspace.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ url('/login') }}" class="rounded-lg bg-[#4f46e5] px-6 py-3 text-sm font-bold text-white hover:bg-indigo-500">Masuk</a>
                    <a href="#fitur" class="rounded-lg border border-white/25 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">Lihat fitur</a>
                </div>
                <p class="mt-5 text-xs leading-5 text-slate-400 sm:text-sm">Masuk dengan akun admin yang diberikan pihak berwenang.</p>
            </div>

            <div class="document-stack" aria-hidden="true">
                <div class="document-stack__card document-stack__word">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white/20 text-sm font-extrabold">W</span>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-white/90">Word</span>
                    </div>
                    <div class="mt-10 h-3 w-4/5 rounded-full bg-white/80"></div>
                    <div class="mt-5 h-2 w-full rounded-full bg-white/50"></div>
                    <div class="mt-3 h-2 w-11/12 rounded-full bg-white/50"></div>
                    <div class="mt-3 h-2 w-3/4 rounded-full bg-white/50"></div>
                    <div class="mt-8 h-20 rounded-lg border border-white/30 bg-white/10"></div>
                    <div class="mt-6 h-2 w-full rounded-full bg-white/50"></div>
                    <div class="mt-3 h-2 w-4/5 rounded-full bg-white/50"></div>
                </div>
                <div class="document-stack__card document-stack__excel">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white/20 text-sm font-extrabold">X</span>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-white/90">Excel</span>
                    </div>
                    <div class="mt-9 grid grid-cols-4 gap-1.5">
                        <span class="h-7 rounded bg-white/60"></span><span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/30"></span>
                        <span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/60"></span><span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/30"></span>
                        <span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/60"></span><span class="h-7 rounded bg-white/30"></span>
                        <span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/30"></span><span class="h-7 rounded bg-white/60"></span>
                    </div>
                    <div class="mt-7 h-2 w-full rounded-full bg-white/50"></div>
                    <div class="mt-3 h-2 w-4/5 rounded-full bg-white/50"></div>
                </div>
                <div class="document-stack__card document-stack__powerpoint">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-white/20 text-sm font-extrabold">P</span>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-white/90">PowerPoint</span>
                    </div>
                    <div class="mt-8 flex h-28 items-end gap-2 rounded-lg border border-white/30 bg-white/10 p-3">
                        <span class="h-1/2 flex-1 rounded-t bg-white/50"></span>
                        <span class="h-4/5 flex-1 rounded-t bg-white/75"></span>
                        <span class="h-2/3 flex-1 rounded-t bg-white/40"></span>
                        <span class="h-full flex-1 rounded-t bg-white/60"></span>
                    </div>
                    <div class="mt-6 h-2 w-full rounded-full bg-white/60"></div>
                    <div class="mt-3 h-2 w-3/4 rounded-full bg-white/40"></div>
                </div>
            </div>
        </main>
    </section>

    <section id="workspace" class="scroll-mt-8 bg-white px-6 py-20 sm:px-8 lg:px-12 lg:py-24">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-2xl">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-600">Workspace</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.04em] text-slate-900 sm:text-4xl">Semua pekerjaan, satu ruang.</h2>
                <p class="mt-4 leading-7 text-slate-600">Pilih workspace yang sesuai dan lanjutkan pekerjaan tanpa berpindah platform.</p>
            </div>
            <div class="mt-12 grid gap-8 md:grid-cols-3 md:gap-10">
                <article class="border-t-4 border-[#3975d6] pt-6">
                    <p class="text-sm font-bold text-[#3975d6]">01 / Dokumen</p>
                    <h3 class="mt-4 text-xl font-bold text-slate-900">Word</h3>
                    <p class="mt-3 leading-7 text-slate-600">Susun dan rapikan dokumen dengan bantuan AI serta template siap pakai.</p>
                </article>
                <article class="border-t-4 border-[#14866a] pt-6">
                    <p class="text-sm font-bold text-[#14866a]">02 / Data</p>
                    <h3 class="mt-4 text-xl font-bold text-slate-900">Excel</h3>
                    <p class="mt-3 leading-7 text-slate-600">Olah data, buat perhitungan, dan sajikan informasi dalam lembar kerja.</p>
                </article>
                <article class="border-t-4 border-[#d66b32] pt-6">
                    <p class="text-sm font-bold text-[#d66b32]">03 / Presentasi</p>
                    <h3 class="mt-4 text-xl font-bold text-slate-900">PowerPoint dan poster</h3>
                    <p class="mt-3 leading-7 text-slate-600">Rancang presentasi dan poster yang siap dibagikan atau dipresentasikan.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="fitur" class="scroll-mt-8 bg-slate-50 px-6 py-20 sm:px-8 lg:px-12 lg:py-24">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-2xl">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-600">Fitur</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.04em] text-slate-900 sm:text-4xl">Kerja lebih ringkas, hasil lebih siap.</h2>
            </div>
            <div class="mt-10 grid gap-x-12 md:grid-cols-2">
                <article class="border-t border-slate-200 py-6">
                    <h3 class="font-bold text-slate-900">AI Generate</h3>
                    <p class="mt-2 leading-7 text-slate-600">Mulai dokumen dan materi kerja dari ide atau instruksi singkat.</p>
                </article>
                <article class="border-t border-slate-200 py-6">
                    <h3 class="font-bold text-slate-900">AI Assistant</h3>
                    <p class="mt-2 leading-7 text-slate-600">Minta bantuan untuk menyusun, merapikan, dan mengembangkan isi.</p>
                </article>
                <article class="border-t border-slate-200 py-6">
                    <h3 class="font-bold text-slate-900">Template</h3>
                    <p class="mt-2 leading-7 text-slate-600">Gunakan template untuk mempercepat pekerjaan yang berulang.</p>
                </article>
                <article class="border-t border-slate-200 py-6">
                    <h3 class="font-bold text-slate-900">Komentar dan kolaborasi</h3>
                    <p class="mt-2 leading-7 text-slate-600">Diskusikan perubahan bersama dalam alur kerja yang sama.</p>
                </article>
                <article class="border-t border-slate-200 py-6">
                    <h3 class="font-bold text-slate-900">Riwayat versi</h3>
                    <p class="mt-2 leading-7 text-slate-600">Tinjau perubahan dokumen dan kembali ke versi sebelumnya.</p>
                </article>
                <article class="border-t border-slate-200 py-6">
                    <h3 class="font-bold text-slate-900">Bagikan dan ekspor</h3>
                    <p class="mt-2 leading-7 text-slate-600">Bagikan lewat tautan atau ekspor ke .docx, .xlsx, .pptx, dan PDF.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="admin" class="scroll-mt-8 bg-[#161a2e] px-6 py-20 text-white sm:px-8 lg:px-12 lg:py-24">
        <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-[1fr_auto] md:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-indigo-300">Panel admin</p>
                <h2 class="mt-3 max-w-xl text-3xl font-extrabold tracking-[-0.04em] sm:text-4xl">Kelola KEQO dari satu tempat.</h2>
                <ul class="mt-8 grid gap-4 text-slate-300 sm:grid-cols-3">
                    <li class="border-t border-white/15 pt-4"><span class="font-semibold text-white">Data pengguna</span><br>Kelola informasi akun.</li>
                    <li class="border-t border-white/15 pt-4"><span class="font-semibold text-white">Template</span><br>Atur template workspace.</li>
                    <li class="border-t border-white/15 pt-4"><span class="font-semibold text-white">Aktivitas sistem</span><br>Pantau aktivitas KEQO.</li>
                </ul>
            </div>
            <a href="{{ url('/login') }}" class="inline-flex w-fit items-center justify-center rounded-lg bg-[#4f46e5] px-6 py-3 text-sm font-bold text-white hover:bg-indigo-500">Masuk sebagai admin</a>
        </div>
    </section>

    <footer class="bg-white px-6 py-7 text-sm text-slate-500 sm:px-8 lg:px-12">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ url('/') }}" class="font-extrabold tracking-[-0.05em] text-slate-900">keqo<span class="text-indigo-600">.</span>admin</a>
            <p>Knowledge &amp; Efficiency for Quality Output.</p>
        </div>
    </footer>
</body>
</html>
