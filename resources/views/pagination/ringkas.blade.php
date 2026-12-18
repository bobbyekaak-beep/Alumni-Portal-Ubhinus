@if ($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
    @if ($paginator->onFirstPage())
        <span class="btn btn-outline btn-sm disabled">← Sebelumnya</span>
    @else
        <a class="btn btn-outline btn-sm" href="{{ $paginator->previousPageUrl() }}">← Sebelumnya</a>
    @endif
    <span class="muted sm">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())
        <a class="btn btn-outline btn-sm" href="{{ $paginator->nextPageUrl() }}">Berikutnya →</a>
    @else
        <span class="btn btn-outline btn-sm disabled">Berikutnya →</span>
    @endif
</nav>
@endif
