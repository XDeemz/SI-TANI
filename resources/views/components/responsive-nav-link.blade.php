@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-brand-800 text-start text-base font-medium text-brand-900 bg-brand-100 focus:outline-none focus:text-brand-900 focus:bg-brand-100 focus:border-brand-900 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-neutral-700 hover:text-neutral-900 hover:bg-neutral-50 hover:border-neutral-200 focus:outline-none focus:text-neutral-900 focus:bg-neutral-50 focus:border-neutral-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
