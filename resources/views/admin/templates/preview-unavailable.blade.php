{{-- Halaman preview tidak tersedia --}}
<article class="tpl-preview-unavailable">
  <div class="thumb">
    <i class="fas fa-file-zipper fa-3x" style="color: #e5e7eb;"></i>
  </div>
  <div class="in">
    <h3>Pratinjau Tidak Tersedia</h3>
    <p>Format berkas <strong>{{ $template->category }}</strong> (<strong>{{ basename($template->file_path) }}</strong>) tidak dapat ditampilkan di browser.</p>
    
    @if ($errorMessage)
      <p class="note error">{{ $errorMessage }}</p>
    @endif
    
    @if ($hasFile)
      <p>Berkas fisik masih ada di storage, tetapi jenis file ini tidak didukung untuk preview otomatis di browser.</p>
    @else
      <p>Berkas tidak ditemukan di storage.</p>
    @endif
  </div>
  <div class="act">
    <a href="{{ url('storage/'.$template->file_path) }}" class="btn pri" download>Unduh Berkas</a>
    <button class="btn" data-key="close">Tutup</button>
  </div>
</article>