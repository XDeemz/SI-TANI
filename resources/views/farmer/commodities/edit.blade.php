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
                    {{ __('Ubah Komoditas: ') }} {{ $commodity->name }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Perbarui informasi kapasitas, tanggal panen, atau catatan komoditas ini.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 md:px-8 space-y-6">

            {{-- Info Kapasitas Terkunci jika ada --}}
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

                <form method="POST" action="{{ route('farmer.commodities.update', $commodity) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Nama Komoditas --}}
                    <div>
                        <x-input-label for="name" :value="__('Nama Komoditas')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $commodity->name)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    {{-- Satuan & Estimasi Kapasitas Harian --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="unit" :value="__('Satuan Ukuran')" />
                            <x-text-input id="unit" name="unit" type="text" class="mt-1 block w-full" :value="old('unit', $commodity->unit)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('unit')" />
                        </div>

                        <div>
                            <x-input-label for="initial_daily_capacity" :value="__('Estimasi Kapasitas Harian Awal')" />
                            <x-text-input id="initial_daily_capacity" name="initial_daily_capacity" type="number" step="0.01" min="{{ $lockedCapacity > 0 ? $lockedCapacity : '0.01' }}" class="mt-1 block w-full tabular-nums" :value="old('initial_daily_capacity', $commodity->initial_daily_capacity)" required />
                            <p class="mt-1 text-xs text-neutral-500">
                                Sisa kapasitas saat ini: <span class="font-bold text-farmer-700 tabular-nums">{{ number_format($commodity->remaining_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari</span>.
                            </p>
                            <x-input-error class="mt-2" :messages="$errors->get('initial_daily_capacity')" />
                        </div>
                    </div>

                    {{-- Estimasi Tanggal Masuk Panen & Status --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="estimated_harvest_date" :value="__('Estimasi Tanggal Masuk Panen')" />
                            <x-text-input id="estimated_harvest_date" name="estimated_harvest_date" type="date" class="mt-1 block w-full" :value="old('estimated_harvest_date', is_string($commodity->estimated_harvest_date) ? $commodity->estimated_harvest_date : $commodity->estimated_harvest_date?->format('Y-m-d'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('estimated_harvest_date')" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status Ketersediaan')" />
                            <select id="status" name="status" class="mt-1 block w-full border-neutral-200 focus:border-brand-800 focus:ring-brand-800 rounded-[6px] font-sans text-neutral-900 shadow-sm text-sm">
                                <option value="open" {{ old('status', $commodity->status) === 'open' ? 'selected' : '' }}>Terbuka (Menerima tawaran pedagang)</option>
                                <option value="closed" {{ old('status', $commodity->status) === 'closed' ? 'selected' : '' }}>Ditutup (Belum menerima tawaran)</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>
                    </div>

                    {{-- Catatan Tambahan --}}
                    <div>
                        <x-input-label for="notes" :value="__('Catatan Tambahan (Opsional)')" />
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-neutral-200 focus:border-brand-800 focus:ring-brand-800 rounded-[6px] font-sans text-neutral-900 shadow-sm text-sm">{{ old('notes', $commodity->notes) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    {{-- Tombol Aksi --}}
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
