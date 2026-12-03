<x-app-layout>
    <x-slot name="header">
        <div class="space-y-1.5">
            <x-ui.breadcrumb :items="[
                ['label' => 'Dashboard', 'href' => route('dashboard')],
                ['label' => 'Cari Komoditas', 'href' => route('trader.commodities.index')],
                ['label' => $commodity->name],
            ]" />
            <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                {{ __('Detail Komoditas & Ajukan Tawaran') }}
            </h2>
            <p class="text-sm text-neutral-700">
                Tinjau informasi hasil panen dan ajukan estimasi kapasitas harian serta harga acuan kontrak.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 md:px-8 space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Kiri: Informasi Komoditas & Petani --}}
                <div class="lg:col-span-1 space-y-6">
                    <x-ui.card padding="p-6" class="space-y-4">
                        <div class="border-b border-neutral-200 pb-4">
                            <x-ui.status-badge status="open" type="commodity" label="Komoditas Terbuka" class="mb-2" />
                            <h3 class="font-heading text-xl font-bold text-neutral-900">{{ $commodity->name }}</h3>
                            <p class="text-xs text-neutral-500 mt-1">Satuan: <span class="font-semibold text-neutral-700">{{ $commodity->unit }}</span></p>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="p-3 bg-trader-100 rounded-lg border border-trader-500/25">
                                <span class="text-xs text-trader-800 font-medium block">Sisa Kapasitas Harian Acuan:</span>
                                <span class="text-lg font-bold text-trader-800 tabular-nums">
                                    {{ number_format($commodity->remaining_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari
                                </span>
                                <span class="text-xs text-neutral-700 block mt-0.5 tabular-nums">
                                    dari total {{ number_format($commodity->initial_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari
                                </span>
                            </div>

                            <div class="flex justify-between text-xs py-1">
                                <span class="text-neutral-500">Estimasi Masuk Panen:</span>
                                <span class="font-semibold text-neutral-900">
                                    {{ \Carbon\Carbon::parse($commodity->estimated_harvest_date)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-neutral-200 text-xs space-y-2">
                            <span class="font-bold text-neutral-700 uppercase tracking-wider block">Petani Pemilik</span>
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-farmer-100 text-farmer-700 flex items-center justify-center font-bold">
                                    {{ substr($commodity->farmer->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-neutral-900">{{ $commodity->farmer->name }}</p>
                                    @if ($commodity->farmer->phone)
                                        <p class="text-neutral-500 tabular-nums">{{ $commodity->farmer->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($commodity->notes)
                            <div class="pt-4 border-t border-neutral-200 text-xs">
                                <span class="font-bold text-neutral-700 uppercase tracking-wider block mb-1">Catatan Tambahan Petani</span>
                                <p class="text-neutral-700 bg-neutral-50 border border-neutral-200 p-3 rounded-lg leading-relaxed">
                                    {{ $commodity->notes }}
                                </p>
                            </div>
                        @endif
                    </x-ui.card>
                </div>

                {{-- Kolom Kanan: Form Pengajuan Tawaran atau Status Tawaran Aktif --}}
                <div class="lg:col-span-2">
                    @if ($existingOffer)
                        <x-ui.card padding="p-6 sm:p-8" class="border-trader-500/40 space-y-6">
                            <div class="flex items-center gap-3 border-b border-neutral-200 pb-4">
                                <div class="p-3 bg-trader-100 text-trader-800 rounded-full">
                                    <x-ui.icon name="check" class="w-5 h-5 text-trader-800" />
                                </div>
                                <div>
                                    <h3 class="font-heading text-lg font-bold text-neutral-900">Anda Memiliki Tawaran Aktif</h3>
                                    <p class="text-xs text-neutral-500">Tawaran untuk komoditas ini telah dikirimkan sebelumnya.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 bg-neutral-50 rounded-lg border border-neutral-200">
                                    <span class="text-xs text-neutral-500 block">Kapasitas Harian Ditawarkan</span>
                                    <span class="text-lg font-bold text-neutral-900 tabular-nums">
                                        {{ number_format($existingOffer->offered_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari
                                    </span>
                                </div>
                                <div class="p-4 bg-neutral-50 rounded-lg border border-neutral-200">
                                    <span class="text-xs text-neutral-500 block">Estimasi Harga Ditawarkan</span>
                                    <span class="text-lg font-bold text-trader-800 tabular-nums">
                                        Rp {{ number_format($existingOffer->offered_price, 2, ',', '.') }}/{{ $commodity->unit }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-trader-100/60 border border-trader-500/20 rounded-lg text-xs">
                                <div>
                                    <span class="text-neutral-500 block mb-1">Status Tawaran Saat Ini:</span>
                                    <x-ui.status-badge
                                        :status="$existingOffer->status"
                                        :label="$existingOffer->status === 'approved' ? 'Disetujui Petani' : 'Menunggu Persetujuan'"
                                    />
                                </div>
                                <div>
                                    <x-ui.button href="{{ route('trader.offers.index') }}" context="trader" size="md">
                                        Kelola di Halaman Tawaran Saya &rarr;
                                    </x-ui.button>
                                </div>
                            </div>
                        </x-ui.card>
                    @else
                        <x-ui.card padding="p-6 sm:p-8" class="space-y-6">
                            <div>
                                <h3 class="font-heading text-lg font-bold text-neutral-900">Form Pengajuan Penawaran Kontrak</h3>
                                <p class="text-xs text-neutral-500 mt-1">
                                    Tentukan estimasi alokasi kapasitas panen harian yang Anda butuhkan dan harga acuan yang Anda ajukan kepada petani.
                                </p>
                            </div>

                            <div class="p-4 bg-[#B7791F]/10 rounded-lg border border-warning/30 text-xs text-neutral-900 space-y-1">
                                <span class="font-bold flex items-center gap-1.5 text-warning">
                                    <x-ui.icon name="info" class="w-4 h-4 text-warning" />
                                    Prinsip Penawaran Pra-Panen SI-TANI:
                                </span>
                                <p class="leading-relaxed text-neutral-700">
                                    Kapasitas harian dan harga yang diajukan hanyalah <strong>bahan pertimbangan awal</strong> bagi petani. Sesuai kesepakatan fleksibel agrikultur, tagihan akhir dihitung berdasarkan akumulasi pencatatan harian aktual saat panen berlangsung.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('trader.offers.store', $commodity) }}" class="space-y-5">
                                @csrf

                                <div>
                                    <x-ui.input
                                        label="{{ __('Estimasi Kapasitas Harian yang Dibutuhkan (' . $commodity->unit . '/hari)') }}"
                                        name="offered_daily_capacity"
                                        type="number"
                                        step="0.01"
                                        min="0.01"
                                        max="{{ $commodity->remaining_daily_capacity }}"
                                        :value="old('offered_daily_capacity')"
                                        placeholder="Contoh: 50.00"
                                        class="tabular-nums"
                                        required
                                        autofocus
                                    />
                                    <p class="mt-1 text-xs text-neutral-500">
                                        Maksimal <span class="font-semibold text-trader-800 tabular-nums">{{ number_format($commodity->remaining_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari</span> sesuai sisa kapasitas saat ini.
                                    </p>
                                </div>

                                <div>
                                    <x-ui.input
                                        label="{{ __('Estimasi Harga Penawaran Acuan (Rp per ' . $commodity->unit . ')') }}"
                                        name="offered_price"
                                        type="number"
                                        step="0.01"
                                        min="1"
                                        :value="old('offered_price')"
                                        placeholder="Contoh: 15000.00"
                                        class="tabular-nums"
                                        required
                                    />
                                    <p class="mt-1 text-xs text-neutral-500">
                                        Harga acuan awal kesepakatan (format nominal Rupiah).
                                    </p>
                                </div>

                                <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200">
                                    <x-ui.button href="{{ route('trader.commodities.index') }}" variant="secondary" size="lg">
                                        Batal
                                    </x-ui.button>
                                    <x-ui.button type="submit" context="trader" size="lg" icon="check">
                                        Kirim Penawaran Kontrak
                                    </x-ui.button>
                                </div>
                            </form>
                        </x-ui.card>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
