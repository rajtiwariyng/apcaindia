{{-- Admin list pager (2026-12-07), default paginator view (AppServiceProvider). Shows "Showing x–y of N"
     plus numbered pages. Keeps ul.pagination: the admin lists' JS turns ".pagination a" into AJAX page loads. --}}
<div class="admin-pager">
    <span class="admin-pager-info">
        @if ($paginator->total() > 0)
            Showing <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong>
        @else
            No records
        @endif
    </span>
    @if ($paginator->hasPages())
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="disabled"><span aria-hidden="true">&lsaquo; Prev</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Prev</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="disabled"><span>{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rsaquo;</a></li>
            @else
                <li class="disabled"><span aria-hidden="true">Next &rsaquo;</span></li>
            @endif
        </ul>
    @endif
</div>
