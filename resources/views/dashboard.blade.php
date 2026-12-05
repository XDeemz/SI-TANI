<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                {{ __('Dashboard Kontekstual') }}
            </h2>
            <span class="inline-flex items-center gap-2 bg-brand-100 border border-brand-600/25 text-brand-900 text-xs px-3 py-1 rounded-full font-medium">
                <span class="w-2 h-2 rounded-full bg-brand-800"></span>
                Satu Akun: Peran Ganda
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 space-y-6">

            {{-- Pengingat Kelengkapan Profil (F-02) --}}
            @if ($profileIncomplete)
                <div class="bg-[#B7791F]/10 border-l-4 border-warning p-4 rounded-r-xl">
                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <div class="flex items-start gap-3">
                            <x-ui.icon name="exclamation" class="w-5 h-5 text-warning shrink-0 mt-0.5" />
                            <div>
                                <h3 class="font-heading text-sm font-semibold text-neutral-900">
                                    Informasi Profil Belum Lengkap
                                </h3>
                                <p class="text-xs text-neutral-700 mt-0.5">
                                    @if(empty($user->phone) && empty($user->payment_info))
                                        Nomor telepon dan informasi pembayaran belum diisi.
                                    @elseif(empty($user->phone))
                                        Nomor telepon/WhatsApp belum diisi.
                                    @else
                                        Informasi rekening/QRIS belum diisi.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <x-ui.button href="{{ route('profile.edit') }}" context="brand" size="md" icon="user">
                            Lengkapi Profil &rarr;
                        </x-ui.button>
                    </div>
                </div>
            @endif

            {{-- Kartu Ringkasan Akun --}}
            <x-ui.card padding="p-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">
                            {{ $user->name }}
                        </h3>
                        <p class="text-sm text-neutral-700 mt-0.5">
                            <span class="font-medium text-neutral-900">{{ $user->email }}</span>
                            @if($user->phone)
                                &bull; <span class="font-medium text-neutral-900 tabular-nums">{{ $user->phone }}</span>
                            @endif
                        </p>
                    </div>
                    <x-ui.button href="{{ route('profile.edit') }}" variant="secondary" size="md" icon="user">
                        Pengaturan Profil
                    </x-ui.button>
                </div>
            </x-ui.card>

            {{-- Grid Panel Kontekstual: Petani vs Pedagang --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- PANEL MODE SEBAGAI PETANI --}}
                <div class="bg-neutral-0 rounded-xl border border-neutral-200 flex flex-col justify-between overflow-hidden">
                    <div>
                        <div class="bg-farmer-700 px-6 py-4 text-white flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white/15 rounded-lg shrink-0">
                                    <x-ui.icon name="leaf" class="w-5 h-5 text-white" />
                                </div>
                                <div>
                                    <span class="inline-block px-2 py-0.5 text-[11px] font-semibold bg-farmer-100 text-farmer-700 rounded-full mb-1">
                                        Mode Sebagai Petani
                                    </span>
                                    <h3 class="font-heading font-bold text-base text-white">Panen &amp; Penjualan</h3>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-3.5">
                            <div class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="box" class="w-4 h-4 text-farmer-700" />
                                        <span>Komoditas Saya</span>
                                    </h4>
                                    <span class="text-xs font-semibold text-farmer-700 tabular-nums mt-1 block">
                                        {{ $farmerStats['my_commodities_count'] }} Terdaftar
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <x-ui.button href="{{ route('farmer.commodities.index') }}" context="farmer" size="sm">
                                        Buka &rarr;
                                    </x-ui.button>
                                    <x-ui.button href="{{ route('farmer.commodities.create') }}" variant="secondary" size="sm" icon="plus">
                                        Baru
                                    </x-ui.button>
                                </div>
                            </div>

                            <div class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="document" class="w-4 h-4 text-farmer-700" />
                                        <span>Tawaran Masuk</span>
                                    </h4>
                                    <span class="text-xs font-semibold text-warning tabular-nums mt-1 block">
                                        {{ $farmerStats['pending_offers_count'] }} Menunggu
                                    </span>
                                </div>
                                <x-ui.button href="{{ route('farmer.offers.index') }}" context="farmer" size="sm">
                                    Tinjau &rarr;
                                </x-ui.button>
                            </div>

                            <div class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="list-check" class="w-4 h-4 text-farmer-700" />
                                        <span>Rekap Aktif</span>
                                    </h4>
                                    <span class="text-xs font-semibold text-farmer-700 tabular-nums mt-1 block">
                                        {{ $farmerStats['active_recaps_count'] }} Berjalan
                                    </span>
                                </div>
                                <x-ui.button href="{{ route('rekap.index') }}" context="farmer" size="sm">
                                    Buka Rekap &rarr;
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL MODE SEBAGAI PEDAGANG --}}
                <div class="bg-neutral-0 rounded-xl border border-neutral-200 flex flex-col justify-between overflow-hidden">
                    <div>
                        <div class="bg-trader-800 px-6 py-4 text-white flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white/15 rounded-lg shrink-0">
                                    <x-ui.icon name="shopping-bag" class="w-5 h-5 text-white" />
                                </div>
                                <div>
                                    <span class="inline-block px-2 py-0.5 text-[11px] font-semibold bg-trader-100 text-trader-800 rounded-full mb-1">
                                        Mode Sebagai Pedagang
                                    </span>
                                    <h3 class="font-heading font-bold text-base text-white">Pemesanan &amp; Rekap Harian</h3>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-3.5">
                            <div class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="search" class="w-4 h-4 text-trader-800" />
                                        <span>Cari Komoditas</span>
                                    </h4>
                                    <span class="text-xs font-semibold text-trader-800 tabular-nums mt-1 block">
                                        {{ $traderStats['available_commodities_count'] }} Tersedia
                                    </span>
                                </div>
                                <x-ui.button href="{{ route('trader.commodities.index') }}" context="trader" size="sm">
                                    Eksplorasi &rarr;
                                </x-ui.button>
                            </div>

                            <div class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="document-signed" class="w-4 h-4 text-trader-800" />
                                        <span>Tawaran Saya</span>
                                    </h4>
                                    <span class="text-xs font-semibold text-trader-800 tabular-nums mt-1 block">
                                        {{ $traderStats['my_offers_count'] }} Diajukan
                                    </span>
                                </div>
                                <x-ui.button href="{{ route('trader.offers.index') }}" context="trader" size="sm">
                                    Lihat &rarr;
                                </x-ui.button>
                            </div>

                            <div class="p-4 rounded-lg border border-neutral-200 bg-neutral-50 flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="font-heading font-semibold text-neutral-900 text-sm flex items-center gap-2">
                                        <x-ui.icon name="list-check" class="w-4 h-4 text-trader-800" />
                                        <span>Rekap Aktif</span>
                                    </h4>
                                    <span class="text-xs font-semibold text-trader-800 tabular-nums mt-1 block">
                                        {{ $traderStats['active_recaps_count'] }} Berjalan
                                    </span>
                                </div>
                                <x-ui.button href="{{ route('rekap.index') }}" context="trader" size="sm">
                                    Buka Rekap &rarr;
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
