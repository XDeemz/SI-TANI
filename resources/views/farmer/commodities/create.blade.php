<x-app-layout>
    <x-slot name="header">
        <div class="space-y-1.5">
            <x-ui.breadcrumb :items="[
                ['label' => 'Dashboard', 'href' => route('dashboard')],
                ['label' => 'Komoditas Saya', 'href' => route('farmer.commodities.index')],
                ['label' => 'Tambah Baru'],
            ]" />
            <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                {{ __('Tambah Komoditas Baru') }}
            </h2>
            <p class="text-sm text-neutral-700">
                Daftarkan komoditas agrikultur hasil panen Anda untuk ditawarkan kepada pedagang mitra.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 md:px-8">
            <x-ui.card padding="p-6 sm:p-8">

                <form method="POST" action="{{ route('farmer.commodities.store') }}" class="space-y-5">
                    @csrf

                    <x-ui.input
                        label="{{ __('Nama Komoditas') }}"
                        name="name"
                        type="text"
                        :value="old('name')"
                        placeholder="Contoh: Beras Pandan Wangi, Bawang Merah Super, dsb."
                        required
                        autofocus
                    />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-ui.input
                                label="{{ __('Satuan Ukuran') }}"
                                name="unit"
                                type="text"
                                :value="old('unit', 'kg')"
                                placeholder="kg, ton, ikat, kuintal"
                                required
                            />
                            <p class="mt-1 text-xs text-neutral-500">Satuan bobot yang digunakan saat setoran harian (default: kg).</p>
                        </div>

                        <div>
                            <x-ui.input
                                label="{{ __('Estimasi Kapasitas Harian Awal') }}"
                                name="initial_daily_capacity"
                                type="number"
                                step="0.01"
                                min="0.01"
                                :value="old('initial_daily_capacity')"
                                placeholder="Contoh: 150.00"
                                class="tabular-nums"
                                required
                            />
                            <p class="mt-1 text-xs text-neutral-500">Kapasitas harian acuan awal. Sisa kapasitas harian akan otomatis diisi sama.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-ui.date-picker
                                label="{{ __('Estimasi Tanggal Masuk Panen') }}"
                                name="estimated_harvest_date"
                                mode="day"
                                :value="old('estimated_harvest_date')"
                                required
                            />
                            <p class="mt-1 text-xs text-neutral-500">Perkiraan tanggal dimulainya setoran hasil panen.</p>
                        </div>

                        <div>
                            <x-ui.select
                                label="{{ __('Status Ketersediaan Awal') }}"
                                name="status"
                                :options="[
                                    'open' => 'Terbuka (Menerima tawaran pedagang)',
                                    'closed' => 'Ditutup (Belum menerima tawaran)',
                                ]"
                                :selected="old('status', 'open')"
                                required
                            />
                            <p class="mt-1 text-xs text-neutral-500">Dapat diubah secara manual kapan saja oleh Anda.</p>
                        </div>
                    </div>

                    <div>
                        <x-ui.textarea
                            label="{{ __('Catatan Tambahan (Opsional)') }}"
                            name="notes"
                            rows="3"
                            :value="old('notes')"
                            placeholder="Contoh: Lokasi panen di Desa Subur, pengambilan pagi hari pukul 06.00 WIB, kualitas sortiran grade A."
                        />
                        <p class="mt-1 text-xs text-neutral-500">Berikan detail kualitas atau instruksi khusus bagi pedagang.</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200">
                        <x-ui.button href="{{ route('farmer.commodities.index') }}" variant="secondary" size="lg">
                            Batal
                        </x-ui.button>
                        <x-ui.button type="submit" context="farmer" size="lg" icon="check">
                            Simpan Komoditas
                        </x-ui.button>
                    </div>
                </form>

            </x-ui.card>
        </div>
    </div>
</x-app-layout>
