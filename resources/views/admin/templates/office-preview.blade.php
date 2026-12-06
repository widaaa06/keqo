<!-- Menyimpan di: resources/views/admin/templates/office-preview.blade.php -->
<article class="tpl-preview-office">
  <div class="thumb">
    <div class="office-icon">
      <i class="fas fa-file-powerpoint fa-3x" style="color: #e5e7eb;" title="PowerPoint"></i>
      <?php $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION)); ?>
      <?php if ($ext === 'pptx'): ?><span class="label-pptx">PowerPoint</span><?php elseif ($ext === 'docx'): ?><span class="label-docx">Word</span><?php elseif ($ext === 'xlsx'): ?><span class="label-xlsx">Excel</span><?php endif; ?>
    </div>
  </div>
  <div class="in">
    <h3>{{ $template->name }}</h3>
    <p class="meta"><span class="tag office">{{ $template->category }}</span></p>
    <p class="desc">{{ $template->description ?: 'Tanpa deskripsi.' }}</p>
    
    <div class="file-info">
      <p>Berkas: <strong>{{ basename($filePath) }}</strong></p>
      <p class="note" id="info-msg">Sedang memuat preview...</p>
    </div>
    
    <!-- Section Penampak Konten (akan diisi oleh JS) -->
    <div class="viewer-section" id="viewer-section">
      <!-- 1. PDF Viewer (embed bawaan browser) -->
      <div id="pdf-viewer" style="display:none;">
        <embed src="{{ url('storage/'.$filePath) }}" type="application/pdf" width="100%" height="400px" style="border:1px solid #dee2e6;">
        <p class="note">PDF menampilkan langsung di browser.</p>
      </div>
      
      <!-- 2. Docx Viewer menggunakan library docx-preview -->
      <div id="docx-viewer" style="display:none;">
        <div id="docx-preview-container"></div>
        <p class="note">Library: docx-preview (CDN)</p>
      </div>
      
      <!-- 3. Xlsx Viewer menggunakan library SheetJS -->
      <div id="xlsx-viewer" style="display:none;">
        <div id="xlsx-table-container"></div>
        <p class="note">Library: SheetJS (CDN)</p>
      </div>
      
      <!-- 4. Pptx Viewer menggunakan library pptx-preview -->
      <div id="pptx-viewer" style="display:none;">
        <div id="pptx-preview-container"></div>
        <div class="pptx-nav">
          <button id="pptx-prev" class="btn sm" title="Sebelumnya">←</button>
          <button id="pptx-next" class="btn selanjutnya">→</button>
        </div>
        <p class="note">Library: pptx-preview (CDN)</p>
      </div>
    </div>
    
    <div class="act">
      <a href="{{ url('storage/'.$filePath) }}" class="btn pri" download>Unduh Berkas Asli</a>
      <button class="btn" data-key="close">Tutup</button>
    </div>
  </div>
</article>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const ext = '{{ $extension }}'.toLowerCase();
    const isLocalhost = '{{ $isLocalhost }}' === 'true';
    const filePath = '{{ url("storage/" . $filePath) }}';
    const container = document.getElementById('viewer-section');
    
    // Sembunyikan semua viewer dulu
    document.querySelectorAll('#pdf-viewer, #docx-viewer, #xlsx-viewer, #pptx-viewer').forEach(v => v.style.display = 'none');
    
    // Fungsi mengambil konten biner via AJAX
    async function ambilKonten(url) {
      const res = await fetch(url, { cache: 'no-store' });
      if (!res.ok) throw new Error('Gagal muat: HTTP ' + res.status);
      return await res.arrayBuffer();
    }
    
    // Inisialisasi viewer berdasarkan ekstensi
    if (ext === 'pdf') {
      document.getElementById('pdf-viewer').style.display = 'block';
    } else if (ext === 'docx') {
      const s = document.createElement('script');
      s.src = 'https://cdn.jsdelivr.net/npm/docx-preview@latest/dist/docx-preview.bundle.min.js';
      s.onload = async () => {
        try {
          const data = await ambilKonten(filePath);
          const con = document.getElementById('docx-preview-container');
          if (con) docxPreview(con, data);
        } catch (e) {
          document.getElementById('docx-viewer').innerHTML = '<p class="error">Gagal memuat DOCX: ' + e.message + '</p>';
          document.getElementById('info-msg').textContent = 'Gagal memuat konten DOCX. Coba unduh berkas asli.';
        }
      };
      document.head.appendChild(s);
    } else if (ext === 'xlsx') {
      const s = document.createElement('script');
      s.src = 'https://cdn.jsdelivr.net/npm/xlsx@latest/dist/xlsx.full.min.js';
      s.onload = async () => {
        try {
          const data = await ambilKonten(filePath);
          const wb = XLSX.read(data, { type: 'array' });
          const tbl = document.getElementById('xlsx-table-container');
          if (wb && wb.SheetNames.length) {
            wb.SheetNames.forEach(n => {
              const ws = wb.Sheets[n];
              tbl.innerHTML += '<h4>' + n + '</h4>' + XLSX.utils.table_to_html(ws);
            });
          } else {
            document.getElementById('xlsx-viewer').innerHTML = '<p>Tidak ada data ditemukan.</p>';
          }
        } catch (e) {
          document.getElementById('xlsx-viewer').innerHTML = '<p class="error">Gagal SheetJS: ' + e.message + '</p>';
        }
      };
      document.head.appendChild(s);
    } else if (ext === 'pptx') {
      const s = document.createElement('script');
      s.src = 'https://cdn.jsdelivr.net/npm/pptx-preview@latest/dist/pptx-preview.bundle.min.js';
      s.onload = async () => {
        try {
          const data = await ambilKonten(filePath);
          const con = document.getElementById('pptx-preview-container');
          if (con) {
            const viewer = new PPTXViewer(con, {
              file: data,
              navigation: { prevButton: document.getElementById('pptx-prev'), nextButton: document.getElementById('pptx-next') }
            });
            viewer.render();
          }
        } catch (e) {
          document.getElementById('pptx-viewer').innerHTML = '<p class="error">Gagal pptx-preview: ' + e.message + '</p>';
        }
      };
      document.head.appendChild(s);
    }
    
    // Logika lokal vs online
    if ('{{ $isLocalhost }}' !== 'true') {
      // Online: coba tampilkan viewer sesuai ekstensi
      if (ext === 'pdf') document.getElementById('pdf-viewer').style.display = 'block';
      if (ext === 'docx') document.getElementById('docx-viewer').style.display = 'block';
      if (ext === 'xlsx') document.getElementById('xlsx-viewer').style.display = 'block';
      if (ext === 'pptx') document.getElementById('pptx-viewer').style.display = 'block';
    } else {
      // Lokal: cuma tampilkan info + tombol unduh (viewer JS bisa tidak stabil di localhost)
      document.getElementById('pdf-viewer')?.style.display = 'none';
      document.getElementById('docx-viewer')?.style.display = 'none';
      document.getElementById('xlsx-viewer')?.style.display = 'none';
      document.getElementById('pptx-viewer')?.style.display = 'none';
      document.getElementById('info-msg').textContent = 'Di environment localhost: viewer JS membutuhkan stabilitas akses file. Silakan unduh berkas untuk dibuka di aplikasi desktop.';
    }
  });
</script>
</article>