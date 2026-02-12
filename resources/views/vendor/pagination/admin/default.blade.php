@if ($paginator->hasPages())
    <nav aria-label="Page navigation">
        <ul class="pagination pagination-primary">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <!-- <li class="page-item"><a class="page-link">&nbsp;</li> -->
            @else
                <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" tabindex="-1">Previous</a></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true">{{ $element }}</li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><a class="page-link">{{ $page }} <span class="sr-only">(current)</span></a></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" aria-label="Next">Next</a></li>
            @else
                <!-- <li class="page-item"><a class="page-link" aria-label="Next">&nbsp;</a></li> -->
            @endif
        </ul>
    </nav>
@endif