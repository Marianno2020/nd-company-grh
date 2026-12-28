@if ($paginator->total() > 0)
<nav class="d-flex flex-wrap justify-content-between align-items-center gap-2" aria-label="Pagination">
    <span class="text-secondary small">Affichage de <b>{{ $paginator->firstItem() }}</b> à <b>{{ $paginator->lastItem() }}</b> sur <b>{{ $paginator->total() }}</b></span>
    @if ($paginator->hasPages())
    <ul class="pagination pagination-sm mb-0">
        <li @class(['page-item', 'disabled' => $paginator->onFirstPage()])><a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}" aria-label="Précédent">&lsaquo;</a></li>
        @foreach ($elements as $element)
            @if (is_string($element)) <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li> @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <li @class(['page-item', 'active' => $page == $paginator->currentPage()])><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endforeach
            @endif
        @endforeach
        <li @class(['page-item', 'disabled' => ! $paginator->hasMorePages()])><a class="page-link" href="{{ $paginator->nextPageUrl() ?? '#' }}" aria-label="Suivant">&rsaquo;</a></li>
    </ul>
    @endif
</nav>
@endif
