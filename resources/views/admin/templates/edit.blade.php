@extends('admin.layouts.app')

@section('title', 'Ubah template')

@section('content')
<div class="head">
  <h2>Ubah template.</h2>
</div>

<div class="form-panel">
  <form action="{{ route('admin.templates.update', $template) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-grid">
      <div>
        <label class="field">
          <span>Nama template</span>
          <input type="text" name="name" value="{{ old('name', $template->name) }}" required>
        </label>
        <label class="field">
          <span>Jenis template</span>
          <select name="category" required>
            @foreach (\App\Models\Template::KATEGORI as $category)
              <option value="{{ $category }}" @selected(old('category', $template->category) === $category)>{{ $category }}</option>
            @endforeach
          </select>
        </label>
        <label class="field">
          <span>Deskripsi</span>
          <textarea name="description">{{ old('description', $template->description) }}</textarea>
        </label>
      </div>
      <div>
        <label class="field">
          <span>Berkas pengganti <small>(opsional)</small></span>
          <span class="upload-box">
            Pilih berkas baru untuk mengganti berkas saat ini
            <input type="file" name="template_file" accept=".png,.jpg,.jpeg,.gif,.webp,.zip,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv">
          </span>
        </label>
        @if ($template->file_path)
          <p class="note">
            Berkas saat ini:
            <a class="lnk" href="{{ route('admin.templates.show', $template) }}" target="_blank" rel="noopener">Lihat berkas</a>
          </p>
        @endif
        @error('template_file')
          <p class="flash-err" role="alert">{{ $message }}</p>
        @enderror
      </div>
    </div>
    @error('name')
      <p class="flash-err" role="alert">{{ $message }}</p>
    @enderror
    @error('category')
      <p class="flash-err" role="alert">{{ $message }}</p>
    @enderror
    <div class="dact">
      <a class="btn" href="{{ route('admin.templates.index') }}">Kembali</a>
      <button class="btn pri" type="submit">Perbarui template</button>
    </div>
  </form>
</div>
@endsection
