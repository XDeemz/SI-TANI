@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

@php
    $checkboxId = $attributes->get('id', ($name ? "{$name}_{$value}" : uniqid('chk_')));
    $isChecked = $name ? (is_array(old($name)) ? in_array((string) $value, old($name), true) : (old($name) !== null ? (string) old($name) === (string) $value : (bool) $checked)) : (bool) $checked;
@endphp

<label for="{{ $checkboxId }}" class="inline-flex items-center gap-2 {{ $disabled ? 'cursor-not-allowed opacity-70' : 'cursor-pointer' }} select-none">
    <span class="relative inline-flex items-center justify-center">
        <input
            id="{{ $checkboxId }}"
            type="checkbox"
            @if ($name) name="{{ $name }}" @endif
            value="{{ $value }}"
            @checked($isChecked)
            @disabled($disabled)
            {{ $attributes->except(['id', 'class'])->merge(['class' => 'peer sr-only']) }}
        >
        <span class="w-4 h-4 rounded-[4px] border border-[#737D75] bg-[#FFFFFF] flex items-center justify-center transition peer-hover:border-[#205438] peer-focus:ring-2 peer-focus:ring-[#205438]/20 peer-checked:bg-[#205438] peer-checked:border-[#205438] peer-disabled:bg-[#9CA3AF]/30 peer-disabled:border-[#9CA3AF] [&>svg]:opacity-0 peer-checked:[&>svg]:opacity-100">
            <x-ui.icon name="check" class="w-2.5 h-2.5 text-[#FFFFFF] transition-opacity" />
        </span>
    </span>
    @if ($label || $slot->isNotEmpty())
        <span class="font-sans text-sm {{ $disabled ? 'text-[#737D75]' : 'text-[#202923]' }}">
            {{ $label ?? $slot }}
        </span>
    @endif
</label>
