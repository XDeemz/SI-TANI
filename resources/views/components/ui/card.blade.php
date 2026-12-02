@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => "bg-neutral-0 border border-neutral-200 rounded-xl {$padding}"]) }}>
    {{ $slot }}
</div>
