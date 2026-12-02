@props(['name'])

@php
    $sanitized = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string) $name);
    $path = public_path("icons/flaticon/fi-br-{$sanitized}.svg");

    $svg = is_file($path) ? file_get_contents($path) : '';

    if ($svg !== '') {
        // Ubah warna bawaan Flaticon (#374957) menjadi currentColor agar dikontrol via kelas text-*
        $svg = preg_replace('/fill="#374957"/i', 'fill="currentColor"', $svg);

        $customClass = (string) $attributes->get('class', '');
        $hasSizeClass = preg_match('/\b(w-|h-|size-)/', $customClass) === 1;
        $defaultClass = $hasSizeClass ? 'inline-block shrink-0' : 'inline-block shrink-0 w-4 h-4';

        $mergedAttributes = $attributes->merge([
            'class' => $defaultClass,
            'aria-hidden' => 'true',
        ]);

        // Hapus width/height bawaan pada tag pembuka <svg ...> saja agar kelas w-*/h-* berlaku penuh
        $svg = preg_replace_callback('/^<svg\b([^>]*)>/i', function (array $matches) use ($mergedAttributes): string {
            $cleaned = preg_replace('/\s+(width|height)="[^"]*"/i', '', $matches[1]);

            return '<svg' . $cleaned . ' ' . $mergedAttributes->toHtml() . '>';
        }, $svg, 1);
    }
@endphp

@if ($svg !== '')
    {!! $svg !!}
@endif
