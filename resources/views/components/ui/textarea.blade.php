@props([
    'label' => null,
    'name',
    'placeholder' => '',
    'value' => null,
    'error' => null,
    'disabled' => false,
    'required' => false,
    'rows' => 3,
])

@php
    $textareaId = $attributes->get('id', $name);
    $resolvedValue = old($name, $value);
    $resolvedError = $error ?? (isset($errors) && $errors->has($name) ? $errors->first($name) : null);

    $stateClasses = $disabled
        ? 'bg-[#E4E8E3] text-[#737D75] border-[#E4E8E3] cursor-not-allowed'
        : ($resolvedError
            ? 'bg-[#FFFFFF] text-[#202923] border-[#C43D3D] focus:border-[#C43D3D] focus:ring-2 focus:ring-[#C43D3D]/20'
            : 'bg-[#FFFFFF] text-[#202923] border-[#E4E8E3] hover:border-[#737D75] focus:border-[#205438] focus:ring-2 focus:ring-[#205438]/20');
@endphp

<div>
    @if ($label)
        <label for="{{ $textareaId }}" class="block font-sans text-[12px] font-medium text-[#46514A] mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-[#C43D3D]">*</span>
            @endif
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @disabled($disabled)
        @required($required)
        {{ $attributes->except(['id'])->merge(['class' => "block w-full px-3 py-2 rounded-[6px] border font-sans text-sm placeholder-[#737D75] focus:outline-none transition {$stateClasses}"]) }}
    >{{ $resolvedValue }}</textarea>

    @if ($resolvedError)
        <p class="mt-1 font-sans text-[12px] text-[#C43D3D]">{{ $resolvedError }}</p>
    @endif
</div>
