<!article class="tpl-preview-pptx">
  <div class="thumb">
    <i class="fas fa-file-powerpoint fa-3x" style="color: #e5e7eb;"></i>
  </div>
  <div class="in">
    <h3>{{ $template->name }}</h3>
    <p class="meta"><span class="tag office">{{ $template->category }}</span></p>
    <p class="desc">{{ $template->description ?: 'Tanpa deskripsi.' }}</p>
    
    <div class="pptx-viewer-container">
      <div id="pptx-slide-container">
        <p class="loading">Memuat slide...</p>
      </div>
      <div id="pptx-nav">
        <button id="pptx-prev" class="btn sm" title="Sebelumnya">←</button>
        <span id="pptx-slide-number">1 / {{ $totalSlides }}</span>
        <button id="pptx-next" class="btn selanjutnya">→</button>
      </div>
    </div>
    
    <div class="note">Di environment localhost, gambar slide di-render oleh library JS. Pastikan koneksi internet stabil.</span>
    
    <div class="act">
      <a href="{{ url('storage/'.$filePath) }}" class="btn pri" download>Unduh Berkas Asli</a>
      <button class="btn" data-key="close">Tutup</button>
    </div>
  </div>
</article>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const totalSlides = {{ $totalSlides }};
    const isLocalhost = '{{ $isLocalhost }}' === 'true';
    const slideNumber = document.getElementById('pptx-slide-number');
    const prevBtn = document.getElementById('pptx-prev');
    const nextBtn = document.getElementById('pptx-next');
    const slideContainer = document.getElementById('pptx-slide-container');
    const loading = document.querySelector('.loading');
    
    // Sembunyikan loading awal
    if (loading) loading.style.display = 'none';
    
    // Cek apakah di localhost - tampilkan info instead of JS viewer
    if ('{{ $isLocalhost }}' === 'true') {
      slideContainer.innerHTML = '<p class="loading">Di environment localhost, viewer JS tidak stabil. Silakan unduh berkas untuk dibuka di aplikasi desktop.</span>';
      prevBtn.style.display = 'none';
      nextBtn.style.display = 'none';
      return;
    }
    
    // Load library pptx-preview via CDN
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/pptx-preview@latest/dist/pptx-preview.bundle.min.js';
    script.onload = function() {
      // Ambil konten biner dari server
      fetch('{{ url("storage/" . $filePath) }}')
        .then(response => response.arrayBuffer())
        .then(fileData => {
          const viewer = new PPTXViewer(document.getElementById('pptx-slide-container'), {
            file: fileData,
            navigation: {
              prevButton: document.getElementById('pptx-prev'),
              nextButton: document.getElementById('pptx-next')
            }
          );
          // Update slide number display
          const total = {{ $totalSlides }};
          if (slideNumber) slideNumber.textContent = '1 / ' + total;
        })
        .catch(function(error) {
          document.getElementById('pptx-slide-container').innerHTML = '<p class="error">Gagal memuat PPTX: ' + error.message + '</p>';
        });
    };
    document.head.appendChild(script);
    
    // Navigasi panah keyboard
    document.addEventListener('keydown', function(e) {
      if (e.key === 'ArrowLeft') {
        if (prevBtn.disabled === false) prevBtn.click();
      }
      if (e.key === 'ArrowRight') {
        if (nextBtn.disabled === false) nextBtn.click();
      }
    });
    
    // Event listeners untuk tombol navigasi
    if (prevBtn) prevBtn.addEventListener('click', function() {
      // PPTXViewer library handles navigation, but we can add custom logic if needed
    });
    if (nextBtn) nextBtn.addEventListener('click', function() {
      // PPTXViewer library handles navigation
    });
  });
</script>
</article>