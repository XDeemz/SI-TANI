@props(['items' => []])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'flex items-center flex-wrap gap-2 font-sans text-sm']) }}>
    @foreach ($items as $item)
        @php
            $isLast = $loop->last;
            $label = $item['label'] ?? '';
            $href = $item['href'] ?? null;
        @endphp

        @if (! $loop->first)
            <span class="text-[#737D75] select-none" aria-hidden="true">/</span>
        @endif

        @if ($isLast || ! $href)
            <span class="text-[#46514A] font-medium" @if ($isLast) aria-current="page" @endif>
                {{ $label }}
            </span>
        @else
            <a href="{{ $href }}" class="text-[#205438] font-medium hover:underline focus:outline-none focus:ring-2 focus:ring-[#205438]/20 rounded-[4px]">
                {{ $label }}
            </a>
        @endif
    @endforeach
</nav>
