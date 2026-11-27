@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Halaman" class="flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="btn border-2 border-line text-muted" aria-disabled="true">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-outline">Sebelumnya</a>
        @endif

        <ul class="hidden items-center gap-1 sm:flex">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-2 text-muted" aria-hidden="true">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="btn bg-ink px-4 text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="btn px-4 hover:bg-brand-50" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
        </ul>

        <span class="text-muted sm:hidden">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-outline">Berikutnya</a>
        @else
            <span class="btn border-2 border-line text-muted" aria-disabled="true">Berikutnya</span>
        @endif
    </nav>
@endif
