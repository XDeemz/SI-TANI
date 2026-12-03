@props(['items' => []])

<div {{ $attributes->merge(['class' => 'inline-flex flex-wrap items-center gap-1 bg-[#E4E8E3] rounded-[6px] p-1 font-sans']) }}>
    @foreach ($items as $item)
        @php
            $label = $item['label'] ?? '';
            $href = $item['href'] ?? null;
            $count = $item['count'] ?? null;
            $active = (bool) ($item['active'] ?? false);
            $pillClasses = $active
                ? 'inline-flex items-center gap-2 px-3 py-1.5 rounded-[4px] bg-[#FFFFFF] text-[#202923] text-sm font-medium shadow-sm whitespace-nowrap transition'
                : 'inline-flex items-center gap-2 px-3 py-1.5 rounded-[4px] text-[#46514A] hover:text-[#202923] text-sm font-medium whitespace-nowrap transition';
            $badgeClasses = $active
                ? 'inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums bg-[#205438] text-[#FFFFFF]'
                : 'inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums bg-[#737D75]/20 text-[#46514A]';
        @endphp

        @if ($href)
            <a href="{{ $href }}" @if ($active) aria-current="page" @endif class="{{ $pillClasses }}">
                <span>{{ $label }}</span>
                @if ($count !== null)
                    <span class="{{ $badgeClasses }}">{{ $count }}</span>
                @endif
            </a>
        @else
            <button type="button" @if ($active) aria-pressed="true" @endif class="{{ $pillClasses }}">
                <span>{{ $label }}</span>
                @if ($count !== null)
                    <span class="{{ $badgeClasses }}">{{ $count }}</span>
                @endif
            </button>
        @endif
    @endforeach
</div>
