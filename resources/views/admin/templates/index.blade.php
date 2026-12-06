@extends('admin.layouts.app')

@section('title', 'Template')

@section('content')
<div class="head">
  <h2>{{ $total }} template siap dipakai pengguna.</h2>
  <div class="tools">
    <form method="GET">
      <select name="kategori" aria-label="Filter jenis" onchange="this.form.submit()">
        <option value="">Semua jenis</option>
        @foreach (\App\Models\Template::KATEGORI as $k)
          <option @selected(request('kategori') === $k)>{{ $k }}</option>
        @endforeach
      </select>
    </form>
    <button class="btn pri" type="button" data-open="dlgTpl" data-key="create" data-mode="create"
            data-title="Tambah template" data-action="{{ route('admin.templates.store') }}"
            data-name="" data-category="Word (.docx)" data-description="" data-berkas="">Tambah template</button>
  </div>
</div>

<div class="cards">
  @forelse ($templates as $t)
    <article class="tpl">
      <div class="thumb {{ $t->css }}">
        @if ($t->is_image)
          <img src="{{ asset('storage/'.$t->file_path) }}" alt="{{ $t->name }}">
        @else
          <i></i><i></i><i></i><i></i><i></i><i></i>
        @endif
      </div>
      <div class="in">
        <h3>{{ $t->name }}</h3>
        <span class="meta"><span class="tag {{ $t->css }}">{{ $t->category }}</span></span>
        <p class="desc">{{ $t->description ?: 'Tanpa deskripsi.' }}</p>
        @if ($t->file_path)
          <a class="lnk" href="{{ route('admin.templates.preview', $t) }}" target="_blank" rel="noopener">Lihat berkas</a>
        @else
          <span class="meta">Belum ada berkas</span>
        @endif
        <div class="act">
          <button class="btn sm" type="button" data-open="dlgTpl" data-key="edit{{ $t->id }}" data-mode="edit"
                  data-title="Ubah template" data-action="{{ route('admin.templates.update', $t) }}"
                  data-name="{{ $t->name }}" data-category="{{ $t->category }}"
                  data-description="{{ $t->description }}"
                  data-berkas="{{ $t->file_path ? 'Berkas saat ini: '.basename($t->file_path).'. Unggah lagi untuk menggantinya.' : '' }}">Ubah</button>
          <button class="btn sm del" type="button" data-open="dlgDel" data-mode="delete"
                  data-action="{{ route('admin.templates.destroy', $t) }}" data-nama="{{ $t->name }}">Hapus</button>
        </div>
      </div>
    </article>
  @empty
    <p class="empty">Belum ada template untuk jenis ini. Tambahkan yang pertama.</p>
  @endforelse
</div>

{{-- Dialog tambah / ubah --}}
<dialog id="dlgTpl">
  <h3 data-f="title">Tambah template</h3>
  <form method="POST" enctype="multipart/form-data" data-f="action" novalidate>
    @csrf
    <input type="hidden" name="_method" value="PUT" disabled>
    <input type="hidden" name="_key" id="formKey" value="{{ old('_key') }}">
    <label class="field"><span>Nama template</span><input name="name" data-f="name" value="{{ old('name') }}"></label>
    <label class="field"><span>Jenis dokumen</span>
      <select name="category" data-f="category">
        @foreach (\App\Models\Template::KATEGORI as $k)<option>{{ $k }}</option>@endforeach
      </select></label>
    <label class="field"><span>Deskripsi</span><textarea name="description" data-f="description">{{ old('description') }}</textarea></label>
    <label class="field"><span>Berkas template</span><input name="template_file" type="file"></label>
    <p class="note" data-f="berkas"></p>
    <p class="err" role="alert">{{ $errors->first('name') ?: ($errors->first('category') ?: $errors->first('template_file')) }}</p>
    <div class="dact">
      <button type="button" class="btn" data-close>Batal</button>
      <button class="btn pri">Simpan template</button>
    </div>
  </form>
</dialog>

{{-- Dialog konfirmasi hapus --}}
<dialog id="dlgDel">
  <h3>Hapus template?</h3>
  <p>“<span data-f="nama"></span>” akan hilang dari daftar template pengguna, termasuk berkasnya. Dokumen yang sudah dibuat tidak terpengaruh.</p>
  <form method="POST" data-f="action" class="dact">
    @csrf @method('DELETE')
    <button type="button" class="btn" data-close>Batal</button>
    <button class="btn pri">Hapus template</button>
  </form>
</dialog>
@endsection

@push('scripts')
{{-- Data isian lama dititipkan di atribut HTML supaya tidak ada Blade di dalam tag script --}}
@if ($errors->any() && old('_key'))
  <div id="oldData" hidden
       data-old="{{ json_encode([
           'key'         => old('_key'),
           'name'        => old('name'),
           'category'    => old('category', 'Word (.docx)'),
           'description' => old('description'),
       ]) }}"></div>
@endif
<script>
// simpan penanda mode agar dialog dibuka ulang bila validasi gagal
document.addEventListener('click', e => {
  const o = e.target.closest('[data-key]');
  if (o) document.getElementById('formKey').value = o.dataset.key;
});

// buka ulang dialog dan isi ulang input bila validasi gagal
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('oldData');
  if (!el) return;

  const old = JSON.parse(el.dataset.old);
  const btn = document.querySelector('[data-key="' + old.key + '"]');
  if (!btn) return;

  btn.click();

  const d = document.getElementById('dlgTpl');
  d.querySelector('[name=name]').value = old.name ?? '';
  d.querySelector('[name=category]').value = old.category ?? 'Word (.docx)';
  d.querySelector('[name=description]').value = old.description ?? '';
});
</script>
@endpush