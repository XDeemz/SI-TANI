<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('farmer.commodities.index') }}" class="text-xs text-neutral-500 hover:text-farmer-700 font-medium transition">
                        &larr; Kembali ke Komoditas Saya
                    </a>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Tambah Komoditas Baru') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Daftarkan komoditas agrikultur hasil panen Anda untuk ditawarkan kepada pedagang mitra.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 md:px-8">
            <x-ui.card padding="p-6 sm:p-8">

                <form method="POST" action="{{ route('farmer.commodities.store') }}" class="space-y-6">
                    @csrf

                    {{-- Nama Komoditas --}}
                    <div>
                        <x-input-label for="name" :value="__('Nama Komoditas')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" placeholder="Contoh: Beras Pandan Wangi, Bawang Merah Super, dsb." required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    {{-- Satuan & Estimasi Kapasitas Harian Awal --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="unit" :value="__('Satuan Ukuran')" />
                            <x-text-input id="unit" name="unit" type="text" class="mt-1 block w-full" :value="old('unit', 'kg')" placeholder="kg, ton, ikat, kuintal" required />
                            <p class="mt-1 text-xs text-neutral-500">Satuan bobot yang digunakan saat setoran harian (default: kg).</p>
                            <x-input-error class="mt-2" :messages="$errors->get('unit')" />
                        </div>

                        <div>
                            <x-input-label for="initial_daily_capacity" :value="__('Estimasi Kapasitas Harian Awal')" />
                            <x-text-input id="initial_daily_capacity" name="initial_daily_capacity" type="number" step="0.01" min="0.01" class="mt-1 block w-full tabular-nums" :value="old('initial_daily_capacity')" placeholder="Contoh: 150.00" required />
                            <p class="mt-1 text-xs text-neutral-500">Kapasitas harian acuan awal. Sisa kapasitas harian akan otomatis diisi sama.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('initial_daily_capacity')" />
                        </div>
                    </div>

                    {{-- Estimasi Tanggal Masuk Masa Panen & Status --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="estimated_harvest_date" :value="__('Estimasi Tanggal Masuk Panen')" />
                            <x-text-input id="estimated_harvest_date" name="estimated_harvest_date" type="date" class="mt-1 block w-full" :value="old('estimated_harvest_date')" required />
                            <p class="mt-1 text-xs text-neutral-500">Perkiraan tanggal dimulainya setoran hasil panen.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('estimated_harvest_date')" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status Ketersediaan Awal')" />
                            <select id="status" name="status" class="mt-1 block w-full border-neutral-200 focus:border-brand-800 focus:ring-brand-800 rounded-[6px] font-sans text-neutral-900 shadow-sm text-sm">
                                <option value="open" {{ old('status', 'open') === 'open' ? 'selected' : '' }}>Terbuka (Menerima tawaran pedagang)</option>
                                <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Ditutup (Belum menerima tawaran)</option>
                            </select>
                            <p class="mt-1 text-xs text-neutral-500">Dapat diubah secara manual kapan saja oleh Anda.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>
                    </div>

                    {{-- Catatan Tambahan --}}
                    <div>
                        <x-input-label for="notes" :value="__('Catatan Tambahan (Opsional)')" />
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-neutral-200 focus:border-brand-800 focus:ring-brand-800 rounded-[6px] font-sans text-neutral-900 placeholder-neutral-500 shadow-sm text-sm" placeholder="Contoh: Lokasi panen di Desa Subur, pengambilan pagi hari pukul 06.00 WIB, kualitas sortiran grade A.">{{ old('notes') }}</textarea>
                        <p class="mt-1 text-xs text-neutral-500">Berikan detail kualitas atau instruksi khusus bagi pedagang.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    {{-- Tombol Aksi --}}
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
