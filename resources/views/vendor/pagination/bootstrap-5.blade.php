@if ($paginator->hasPages())
<style>
    .az-pagination { gap: 6px; }
    .az-pagination .page-item .page-link {
        min-width: 42px; height: 42px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 12px !important; border: 1px solid #e2e8f0; background: #fff;
        color: #1b405e; font-weight: 600; font-size: 14px; margin: 0;
        transition: all .25s ease;
    }
    .az-pagination .page-item .page-link:hover {
        border-color: #1b405e; background: #f1f5f9; color: #1b405e;
    }
    .az-pagination .page-item.active .page-link {
        background: #1b405e; border-color: #1b405e; color: #fff; box-shadow: 0 6px 16px rgba(27,64,94,.25);
    }
    .az-pagination .page-item.disabled .page-link {
        background: #f8fafc; color: #cbd5e1; border-color: #edf2f7;
    }
    .az-pagination .page-item .az-page-link-arrow { min-width: 42px; height: 42px; border-radius: 12px !important; }
</style>
<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">
    <ul class="pagination az-pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                <span class="page-link az-page-link-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link az-page-link-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}"><i class="fa-solid fa-chevron-left"></i></a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="page-link az-page-link-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}"><i class="fa-solid fa-chevron-right"></i></a>
            </li>
        @else
            <li class="page-item disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                <span class="page-link az-page-link-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
            </li>
        @endif
    </ul>
</nav>
@endif
