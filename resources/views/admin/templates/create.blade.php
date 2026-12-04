@extends('admin.layouts.app')

@section('title', 'Tambah template')

@section('content')
<div class="head">
  <h2>Tambah template baru.</h2>
</div>

<div class="form-panel">
  <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-grid">
      <div>
        <label class="field">
          <span>Nama template</span>
          <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Laporan Keuangan" required>
        </label>
        <label class="field">
          <span>Jenis template</span>
          <select name="category" required>
            <option value="" disabled @selected(! old('category'))>Pilih jenis</option>
            @foreach (\App\Models\Template::KATEGORI as $category)
              <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
            @endforeach
          </select>
        </label>
        <label class="field">
          <span>Deskripsi</span>
          <textarea name="description" placeholder="Tuliskan deskripsi singkat template">{{ old('description') }}</textarea>
        </label>
      </div>
      <div>
        <label class="field">
          <span>Berkas template</span>
          <span class="upload-box">
            Pilih atau letakkan berkas template di sini
            <input type="file" name="template_file" accept=".png,.jpg,.jpeg,.gif,.webp,.zip,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv">
          </span>
        </label>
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
      <button class="btn pri" type="submit">Simpan template</button>
    </div>
  </form>
</div>
@endsection
