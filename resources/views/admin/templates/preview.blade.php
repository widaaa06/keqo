@extends('admin.layouts.app')

@section('title', 'Pratinjau template')

@section('content')
<div class="head">
  <h2>{{ $template->name }}</h2>
  <div class="tools">
    <a class="btn" href="{{ route('admin.templates.index') }}">Kembali</a>
    <a class="btn pri" href="{{ $fileUrl }}" download>Unduh berkas asli</a>
  </div>
</div>

<section class="office-preview" data-office-preview data-format="{{ $extension }}" data-file-url="{{ $fileUrl }}">
  <p class="office-preview-note">
    Pratinjau {{ strtoupper($extension) }} dirender dari berkas asli. Tata letak mungkin sedikit berbeda dari Microsoft Office.
  </p>
  <p class="office-preview-status" data-preview-status role="status" aria-live="polite">Memuat pratinjau...</p>

  @if ($extension === 'pptx')
    <div class="pptx-preview">
      <div class="pptx-slide" data-pptx-slide></div>
      <div class="pptx-controls" data-pptx-controls hidden>
        <button class="btn sm" type="button" data-pptx-previous disabled>Sebelumnya</button>
        <span data-pptx-count aria-live="polite"></span>
        <button class="btn sm" type="button" data-pptx-next>Berikutnya</button>
      </div>
    </div>
  @else
    <div class="office-preview-document" data-preview-document></div>
  @endif
</section>
@endsection

@push('scripts')
  @vite('resources/js/app.js')
@endpush
