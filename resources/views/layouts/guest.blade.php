<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-neutral-900 antialiased bg-neutral-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4 md:px-8 xl:px-20 bg-neutral-50">
            <div>
                <a href="/" class="inline-flex items-center justify-center">
                    <img src="{{ asset('images/logo/Vertical_Emerald.png') }}" alt="SI-TANI" class="h-24 w-auto">
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-neutral-0 border border-neutral-200 shadow-sm overflow-hidden rounded-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
