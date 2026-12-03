<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Halaman Utama') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-1">
                    Kelola seluruh aktivitas panen dan pemesanan Anda dalam satu akun terpadu.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 space-y-6">

            {{-- Pengingat Kelengkapan Profil (F-02) --}}
            @if ($profileIncomplete)
                <div class="bg-[#B7791F]/10 border-l-4 border-warning p-4 rounded-r-xl">
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 text-warning mt-0.5">
                            <x-ui.icon name="exclamation" class="w-5 h-5 text-warning" />
                        </div>
                        <div class="flex-1 md:flex md:justify-between md:items-center gap-4">
                            <div>
                                <h3 class="font-heading text-sm font-semibold text-neutral-900">
                                    Informasi Profil Belum Lengkap
                                </h3>
                                <p class="text-sm text-neutral-700 mt-1">
                                    @if (empty($user->phone) && empty($user->payment_info))
                                        Nomor telepon/WhatsApp dan informasi rekening/instruksi pembayaran (QRIS) belum
                                        diisi. Lengkapi agar proses transaksi rekap dan pembayaran berjalan lancar.
                                    @elseif(empty($user->phone))
                                        Nomor telepon/WhatsApp belum diisi. Lengkapi untuk memudahkan koordinasi setoran
                                        hasil panen.
                                    @else
                                        Informasi rekening / pembayaran QRIS belum diisi. Data ini dibutuhkan saat Anda
                                        bertindak sebagai Petani penerima pembayaran.
                                    @endif
                                </p>
                            </div>
                            <div class="mt-3 md:mt-0 shrink-0">
                                <x-ui.button href="{{ route('profile.edit') }}" context="brand" size="md"
                                    icon="user">
                                    Lengkapi Profil &rarr;
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Kartu Ringkasan Akun --}}
            <x-ui.card padding="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">
                            Selamat Datang, {{ $user->name }}!
                        </h3>
                        <p class="text-sm text-neutral-700 mt-0.5">
                            Email: <span class="font-medium text-neutral-900">{{ $user->email }}</span>
                            @if ($user->phone)
                                &bull; Kontak: <span
                                    class="font-medium text-neutral-900 tabular-nums">{{ $user->phone }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-ui.button href="{{ route('profile.edit') }}" variant="secondary" size="md"
                            icon="user">
                            Pengaturan Profil
                        </x-ui.button>
                    </div>
                </div>
            </x-ui.card>

            {{-- Grid Panel Kontekstual: Petani vs Pedagang --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- PANEL MODE SEBAGAI PETANI (Olive #526F35 / #EAF0E2) --}}
                <div
                    class="bg-neutral-0 rounded-xl border border-neutral-200 flex flex-col justify-between overflow-hidden">
                    <div>
                        {{-- Panel Header --}}
                        <div class="bg-farmer-700 p-5 text-white">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-white/15 rounded-lg shrink-0">
                                    <x-ui.icon name="leaf" class="w-6 h-6 text-white" />
                                </div>
                                <div>
                                    <span
                                        class="inline-block px-2.5 py-0.5 text-xs font-semibold bg-farmer-100 text-farmer-700 rounded-full mb-1">
                                        Mode Sebagai Petani
                                    </span>
                                    <h3 class="font-heading font-bold text-lg text-white">Kelola Panen &amp; Penjualan
                                    </h3>
                                </div>
                            </div>
                            <p class="text-xs text-farmer-100 mt-2 leading-relaxed">
                                Unggah komoditas hasil panen, pantau sisa kapasitas harian, dan setujui tawaran kontrak
                                dari pedagang.
                            </p>
                        </div>

                        {{-- Panel Content --}}
                        <div class="p-6 space-y-4">
                            {{-- Komoditas Saya --}}
                            <div
                                class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 hover:bg-farmer-100/50 hover:border-farmer-500/40 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <h4
                                        class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="box" class="w-4 h-4 text-farmer-700" />
                                        <span>Komoditas Saya</span>
                                    </h4>
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-farmer-100 text-farmer-700 tabular-nums">
                                        {{ $farmerStats['my_commodities_count'] }} Terdaftar
                                    </span>
                                </div>
                                <p class="text-xs text-neutral-700 mb-3">
                                    Daftar komoditas agrikultur milik Anda beserta status ketersediaan dan sisa
                                    kapasitas harian.
                                </p>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-ui.button href="{{ route('farmer.commodities.index') }}" context="farmer"
                                        size="sm">
                                        Buka Komoditas Saya &rarr;
                                    </x-ui.button>
                                    <x-ui.button href="{{ route('farmer.commodities.create') }}" variant="secondary"
                                        size="sm" icon="plus">
                                        Tambah Baru
                                    </x-ui.button>
                                </div>
                            </div>

                            {{-- Tawaran Masuk --}}
                            <div
                                class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 hover:bg-farmer-100/50 hover:border-farmer-500/40 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <h4
                                        class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="document" class="w-4 h-4 text-farmer-700" />
                                        <span>Tawaran Masuk</span>
                                    </h4>
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#B7791F]/15 text-warning tabular-nums">
                                        {{ $farmerStats['pending_offers_count'] }} Menunggu
                                    </span>
                                </div>
                                <p class="text-xs text-neutral-700 mb-3">
                                    Penawaran estimasi kapasitas harian dan harga dari pedagang yang membutuhkan
                                    persetujuan Anda.
                                </p>
                                <x-ui.button href="{{ route('farmer.offers.index') }}" context="farmer" size="sm">
                                    Tinjau Tawaran Masuk &rarr;
                                </x-ui.button>
                            </div>

                            {{-- Rekap Aktif Petani --}}
                            <div
                                class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 hover:bg-farmer-100/50 hover:border-farmer-500/40 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <h4
                                        class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="list-check" class="w-4 h-4 text-farmer-700" />
                                        <span>Rekap Aktif</span>
                                    </h4>
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-farmer-100 text-farmer-700 tabular-nums">
                                        {{ $farmerStats['active_recaps_count'] }} Berjalan
                                    </span>
                                </div>
                                <p class="text-xs text-neutral-700 mb-3">
                                    Pantau realisasi setoran harian dan akumulasi tagihan dari pedagang mitra secara
                                    transparan.
                                </p>
                                <x-ui.button href="{{ route('rekap.index') }}" context="farmer" size="sm">
                                    Buka Ruang Rekap &rarr;
                                </x-ui.button>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Footer --}}
                    <div
                        class="px-6 py-3.5 bg-farmer-100 border-t border-neutral-200 text-xs text-farmer-700 flex items-center justify-between">
                        <span>Fitur aktif saat Anda mengunggah komoditas.</span>
                        <span class="font-semibold">Modul Petani</span>
                    </div>
                </div>

                {{-- PANEL MODE SEBAGAI PEDAGANG (Blue #245C83 / #EAF2FA) --}}
                <div
                    class="bg-neutral-0 rounded-xl border border-neutral-200 flex flex-col justify-between overflow-hidden">
                    <div>
                        {{-- Panel Header --}}
                        <div class="bg-trader-800 p-5 text-white">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-white/15 rounded-lg shrink-0">
                                    <x-ui.icon name="shopping-bag" class="w-6 h-6 text-white" />
                                </div>
                                <div>
                                    <span
                                        class="inline-block px-2.5 py-0.5 text-xs font-semibold bg-trader-100 text-trader-800 rounded-full mb-1">
                                        Mode Sebagai Pedagang
                                    </span>
                                    <h3 class="font-heading font-bold text-lg text-white">Pemesanan &amp; Rekap Harian
                                    </h3>
                                </div>
                            </div>
                            <p class="text-xs text-trader-100 mt-2 leading-relaxed">
                                Temukan komoditas terbuka milik petani lain, ajukan tawaran kontrak, dan catat realisasi
                                bobot harian.
                            </p>
                        </div>

                        {{-- Panel Content --}}
                        <div class="p-6 space-y-4">
                            {{-- Cari Komoditas --}}
                            <div
                                class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 hover:bg-trader-100/50 hover:border-trader-500/40 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <h4
                                        class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="search" class="w-4 h-4 text-trader-800" />
                                        <span>Cari Komoditas</span>
                                    </h4>
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-trader-100 text-trader-800 tabular-nums">
                                        {{ $traderStats['available_commodities_count'] }} Tersedia
                                    </span>
                                </div>
                                <p class="text-xs text-neutral-700 mb-3">
                                    Eksplorasi komoditas berstatus buka milik petani lain untuk diajukan penawaran
                                    pra-panen.
                                </p>
                                <x-ui.button href="{{ route('trader.commodities.index') }}" context="trader"
                                    size="sm">
                                    Eksplorasi Komoditas &rarr;
                                </x-ui.button>
                            </div>

                            {{-- Tawaran Saya --}}
                            <div
                                class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 hover:bg-trader-100/50 hover:border-trader-500/40 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <h4
                                        class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="document-signed" class="w-4 h-4 text-trader-800" />
                                        <span>Tawaran Saya</span>
                                    </h4>
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-trader-100 text-trader-800 tabular-nums">
                                        {{ $traderStats['my_offers_count'] }} Diajukan
                                    </span>
                                </div>
                                <p class="text-xs text-neutral-700 mb-3">
                                    Pantau penawaran pra-panen yang telah Anda ajukan kepada para petani mitra.
                                </p>
                                <x-ui.button href="{{ route('trader.offers.index') }}" context="trader"
                                    size="sm">
                                    Lihat Tawaran Saya &rarr;
                                </x-ui.button>
                            </div>

                            {{-- Rekap Aktif --}}
                            <div
                                class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 hover:bg-trader-100/50 hover:border-trader-500/40 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <h4
                                        class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="list-check" class="w-4 h-4 text-trader-800" />
                                        <span>Rekap Aktif</span>
                                    </h4>
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-trader-100 text-trader-800 tabular-nums">
                                        {{ $traderStats['active_recaps_count'] }} Berjalan
                                    </span>
                                </div>
                                <p class="text-xs text-neutral-700 mb-3">
                                    Ruang pencatatan harian bertahap bergaya lembar kerja (<em>sheet</em>) untuk kontrak
                                    panen yang sedang berlangsung.
                                </p>
                                <x-ui.button href="{{ route('rekap.index') }}" context="trader" size="sm">
                                    Buka Ruang Rekap &rarr;
                                </x-ui.button>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Footer --}}
                    <div
                        class="px-6 py-3.5 bg-trader-100 border-t border-neutral-200 text-xs text-trader-800 flex items-center justify-between">
                        <span>Fitur aktif saat Anda menawar komoditas milik pengguna lain.</span>
                        <span class="font-semibold">Modul Pedagang</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
