<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SI-TANI') }} — Pemesanan & Rekap Harian Hasil Tani</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-neutral-50 text-neutral-900 font-sans antialiased min-h-screen flex flex-col">
        <header class="bg-neutral-0 border-b border-neutral-200">
            <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 h-16 flex items-center justify-between gap-4">
                <a href="/" class="flex items-center">
                    <img src="{{ asset('images/logo/Horizontal_Emerald.png') }}" alt="SI-TANI" class="h-9 w-auto">
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <x-ui.button href="{{ url('/dashboard') }}" context="brand" size="md" icon="home">
                                Dashboard
                            </x-ui.button>
                        @else
                            <x-ui.button href="{{ route('login') }}" variant="secondary" size="md">
                                Masuk
                            </x-ui.button>
                            @if (Route::has('register'))
                                <x-ui.button href="{{ route('register') }}" context="brand" size="md">
                                    Daftar Akun
                                </x-ui.button>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <main class="flex-1 py-12 lg:py-16">
            <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 space-y-12">
                {{-- Hero --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-900">
                            <x-ui.icon name="leaf" class="w-3.5 h-3.5 text-brand-800" />
                            Sistem Informasi Pemesanan &amp; Rekapitulasi Harian Hasil Tani
                        </span>

                        <h1 class="font-heading font-bold text-[32px] lg:text-[40px] leading-[1.2] text-neutral-900">
                            Kontrak Pra-Panen Fleksibel &amp; Pencatatan Harian Transparan
                        </h1>

                        <p class="text-[16px] text-neutral-700 leading-relaxed max-w-2xl">
                            SI-TANI menjembatani <strong>Petani</strong> dan <strong>Pedagang</strong> dalam satu akun terpadu. Penawaran awal menjadi acuan kapasitas, sementara tagihan akhir dihitung akurat berdasarkan akumulasi realisasi setoran harian.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            @auth
                                <x-ui.button href="{{ url('/dashboard') }}" context="brand" size="lg" icon="arrow-right">
                                    Buka Dashboard
                                </x-ui.button>
                            @else
                                @if (Route::has('register'))
                                    <x-ui.button href="{{ route('register') }}" context="brand" size="lg" icon="user-add">
                                        Mulai Sekarang
                                    </x-ui.button>
                                @endif
                                <x-ui.button href="{{ route('login') }}" variant="secondary" size="lg">
                                    Masuk ke Akun
                                </x-ui.button>
                            @endauth
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <x-ui.card padding="p-6" class="space-y-4">
                            <div class="flex items-center gap-3 pb-4 border-b border-neutral-200">
                                <div class="w-10 h-10 rounded-lg bg-brand-100 text-brand-800 flex items-center justify-center shrink-0">
                                    <x-ui.icon name="receipt" class="w-5 h-5 text-brand-800" />
                                </div>
                                <div>
                                    <h2 class="font-heading font-bold text-base text-neutral-900">Satu Akun, Peran Kontekstual</h2>
                                    <p class="text-xs text-neutral-500">Berpindah peran sesuai kepemilikan transaksi</p>
                                </div>
                            </div>

                            <div class="p-4 rounded-lg bg-farmer-100 border border-farmer-500/25 space-y-1">
                                <div class="flex items-center gap-2 text-xs font-bold text-farmer-700 uppercase tracking-wider">
                                    <x-ui.icon name="leaf" class="w-4 h-4 text-farmer-700" />
                                    <span>Konteks Petani (Penjual)</span>
                                </div>
                                <p class="text-xs text-neutral-700 leading-relaxed">
                                    Unggah komoditas, tinjau tawaran multi-pedagang, pantau sheet harian secara transparan, dan konfirmasi pelunasan.
                                </p>
                            </div>

                            <div class="p-4 rounded-lg bg-trader-100 border border-trader-500/25 space-y-1">
                                <div class="flex items-center gap-2 text-xs font-bold text-trader-800 uppercase tracking-wider">
                                    <x-ui.icon name="shopping-bag" class="w-4 h-4 text-trader-800" />
                                    <span>Konteks Pedagang (Pembeli)</span>
                                </div>
                                <p class="text-xs text-neutral-700 leading-relaxed">
                                    Eksplorasi komoditas terbuka, ajukan tawaran pra-panen, kelola siklus periode, dan catat realisasi bobot harian.
                                </p>
                            </div>
                        </x-ui.card>
                    </div>
                </div>

                {{-- 3 Keunggulan Utama --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <x-ui.card padding="p-6" class="space-y-2">
                        <div class="w-9 h-9 rounded-lg bg-farmer-100 text-farmer-700 flex items-center justify-center">
                            <x-ui.icon name="box" class="w-5 h-5 text-farmer-700" />
                        </div>
                        <h3 class="font-heading font-semibold text-lg text-neutral-900">Isolasi Ruang Rekap</h3>
                        <p class="text-sm text-neutral-700 leading-relaxed">
                            Setiap pasangan 1 Petani &ndash; 1 Pedagang memiliki ruang rekap dan nota terpisah yang rapi.
                        </p>
                    </x-ui.card>

                    <x-ui.card padding="p-6" class="space-y-2">
                        <div class="w-9 h-9 rounded-lg bg-trader-100 text-trader-800 flex items-center justify-center">
                            <x-ui.icon name="list-check" class="w-5 h-5 text-trader-800" />
                        </div>
                        <h3 class="font-heading font-semibold text-lg text-neutral-900">Pencatatan Sheet Harian</h3>
                        <p class="text-sm text-neutral-700 leading-relaxed">
                            Input bobot bersih dan harga aktual per tanggal dengan perhitungan subtotal presisi 2 desimal.
                        </p>
                    </x-ui.card>

                    <x-ui.card padding="p-6" class="space-y-2">
                        <div class="w-9 h-9 rounded-lg bg-brand-100 text-brand-800 flex items-center justify-center">
                            <x-ui.icon name="print" class="w-5 h-5 text-brand-800" />
                        </div>
                        <h3 class="font-heading font-semibold text-lg text-neutral-900">Nota Resmi Siap Cetak</h3>
                        <p class="text-sm text-neutral-700 leading-relaxed">
                            Ringkasan tagihan final, status pelunasan non-integrasi, dan dokumen nota resmi siap cetak/PDF.
                        </p>
                    </x-ui.card>
                </div>
            </div>
        </main>

        <footer class="border-t border-neutral-200 bg-neutral-0 py-5">
            <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-neutral-500">
                <span>&copy; {{ date('Y') }} SI-TANI &bull; Sistem Pemesanan &amp; Rekapitulasi Hasil Tani</span>
                <span>Pembayaran Tunai / Transfer / QRIS Non-Integrasi</span>
            </div>
        </footer>
    </body>
</html>
