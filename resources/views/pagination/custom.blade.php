@php
    $currentPage = $paginator->currentPage();
    $lastPage = max(2, $paginator->lastPage());
@endphp

<nav class="d-inline-flex align-items-center gap-2" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
        <span class="btn btn-sm disabled" style="background: #ffffff; border: 1px solid #e2e8f0; color: #60a5fa !important; border-radius: 6px; padding: 6px 14px; font-size: 0.88rem; cursor: not-allowed; opacity: 0.85;">
            {{ __('Previous') }}
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm fw-medium" style="background: #ffffff; border: 1px solid #cbd5e1; color: #3b82f6; border-radius: 6px; padding: 6px 14px; font-size: 0.88rem; text-decoration: none;">
            {{ __('Previous') }}
        </a>
    @endif

    {{-- Page 1 Link --}}
    @if ($currentPage == 1)
        <span class="btn btn-sm fw-bold text-white" style="background: #3b82f6; border: 1px solid #3b82f6; color: #ffffff !important; border-radius: 6px; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.88rem;">
            1
        </span>
    @else
        <a href="{{ $paginator->url(1) }}" class="btn btn-sm fw-medium" style="background: #ffffff; border: 1px solid #e2e8f0; color: #3b82f6; border-radius: 6px; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.88rem; text-decoration: none;">
            1
        </a>
    @endif

    {{-- Page 2 Link --}}
    @if ($currentPage == 2)
        <span class="btn btn-sm fw-bold text-white" style="background: #3b82f6; border: 1px solid #3b82f6; color: #ffffff !important; border-radius: 6px; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.88rem;">
            2
        </span>
    @else
        <a href="{{ $paginator->url(2) }}" class="btn btn-sm fw-medium" style="background: #ffffff; border: 1px solid #e2e8f0; color: #3b82f6; border-radius: 6px; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.88rem; text-decoration: none;">
            2
        </a>
    @endif

    {{-- Additional Pages beyond Page 2 if present --}}
    @if($lastPage > 2)
        @for($p = 3; $p <= min(5, $lastPage); $p++)
            @if ($currentPage == $p)
                <span class="btn btn-sm fw-bold text-white" style="background: #3b82f6; border: 1px solid #3b82f6; color: #ffffff !important; border-radius: 6px; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.88rem;">
                    {{ $p }}
                </span>
            @else
                <a href="{{ $paginator->url($p) }}" class="btn btn-sm fw-medium" style="background: #ffffff; border: 1px solid #e2e8f0; color: #3b82f6; border-radius: 6px; width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.88rem; text-decoration: none;">
                    {{ $p }}
                </a>
            @endif
        @endfor
    @endif

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm fw-medium" style="background: #ffffff; border: 1px solid #cbd5e1; color: #3b82f6; border-radius: 6px; padding: 6px 14px; font-size: 0.88rem; text-decoration: none;">
            {{ __('Next') }}
        </a>
    @else
        <span class="btn btn-sm btn-light disabled" style="background: #e2e8f0; border: 1px solid #e2e8f0; color: #475569 !important; border-radius: 6px; padding: 6px 14px; font-size: 0.88rem; cursor: not-allowed;">
            {{ __('Next') }}
        </span>
    @endif
</nav>
