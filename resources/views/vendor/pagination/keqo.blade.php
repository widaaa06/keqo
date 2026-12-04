@if ($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
  @if ($paginator->onFirstPage()) <span class="off">Sebelumnya</span>
  @else <a href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a> @endif
  <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages()) <a href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
  @else <span class="off">Berikutnya</span> @endif
</nav>
@endif
