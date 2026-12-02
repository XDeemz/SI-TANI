@props([
    'context' => 'brand',
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'icon' => null,
    'disabled' => false,
])

@php
    $sizeClasses = match ($size) {
        'lg' => 'h-10 px-4 rounded-[6px] text-[14px]',
        'sm' => 'h-6 px-2 rounded-[4px] text-[12px]',
        default => 'h-8 px-3 rounded-[6px] text-[14px]',
    };

    $iconSizeClasses = match ($size) {
        'lg' => 'w-[18px] h-[18px]',
        'sm' => 'w-[14px] h-[14px]',
        default => 'w-4 h-4',
    };

    $variantClasses = match ($variant) {
        'secondary' => 'bg-neutral-0 text-neutral-900 border border-neutral-200 hover:bg-neutral-50',
        'danger' => 'bg-error text-white border border-transparent hover:bg-[#A63131]',
        default => match ($context) {
            'farmer' => 'bg-farmer-700 text-white border border-transparent hover:bg-[#3F5728]',
            'trader' => 'bg-trader-800 text-white border border-transparent hover:bg-[#1B4664]',
            default => 'bg-brand-800 text-white border border-transparent hover:bg-brand-900',
        },
    };

    $baseClasses = 'inline-flex items-center justify-center gap-2 font-sans font-medium transition focus:outline-none focus:ring-2 focus:ring-brand-800 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap';

    $disabledLinkClasses = ($href !== null && $disabled) ? 'opacity-50 pointer-events-none cursor-not-allowed' : '';
    $classes = trim("{$baseClasses} {$sizeClasses} {$variantClasses} {$disabledLinkClasses}");
@endphp

@if ($href !== null)
    <a
        href="{{ $disabled ? '#' : $href }}"
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon)
            <x-ui.icon :name="$icon" :class="$iconSizeClasses" />
        @endif
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @disabled($disabled)
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($icon)
            <x-ui.icon :name="$icon" :class="$iconSizeClasses" />
        @endif
        {{ $slot }}
    </button>
@endif
