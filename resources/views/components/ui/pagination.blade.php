@props([
    'paginator' => null,
    'currentPage' => 1,
    'lastPage' => 1,
    'baseUrl' => null,
])

@php
    if ($paginator) {
        $current = $paginator->currentPage();
        $last = method_exists($paginator, 'lastPage') ? $paginator->lastPage() : ($paginator->hasMorePages() ? $current + 1 : $current);
        $prevUrl = $paginator->previousPageUrl();
        $nextUrl = $paginator->nextPageUrl();
        $pageUrl = fn (int $page): string => $paginator->url($page);
    } else {
        $current = max(1, (int) $currentPage);
        $last = max(1, (int) $lastPage);
        $base = $baseUrl ?? request()->url();
        $sep = str_contains($base, '?') ? '&' : '?';
        $pageUrl = fn (int $page): string => "{$base}{$sep}page={$page}";
        $prevUrl = $current > 1 ? $pageUrl($current - 1) : null;
        $nextUrl = $current < $last ? $pageUrl($current + 1) : null;
    }
@endphp

@if ($last > 1)
    <nav aria-label="Pagination" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 font-sans text-sm']) }}>
        @if ($prevUrl)
            <a href="{{ $prevUrl }}" aria-label="Sebelumnya" class="inline-flex items-center justify-center w-8 h-8 rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition">
                <x-ui.icon name="angle-left" class="w-4 h-4" />
            </a>
        @else
            <span aria-disabled="true" class="inline-flex items-center justify-center w-8 h-8 rounded-[6px] text-[#737D75] opacity-50 cursor-not-allowed">
                <x-ui.icon name="angle-left" class="w-4 h-4" />
            </span>
        @endif

        @for ($page = 1; $page <= $last; $page++)
            @if ($page === $current)
                <span aria-current="page" class="inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 rounded-[6px] bg-[#205438] text-[#FFFFFF] font-medium tabular-nums">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $pageUrl($page) }}" class="inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] font-medium tabular-nums transition">
                    {{ $page }}
                </a>
            @endif
        @endfor

        @if ($nextUrl)
            <a href="{{ $nextUrl }}" aria-label="Berikutnya" class="inline-flex items-center justify-center w-8 h-8 rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition">
                <x-ui.icon name="angle-right" class="w-4 h-4" />
            </a>
        @else
            <span aria-disabled="true" class="inline-flex items-center justify-center w-8 h-8 rounded-[6px] text-[#737D75] opacity-50 cursor-not-allowed">
                <x-ui.icon name="angle-right" class="w-4 h-4" />
            </span>
        @endif
    </nav>
@endif
