@props(['items' => []])

<div {{ $attributes->merge(['class' => 'flex items-center gap-6 border-b border-[#E4E8E3] overflow-x-auto font-sans']) }} role="tablist">
    @foreach ($items as $item)
        @php
            $label = $item['label'] ?? '';
            $href = $item['href'] ?? null;
            $count = $item['count'] ?? null;
            $active = (bool) ($item['active'] ?? false);
            $tabClasses = $active
                ? 'group inline-flex items-center gap-2 pb-3 border-b-2 border-[#205438] text-sm font-semibold text-[#205438] whitespace-nowrap transition'
                : 'group inline-flex items-center gap-2 pb-3 border-b-2 border-transparent text-sm font-medium text-[#46514A] hover:text-[#438B5D] whitespace-nowrap transition';
            $badgeClasses = $active
                ? 'inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums bg-[#205438] text-[#FFFFFF] transition'
                : 'inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums bg-[#9CA3AF] text-[#FFFFFF] group-hover:bg-[#438B5D] transition';
        @endphp

        @if ($href)
            <a href="{{ $href }}" role="tab" aria-selected="{{ $active ? 'true' : 'false' }}" class="{{ $tabClasses }}">
                <span>{{ $label }}</span>
                @if ($count !== null)
                    <span class="{{ $badgeClasses }}">{{ $count }}</span>
                @endif
            </a>
        @else
            <button type="button" role="tab" aria-selected="{{ $active ? 'true' : 'false' }}" class="{{ $tabClasses }}">
                <span>{{ $label }}</span>
                @if ($count !== null)
                    <span class="{{ $badgeClasses }}">{{ $count }}</span>
                @endif
            </button>
        @endif
    @endforeach
</div>
