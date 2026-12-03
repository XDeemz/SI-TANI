<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SI-TANI') }} — Sistem Pemesanan &amp; Rekapitulasi Hasil Tani</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#F5F7F4] text-[#202923] font-sans antialiased min-h-screen flex flex-col">
        <header class="bg-[#FFFFFF] border-b border-[#E4E8E3]">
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
            <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 space-y-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-7 space-y-4">
                        <div class="text-xs font-semibold uppercase tracking-wider text-[#205438]">
                            Sistem Informasi Pemesanan &amp; Rekapitulasi Hasil Tani
                        </div>

                        <h1 class="font-heading font-bold text-[32px] lg:text-[40px] leading-[1.2] text-[#202923]">
                            Kontrak Pra-Panen dan Pencatatan Setoran Harian
                        </h1>

                        <p class="text-[16px] text-[#46514A] leading-relaxed max-w-2xl">
                            Satu akun untuk mengelola penawaran kapasitas panen sebagai <strong>Petani</strong> maupun pencatatan realisasi harian dan tagihan sebagai <strong>Pedagang</strong>.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            @auth
                                <x-ui.button href="{{ url('/dashboard') }}" context="brand" size="lg" icon="arrow-right">
                                    Buka Dashboard
                                </x-ui.button>
                            @else
                                @if (Route::has('register'))
                                    <x-ui.button href="{{ route('register') }}" context="brand" size="lg" icon="user-add">
                                        Daftar Akun
                                    </x-ui.button>
                                @endif
                                <x-ui.button href="{{ route('login') }}" variant="secondary" size="lg">
                                    Masuk
                                </x-ui.button>
                            @endauth
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <x-ui.card padding="p-6" class="space-y-4">
                            <h2 class="font-heading font-bold text-base text-[#202923] pb-3 border-b border-[#E4E8E3]">
                                Ringkasan Alur Operasional
                            </h2>

                            <div class="space-y-3 text-xs">
                                <div class="p-3.5 rounded-[6px] bg-[#EAF0E2] border border-[#526F35]/20 space-y-1">
                                    <div class="flex items-center gap-2 font-bold text-[#526F35] uppercase tracking-wider">
                                        <x-ui.icon name="leaf" class="w-4 h-4 text-[#526F35]" />
                                        <span>Peran Petani (Penjual)</span>
                                    </div>
                                    <p class="text-[#46514A] leading-relaxed">
                                        Kelola komoditas &amp; kapasitas harian, tinjau tawaran masuk, pantau sheet setoran, dan konfirmasi pelunasan.
                                    </p>
                                </div>

                                <div class="p-3.5 rounded-[6px] bg-[#EAF2FA] border border-[#245C83]/20 space-y-1">
                                    <div class="flex items-center gap-2 font-bold text-[#245C83] uppercase tracking-wider">
                                        <x-ui.icon name="shopping-bag" class="w-4 h-4 text-[#245C83]" />
                                        <span>Peran Pedagang (Pembeli)</span>
                                    </div>
                                    <p class="text-[#46514A] leading-relaxed">
                                        Cari komoditas terbuka, ajukan tawaran acuan, jalankan periode rekap, dan catat bobot serta harga aktual harian.
                                    </p>
                                </div>
                            </div>
                        </x-ui.card>
                    </div>
                </div>

                <div class="border-t border-[#E4E8E3] pt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2 text-sm font-heading font-semibold text-[#202923]">
                            <x-ui.icon name="box" class="w-4 h-4 text-[#526F35]" />
                            <span>Ruang Rekap Terisolasi</span>
                        </div>
                        <p class="text-sm text-[#46514A]">
                            Setiap pasangan 1 Petani &ndash; 1 Pedagang memiliki ruang pencatatan dan total tagihan terpisah.
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2 text-sm font-heading font-semibold text-[#202923]">
                            <x-ui.icon name="list-check" class="w-4 h-4 text-[#245C83]" />
                            <span>Lembar Rekap Harian (Sheet)</span>
                        </div>
                        <p class="text-sm text-[#46514A]">
                            Pencatatan bobot aktual dan harga pasar per tanggal transaksi dengan presisi dua desimal.
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2 text-sm font-heading font-semibold text-[#202923]">
                            <x-ui.icon name="print" class="w-4 h-4 text-[#205438]" />
                            <span>Nota Resmi Siap Cetak</span>
                        </div>
                        <p class="text-sm text-[#46514A]">
                            Konfirmasi pelunasan non-integrasi beserta nota resmi siap cetak untuk arsip transaksi.
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-[#E4E8E3] bg-[#FFFFFF] py-5">
            <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#737D75]">
                <span>&copy; {{ date('Y') }} SI-TANI</span>
                <span>Pembayaran Non-Integrasi (Tunai / Rekening / QRIS)</span>
            </div>
        </footer>
    </body>
</html>
