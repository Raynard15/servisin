@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Navigasi halaman">
        <span class="pagination-meta">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        <div class="pagination-controls">
            @if ($paginator->onFirstPage())
                <span class="pagination-button is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
            @else
                <a class="pagination-button" href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="pagination-button pagination-next" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rarr;</a>
            @else
                <span class="pagination-button is-disabled" aria-disabled="true">Berikutnya &rarr;</span>
            @endif
        </div>
    </nav>
@endif
