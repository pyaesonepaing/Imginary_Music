@if ($paginator->hasPages())
    <nav class="admin-pagination">
        <ul class="admin-pagination__list">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="disabled">←</li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">←</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="dots">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active">{{ $page }}</li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">→</a>
                </li>
            @else
                <li class="disabled">→</li>
            @endif

        </ul>
    </nav>
@endif