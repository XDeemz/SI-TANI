@props([
    'label' => null,
    'name',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih opsi...',
    'error' => null,
    'disabled' => false,
    'required' => false,
])

@php
    $selectId = $attributes->get('id', $name);
    $resolvedSelected = (string) old($name, $selected ?? '');
    $resolvedError = $error ?? (isset($errors) && $errors->has($name) ? $errors->first($name) : null);

    $normalizedOptions = [];
    foreach ($options as $key => $opt) {
        if (is_array($opt) && array_key_exists('value', $opt) && array_key_exists('label', $opt)) {
            $normalizedOptions[] = ['value' => (string) $opt['value'], 'label' => (string) $opt['label']];
        } else {
            $optValue = is_int($key) && array_is_list($options) ? (string) $opt : (string) $key;
            $normalizedOptions[] = ['value' => $optValue, 'label' => (string) $opt];
        }
    }

    $triggerStateClasses = $disabled
        ? 'bg-[#E4E8E3] text-[#737D75] border-[#E4E8E3] cursor-not-allowed'
        : ($resolvedError
            ? 'bg-[#FFFFFF] text-[#202923] border-[#C43D3D] focus:border-[#C43D3D] focus:ring-2 focus:ring-[#C43D3D]/20'
            : 'bg-[#FFFFFF] text-[#202923] border-[#E4E8E3] hover:border-[#737D75] focus:border-[#205438] focus:ring-2 focus:ring-[#205438]/20');
@endphp

<div
    x-data="{
        open: false,
        disabled: @js((bool) $disabled),
        selected: @js($resolvedSelected),
        options: @js($normalizedOptions),
        placeholder: @js($placeholder),
        get selectedLabel() {
            const found = this.options.find(o => o.value === this.selected);
            return found ? found.label : this.placeholder;
        },
        selectOption(value) {
            if (this.disabled) return;
            this.selected = value;
            this.open = false;
        }
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="relative"
>
    @if ($label)
        <label for="{{ $selectId }}" class="block font-sans text-[12px] font-medium text-[#46514A] mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-[#C43D3D]">*</span>
            @endif
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" :value="selected" @disabled($disabled)>

    <button
        id="{{ $selectId }}"
        type="button"
        @click="if (!disabled) open = !open"
        @disabled($disabled)
        aria-haspopup="listbox"
        :aria-expanded="open"
        {{ $attributes->except(['id'])->merge(['class' => "w-full flex items-center justify-between gap-2 px-3 py-2 rounded-[6px] border font-sans text-sm text-left focus:outline-none transition {$triggerStateClasses}"]) }}
    >
        <span :class="selected === '' ? 'text-[#737D75]' : 'text-[#202923]'" x-text="selectedLabel"></span>
        <x-ui.icon name="angle-down" class="w-4 h-4 shrink-0 text-[#737D75] transition-transform" ::class="open ? 'rotate-180' : ''" />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition
        role="listbox"
        class="absolute z-40 mt-1 w-full bg-[#FFFFFF] border border-[#E4E8E3] rounded-[6px] shadow-md py-1 max-h-60 overflow-auto"
    >
        <template x-for="opt in options" :key="opt.value">
            <button
                type="button"
                role="option"
                @click="selectOption(opt.value)"
                :aria-selected="selected === opt.value"
                :class="selected === opt.value ? 'bg-[#EAF2EC] text-[#205438] font-medium' : 'text-[#202923] hover:bg-[#E4E8E3]'"
                class="w-full px-3 py-2 text-left font-sans text-sm transition flex items-center justify-between"
            >
                <span x-text="opt.label"></span>
                <x-ui.icon x-show="selected === opt.value" name="check" class="w-3.5 h-3.5 text-[#205438]" />
            </button>
        </template>
    </div>

    @if ($resolvedError)
        <p class="mt-1 font-sans text-[12px] text-[#C43D3D]">{{ $resolvedError }}</p>
    @endif
</div>
