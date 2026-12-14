@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination">
    @if ($paginator->onFirstPage())
        <span style="opacity:.45">‹ Sebelumnya</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
    @endif

    @foreach ($elements as $element)
        @if (is_string($element))
            <span>{{ $element }}</span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span style="background:var(--green);color:#fff;border-color:var(--green)">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
    @else
        <span style="opacity:.45">Berikutnya ›</span>
    @endif
</nav>
@endif