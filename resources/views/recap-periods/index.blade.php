<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold bg-brand-100 text-brand-900 rounded-full">
                        <x-ui.icon name="list-check" class="w-3.5 h-3.5 text-brand-800" />
                        Modul Rekapitulasi
                    </span>
                    <span class="text-neutral-500">&bull;</span>
                    <span class="text-xs text-neutral-500">Tampilan Sheet Terpisah per Pasangan Kontrak</span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Ruang Rekapitulasi Kontrak') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Kelola dan pantau lembar pencatatan setoran panen harian yang terisolasi untuk setiap pasangan (1
                    Petani &ndash; 1 Pedagang).
                </p>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.button href="{{ route('dashboard') }}" variant="secondary" size="md" icon="arrow-left">
                    Dashboard
                </x-ui.button>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ activeTab: '{{ $traderRecaps->isNotEmpty() ? 'trader' : ($farmerRecaps->isNotEmpty() ? 'farmer' : 'trader') }}' }">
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

            {{-- Tab Switcher Kontekstual (Segmented Pills) --}}
            <div class="inline-flex flex-wrap items-center gap-1 bg-[#E4E8E3] rounded-[6px] p-1 w-full sm:w-auto">
                <button type="button" @click="activeTab = 'trader'"
                    :class="activeTab === 'trader' ? 'bg-[#FFFFFF] text-[#202923] shadow-sm' :
                        'text-[#46514A] hover:text-[#202923]'"
                    class="flex-1 sm:flex-initial py-2 px-4 rounded-[4px] font-sans font-medium text-sm transition flex items-center justify-center gap-2">
                    <x-ui.icon name="shopping-bag" class="w-4 h-4 text-trader-800" />
                    <span>Sebagai Pedagang</span>
                    <span
                        :class="activeTab === 'trader' ? 'bg-[#205438] text-[#FFFFFF]' : 'bg-[#737D75]/20 text-[#46514A]'"
                        class="text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums">
                        {{ $traderRecaps->count() }} Ruang
                    </span>
                </button>

                <button type="button" @click="activeTab = 'farmer'"
                    :class="activeTab === 'farmer' ? 'bg-[#FFFFFF] text-[#202923] shadow-sm' :
                        'text-[#46514A] hover:text-[#202923]'"
                    class="flex-1 sm:flex-initial py-2 px-4 rounded-[4px] font-sans font-medium text-sm transition flex items-center justify-center gap-2">
                    <x-ui.icon name="leaf" class="w-4 h-4 text-farmer-700" />
                    <span>Sebagai Petani</span>
                    <span
                        :class="activeTab === 'farmer' ? 'bg-[#205438] text-[#FFFFFF]' : 'bg-[#737D75]/20 text-[#46514A]'"
                        class="text-[11px] px-2 py-0.5 rounded-full font-semibold tabular-nums">
                        {{ $farmerRecaps->count() }} Ruang
                    </span>
                </button>
            </div>

            {{-- TAB: SEBAGAI PEDAGANG (BLUE #245C83 / #EAF2FA) --}}
            <div x-show="activeTab === 'trader'" class="space-y-6">
                <div
                    class="bg-trader-100 border border-trader-500/25 rounded-xl p-4 flex items-start gap-3 text-neutral-900">
                    <div class="p-2 bg-neutral-0 text-trader-800 rounded-lg shrink-0 border border-trader-500/20">
                        <x-ui.icon name="info" class="w-4 h-4 text-trader-800" />
                    </div>
                    <div class="text-xs leading-relaxed">
                        <span class="font-bold text-sm block mb-0.5 text-trader-800">Peran Anda: Pedagang</span>
                        Pada ruang rekap berikut, Anda bertindak sebagai pembeli. Anda memiliki wewenang untuk
                        <strong>memulai periode</strong>, <strong>mengisi baris setoran panen harian (sheet)</strong>,
                        dan <strong>mengakhiri periode</strong> untuk mengunci tagihan akhir.
                    </div>
                </div>

                @if ($traderRecaps->isEmpty())
                    <x-ui.card padding="p-12" class="text-center">
                        <div
                            class="w-16 h-16 mx-auto mb-4 bg-trader-100 text-trader-800 rounded-full flex items-center justify-center">
                            <x-ui.icon name="document" class="w-8 h-8 text-trader-800" />
                        </div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">Belum Ada Ruang Rekap Sebagai
                            Pedagang</h3>
                        <p class="text-sm text-neutral-700 mt-1 max-w-md mx-auto">
                            Ruang rekapitulasi akan otomatis dibuat begitu penawaran kontrak yang Anda ajukan disetujui
                            oleh petani pemilik komoditas.
                        </p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <x-ui.button href="{{ route('trader.commodities.index') }}" context="trader" size="lg">
                                Eksplorasi Komoditas &rarr;
                            </x-ui.button>
                            <x-ui.button href="{{ route('trader.offers.index') }}" variant="secondary" size="lg">
                                Cek Tawaran Saya
                            </x-ui.button>
                        </div>
                    </x-ui.card>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($traderRecaps as $period)
                            <x-ui.card padding="p-0"
                                class="overflow-hidden flex flex-col justify-between border-t-4 border-t-trader-800 hover:border-trader-500 transition">
                                <div class="p-5">
                                    <div class="flex items-start justify-between gap-2 mb-3">
                                        <div>
                                            <h3 class="font-heading font-bold text-neutral-900 text-base leading-tight">
                                                {{ $period->commodity->name }}
                                            </h3>
                                            <span class="text-xs text-neutral-500 font-medium">
                                                Satuan: {{ $period->commodity->unit }}
                                            </span>
                                            @if ($period->started_at)
                                                <div class="text-[11px] text-neutral-500 mt-0.5">
                                                    Dimulai: {{ $period->started_at->translatedFormat('d M Y') }}
                                                </div>
                                            @endif
                                        </div>

                                        <x-ui.status-badge :status="$period->status" :label="$period->statusLabel()" class="shrink-0" />
                                    </div>

                                    <div
                                        class="bg-neutral-50 rounded-lg p-3 space-y-1.5 text-xs border border-neutral-200 mb-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-neutral-500">Petani:</span>
                                            <span class="font-semibold text-neutral-900 flex items-center gap-1.5">
                                                <x-ui.icon name="leaf" class="w-3.5 h-3.5 text-farmer-700" />
                                                <span>{{ $period->farmer->name }}</span>
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-neutral-500">Pedagang:</span>
                                            <span class="font-semibold text-trader-800 flex items-center gap-1.5">
                                                <x-ui.icon name="shopping-bag" class="w-3.5 h-3.5 text-trader-800" />
                                                <span>{{ $period->trader->name }} (Anda)</span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                                        <div class="bg-trader-100/70 p-2.5 rounded-lg border border-trader-500/20">
                                            <span class="text-neutral-700 block text-[11px]">Kapasitas Terkunci:</span>
                                            <span class="font-bold text-trader-800 text-sm mt-0.5 block tabular-nums">
                                                {{ number_format($period->locked_capacity, 2, ',', '.') }}
                                                {{ $period->commodity->unit }}/hari
                                            </span>
                                        </div>
                                        <div class="bg-brand-100/70 p-2.5 rounded-lg border border-brand-600/20">
                                            <span class="text-neutral-700 block text-[11px]">Total Akumulasi:</span>
                                            <span class="font-bold text-brand-900 text-sm mt-0.5 block tabular-nums">
                                                {{ \App\Models\RecapPeriod::formatRupiah($period->total_amount) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="px-5 py-3.5 bg-neutral-50 border-t border-neutral-200 flex items-center justify-between">
                                    <span class="text-[11px] text-neutral-500 tabular-nums">
                                        ID Kontrak #{{ $period->id }}
                                    </span>
                                    <x-ui.button href="{{ route('rekap.show', $period) }}" context="trader"
                                        size="sm">
                                        Buka Ruang Rekap &rarr;
                                    </x-ui.button>
                                </div>
                            </x-ui.card>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- TAB: SEBAGAI PETANI (OLIVE #526F35 / #EAF0E2) --}}
            <div x-show="activeTab === 'farmer'" class="space-y-6" style="display: none;">
                <div
                    class="bg-farmer-100 border border-farmer-500/25 rounded-xl p-4 flex items-start gap-3 text-neutral-900">
                    <div class="p-2 bg-neutral-0 text-farmer-700 rounded-lg shrink-0 border border-farmer-500/20">
                        <x-ui.icon name="info" class="w-4 h-4 text-farmer-700" />
                    </div>
                    <div class="text-xs leading-relaxed">
                        <span class="font-bold text-sm block mb-0.5 text-farmer-700">Peran Anda: Petani</span>
                        Pada ruang rekap berikut, Anda bertindak sebagai penjual/pemilik hasil panen. Akses Anda
                        bersifat <strong>pemantauan (read-only)</strong> terhadap pencatatan setoran harian oleh
                        pedagang, serta Anda memiliki wewenang untuk <strong>menandai lunas</strong> transaksi saat
                        pembayaran telah diterima.
                    </div>
                </div>

                @if ($farmerRecaps->isEmpty())
                    <x-ui.card padding="p-12" class="text-center">
                        <div
                            class="w-16 h-16 mx-auto mb-4 bg-farmer-100 text-farmer-700 rounded-full flex items-center justify-center">
                            <x-ui.icon name="document" class="w-8 h-8 text-farmer-700" />
                        </div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">Belum Ada Ruang Rekap Sebagai
                            Petani</h3>
                        <p class="text-sm text-neutral-700 mt-1 max-w-md mx-auto">
                            Saat Anda menyetujui tawaran kontrak dari pedagang mitra, sistem otomatis membentuk ruang
                            rekapitulasi terpisah di tab ini.
                        </p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <x-ui.button href="{{ route('farmer.offers.index') }}" context="farmer" size="lg">
                                Tinjau Tawaran Masuk &rarr;
                            </x-ui.button>
                            <x-ui.button href="{{ route('farmer.commodities.index') }}" variant="secondary"
                                size="lg">
                                Kelola Komoditas Saya
                            </x-ui.button>
                        </div>
                    </x-ui.card>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($farmerRecaps as $period)
                            <x-ui.card padding="p-0"
                                class="overflow-hidden flex flex-col justify-between border-t-4 border-t-farmer-700 hover:border-farmer-500 transition">
                                <div class="p-5">
                                    <div class="flex items-start justify-between gap-2 mb-3">
                                        <div>
                                            <h3
                                                class="font-heading font-bold text-neutral-900 text-base leading-tight">
                                                {{ $period->commodity->name }}
                                            </h3>
                                            <span class="text-xs text-neutral-500 font-medium">
                                                Satuan: {{ $period->commodity->unit }}
                                            </span>
                                            @if ($period->started_at)
                                                <div class="text-[11px] text-neutral-500 mt-0.5">
                                                    Dimulai: {{ $period->started_at->translatedFormat('d M Y') }}
                                                </div>
                                            @endif
                                        </div>

                                        <x-ui.status-badge :status="$period->status" :label="$period->statusLabel()" class="shrink-0" />
                                    </div>

                                    <div
                                        class="bg-neutral-50 rounded-lg p-3 space-y-1.5 text-xs border border-neutral-200 mb-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-neutral-500">Petani:</span>
                                            <span class="font-semibold text-farmer-700 flex items-center gap-1.5">
                                                <x-ui.icon name="leaf" class="w-3.5 h-3.5 text-farmer-700" />
                                                <span>{{ $period->farmer->name }} (Anda)</span>
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-neutral-500">Pedagang:</span>
                                            <span class="font-semibold text-neutral-900 flex items-center gap-1.5">
                                                <x-ui.icon name="shopping-bag" class="w-3.5 h-3.5 text-trader-800" />
                                                <span>{{ $period->trader->name }}</span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                                        <div class="bg-farmer-100/70 p-2.5 rounded-lg border border-farmer-500/20">
                                            <span class="text-neutral-700 block text-[11px]">Kapasitas Terkunci:</span>
                                            <span class="font-bold text-farmer-700 text-sm mt-0.5 block tabular-nums">
                                                {{ number_format($period->locked_capacity, 2, ',', '.') }}
                                                {{ $period->commodity->unit }}/hari
                                            </span>
                                        </div>
                                        <div class="bg-brand-100/70 p-2.5 rounded-lg border border-brand-600/20">
                                            <span class="text-neutral-700 block text-[11px]">Total Akumulasi:</span>
                                            <span class="font-bold text-brand-900 text-sm mt-0.5 block tabular-nums">
                                                {{ \App\Models\RecapPeriod::formatRupiah($period->total_amount) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="px-5 py-3.5 bg-neutral-50 border-t border-neutral-200 flex items-center justify-between">
                                    <span class="text-[11px] text-neutral-500 tabular-nums">
                                        ID Kontrak #{{ $period->id }}
                                    </span>
                                    <x-ui.button href="{{ route('rekap.show', $period) }}" context="farmer"
                                        size="sm">
                                        Buka Ruang Rekap &rarr;
                                    </x-ui.button>
                                </div>
                            </x-ui.card>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
