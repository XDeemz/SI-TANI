@props([
    'label' => null,
    'name' => null,
    'value' => '',
    'checked' => false,
    'disabled' => false,
])

@php
    $radioId = $attributes->get('id', ($name ? "{$name}_{$value}" : uniqid('rad_')));
    $isChecked = $name ? (old($name) !== null ? (string) old($name) === (string) $value : (bool) $checked) : (bool) $checked;
@endphp

<label for="{{ $radioId }}" class="inline-flex items-center gap-2 {{ $disabled ? 'cursor-not-allowed opacity-70' : 'cursor-pointer' }} select-none">
    <span class="relative inline-flex items-center justify-center">
        <input
            id="{{ $radioId }}"
            type="radio"
            @if ($name) name="{{ $name }}" @endif
            value="{{ $value }}"
            @checked($isChecked)
            @disabled($disabled)
            {{ $attributes->except(['id', 'class'])->merge(['class' => 'peer sr-only']) }}
        >
        <span class="w-4 h-4 rounded-full border border-[#737D75] bg-[#FFFFFF] flex items-center justify-center transition peer-hover:border-[#205438] peer-focus:ring-2 peer-focus:ring-[#205438]/20 peer-checked:border-[#205438] peer-disabled:border-[#9CA3AF] peer-disabled:bg-[#9CA3AF]/20 [&>span]:scale-0 peer-checked:[&>span]:scale-100">
            <span class="w-2 h-2 rounded-full bg-[#205438] transition-transform"></span>
        </span>
    </span>
    @if ($label || $slot->isNotEmpty())
        <span class="font-sans text-sm {{ $disabled ? 'text-[#737D75]' : 'text-[#202923]' }}">
            {{ $label ?? $slot }}
        </span>
    @endif
</label>
