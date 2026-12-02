@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-neutral-200 focus:border-brand-800 focus:ring-brand-800 rounded-[6px] font-sans text-neutral-900 placeholder-neutral-500 shadow-sm']) }}>
