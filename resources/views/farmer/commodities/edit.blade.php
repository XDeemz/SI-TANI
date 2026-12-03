<x-app-layout>
    <x-slot name="header">
        <div class="space-y-1.5">
            <x-ui.breadcrumb :items="[
                ['label' => 'Dashboard', 'href' => route('dashboard')],
                ['label' => 'Komoditas Saya', 'href' => route('farmer.commodities.index')],
                ['label' => 'Ubah Komoditas'],
            ]" />
            <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                {{ __('Ubah Komoditas: ') }} {{ $commodity->name }}
            </h2>
            <p class="text-sm text-neutral-700">
                Perbarui informasi kapasitas, tanggal panen, atau catatan komoditas ini.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 md:px-8 space-y-6">

            @if ($lockedCapacity > 0)
                <div class="bg-[#B7791F]/10 border-l-4 border-warning p-4 rounded-r-xl">
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 text-warning mt-0.5">
                            <x-ui.icon name="info" class="w-5 h-5 text-warning" />
                        </div>
                        <div>
                            <h3 class="font-heading text-sm font-semibold text-neutral-900">
                                Kapasitas Sedang Terkunci oleh Kontrak Aktif
                            </h3>
                            <p class="text-xs text-neutral-700 mt-1">
                                Sebesar <span class="font-bold tabular-nums">{{ number_format($lockedCapacity, 2, ',', '.') }} {{ $commodity->unit }}/hari</span> sedang dialokasikan untuk tawaran yang telah disetujui. Oleh karena itu, estimasi kapasitas harian awal yang baru tidak boleh kurang dari nilai tersebut.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <x-ui.card padding="p-6 sm:p-8">

                <form method="POST" action="{{ route('farmer.commodities.update', $commodity) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input
                        label="{{ __('Nama Komoditas') }}"
                        name="name"
                        type="text"
                        :value="old('name', $commodity->name)"
                        required
                        autofocus
                    />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-ui.input
                            label="{{ __('Satuan Ukuran') }}"
                            name="unit"
                            type="text"
                            :value="old('unit', $commodity->unit)"
                            required
                        />

                        <div>
                            <x-ui.input
                                label="{{ __('Estimasi Kapasitas Harian Awal') }}"
                                name="initial_daily_capacity"
                                type="number"
                                step="0.01"
                                min="{{ $lockedCapacity > 0 ? $lockedCapacity : '0.01' }}"
                                :value="old('initial_daily_capacity', $commodity->initial_daily_capacity)"
                                class="tabular-nums"
                                required
                            />
                            <p class="mt-1 text-xs text-neutral-500">
                                Sisa kapasitas saat ini: <span class="font-bold text-farmer-700 tabular-nums">{{ number_format($commodity->remaining_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari</span>.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-ui.date-picker
                            label="{{ __('Estimasi Tanggal Masuk Panen') }}"
                            name="estimated_harvest_date"
                            mode="day"
                            :value="old('estimated_harvest_date', is_string($commodity->estimated_harvest_date) ? $commodity->estimated_harvest_date : $commodity->estimated_harvest_date?->format('Y-m-d'))"
                            required
                        />

                        <x-ui.select
                            label="{{ __('Status Ketersediaan') }}"
                            name="status"
                            :options="[
                                'open' => 'Terbuka (Menerima tawaran pedagang)',
                                'closed' => 'Ditutup (Belum menerima tawaran)',
                            ]"
                            :selected="old('status', $commodity->status)"
                            required
                        />
                    </div>

                    <x-ui.textarea
                        label="{{ __('Catatan Tambahan (Opsional)') }}"
                        name="notes"
                        rows="3"
                        :value="old('notes', $commodity->notes)"
                    />

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200">
                        <x-ui.button href="{{ route('farmer.commodities.index') }}" variant="secondary" size="lg">
                            Batal
                        </x-ui.button>
                        <x-ui.button type="submit" context="farmer" size="lg" icon="check">
                            Simpan Perubahan
                        </x-ui.button>
                    </div>
                </form>

            </x-ui.card>
        </div>
    </div>
</x-app-layout>
