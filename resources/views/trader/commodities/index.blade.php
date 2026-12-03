<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold bg-trader-100 text-trader-800 rounded-full">
                        <x-ui.icon name="shopping-bag" class="w-3.5 h-3.5 text-trader-800" />
                        Mode Pedagang
                    </span>
                    <span class="text-neutral-500">&bull;</span>
                    <span class="text-xs text-neutral-500">Eksplorasi Pasar Panen Kontrak</span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Cari & Eksplorasi Komoditas') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Temukan komoditas pertanian terbuka milik petani lain untuk diajukan penawaran kontrak pra-panen.
                </p>
            </div>
            <div>
                <x-ui.button href="{{ route('trader.offers.index') }}" variant="secondary" size="lg"
                    icon="document-signed">
                    Tawaran Saya
                </x-ui.button>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 md:px-8 xl:px-20 space-y-6">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="bg-[#23834B]/10 border-l-4 border-success p-4 rounded-r-xl flex items-center gap-3">
                    <x-ui.icon name="check" class="w-5 h-5 text-success shrink-0" />
                    <p class="text-sm font-medium text-neutral-900">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-[#C43D3D]/10 border-l-4 border-error p-4 rounded-r-xl flex items-center gap-3">
                    <x-ui.icon name="exclamation" class="w-5 h-5 text-error shrink-0" />
                    <p class="text-sm font-medium text-error">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Filter & Search Card --}}
            <x-ui.card padding="p-6">
                <form method="GET" action="{{ route('trader.commodities.index') }}"
                    class="space-y-4 md:space-y-0 md:flex md:items-center md:gap-4">
                    <div class="flex-1 relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-500">
                            <x-ui.icon name="search" class="w-4 h-4 text-neutral-500" />
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama komoditas, lokasi, atau deskripsi..."
                            class="block w-full pl-10 pr-3 py-2 border border-neutral-200 rounded-[6px] font-sans text-sm text-neutral-900 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-brand-800 focus:border-brand-800" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-ui.checkbox name="available_only" value="1" :checked="request()->boolean('available_only')"
                            label="Hanya kapasitas tersedia" />

                        <x-ui.button type="submit" context="trader" size="lg" icon="search">
                            Cari
                        </x-ui.button>

                        @if (request()->hasAny(['search', 'available_only']))
                            <a href="{{ route('trader.commodities.index') }}"
                                class="text-xs text-neutral-500 hover:text-trader-800 underline">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </x-ui.card>

            {{-- Grid Komoditas --}}
            @if ($commodities->isEmpty())
                <x-ui.card padding="p-12" class="text-center">
                    <div
                        class="w-16 h-16 mx-auto mb-4 bg-trader-100 text-trader-800 rounded-full flex items-center justify-center">
                        <x-ui.icon name="search" class="w-8 h-8 text-trader-800" />
                    </div>
                    <h3 class="font-heading text-lg font-bold text-neutral-900">Tidak Ada Komoditas Ditemukan</h3>
                    <p class="text-sm text-neutral-700 mt-1 max-w-md mx-auto">
                        Saat ini belum ada komoditas terbuka milik petani lain yang sesuai dengan kriteria pencarian
                        Anda.
                    </p>
                    @if (request()->hasAny(['search', 'available_only']))
                        <div class="mt-4">
                            <a href="{{ route('trader.commodities.index') }}"
                                class="text-sm text-trader-800 hover:underline font-medium">
                                Lihat Seluruh Komoditas Terbuka
                            </a>
                        </div>
                    @endif
                </x-ui.card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($commodities as $commodity)
                        <x-ui.card padding="p-0"
                            class="hover:border-trader-500 transition flex flex-col justify-between overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-2 mb-3">
                                    <h3 class="font-heading font-bold text-lg text-neutral-900 line-clamp-1"
                                        title="{{ $commodity->name }}">
                                        {{ $commodity->name }}
                                    </h3>
                                    @if ($commodity->remaining_daily_capacity > 0)
                                        <x-ui.status-badge status="open" type="commodity" label="Tersedia"
                                            class="shrink-0" />
                                    @else
                                        <x-ui.status-badge status="closed" type="commodity" label="Kapasitas Penuh"
                                            class="shrink-0" />
                                    @endif
                                </div>

                                {{-- Informasi Petani --}}
                                <div
                                    class="text-xs text-neutral-500 mb-4 pb-3 border-b border-neutral-200 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <x-ui.icon name="user" class="w-3.5 h-3.5 text-neutral-500" />
                                        <span>Petani: <span
                                                class="font-semibold text-neutral-700">{{ $commodity->farmer->name }}</span></span>
                                    </div>
                                    @if ($commodity->farmer->phone)
                                        <span class="text-neutral-500 text-xs flex items-center gap-1 tabular-nums"
                                            title="Kontak Petani">
                                            <x-ui.icon name="phone-call" class="w-3 h-3 text-neutral-500" />
                                            {{ $commodity->farmer->phone }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Ringkasan Kapasitas & Tanggal Panen --}}
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="text-neutral-500 text-xs">Sisa Kapasitas Harian:</span>
                                        <span class="font-bold text-trader-800 tabular-nums">
                                            {{ number_format($commodity->remaining_daily_capacity, 2, ',', '.') }}
                                            {{ $commodity->unit }}/hari
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-neutral-500">
                                        <span>Kapasitas Awal:</span>
                                        <span
                                            class="tabular-nums">{{ number_format($commodity->initial_daily_capacity, 2, ',', '.') }}
                                            {{ $commodity->unit }}/hari</span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between pt-2 border-t border-neutral-200 text-xs">
                                        <span class="text-neutral-500">Est. Masuk Panen:</span>
                                        <span class="font-medium text-neutral-900">
                                            {{ \Carbon\Carbon::parse($commodity->estimated_harvest_date)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </div>

                                @if ($commodity->notes)
                                    <div class="mt-4 p-3 bg-neutral-50 border border-neutral-200 rounded-lg text-xs text-neutral-700 line-clamp-2"
                                        title="{{ $commodity->notes }}">
                                        {{ $commodity->notes }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 bg-neutral-50 border-t border-neutral-200 flex items-center justify-end">
                                <x-ui.button href="{{ route('trader.commodities.show', $commodity) }}" context="trader"
                                    size="md">
                                    Ajukan Tawaran &rarr;
                                </x-ui.button>
                            </div>
                        </x-ui.card>
                    @endforeach
                </div>

                @if ($commodities->hasPages())
                    <x-ui.card padding="p-4" class="flex justify-end">
                        <x-ui.pagination :paginator="$commodities" />
                    </x-ui.card>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
