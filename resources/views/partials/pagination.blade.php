@if ($paginator->hasPages())
<nav class="pagination" aria-label="pagination">
    @if (! $paginator->onFirstPage())
        <a rel="prev" href="{{ $paginator->previousPageUrl() }}">‹</a>
    @endif
    <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())
        <a rel="next" href="{{ $paginator->nextPageUrl() }}">›</a>
    @endif
</nav>
@endif
