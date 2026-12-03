@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

@php
    $toggleId = $attributes->get('id', ($name ? "toggle_{$name}" : uniqid('tgl_')));
    $isChecked = $name ? (old($name) !== null ? (bool) old($name) : (bool) $checked) : (bool) $checked;
@endphp

<label for="{{ $toggleId }}" class="inline-flex items-center gap-2.5 {{ $disabled ? 'cursor-not-allowed opacity-70' : 'cursor-pointer' }} select-none">
    <span class="relative inline-flex items-center">
        <input
            id="{{ $toggleId }}"
            type="checkbox"
            role="switch"
            @if ($name) name="{{ $name }}" @endif
            value="{{ $value }}"
            @checked($isChecked)
            @disabled($disabled)
            {{ $attributes->except(['id', 'class'])->merge(['class' => 'peer sr-only']) }}
        >
        <span class="w-9 h-5 rounded-full bg-[#E4E8E3] p-0.5 transition-colors peer-focus:ring-2 peer-focus:ring-[#205438]/20 peer-checked:bg-[#205438] peer-disabled:bg-[#E4E8E3] flex items-center [&>span]:translate-x-0 peer-checked:[&>span]:translate-x-4">
            <span class="w-4 h-4 rounded-full bg-[#FFFFFF] shadow-sm transition-transform"></span>
        </span>
    </span>
    @if ($label || $slot->isNotEmpty())
        <span class="font-sans text-sm {{ $disabled ? 'text-[#737D75]' : 'text-[#202923]' }}">
            {{ $label ?? $slot }}
        </span>
    @endif
</label>
