<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold bg-farmer-100 text-farmer-700 rounded-full">
                        <x-ui.icon name="leaf" class="w-3.5 h-3.5 text-farmer-700" />
                        Mode Petani
                    </span>
                    <span class="text-neutral-500">&bull;</span>
                    <span class="text-xs text-neutral-500">Manajemen Hasil Panen</span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Komoditas Saya') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Kelola daftar komoditas pertanian Anda, pantau sisa kapasitas harian, dan buka/tutup ketersediaan tawaran.
                </p>
            </div>
            <div>
                <x-ui.button href="{{ route('farmer.commodities.create') }}" context="farmer" size="lg" icon="plus">
                    Tambah Komoditas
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

            {{-- Table / List Card --}}
            <x-ui.card padding="p-0" class="overflow-hidden">
                @if ($commodities->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-farmer-100 text-farmer-700 rounded-full flex items-center justify-center">
                            <x-ui.icon name="leaf" class="w-8 h-8 text-farmer-700" />
                        </div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">Belum Ada Komoditas Terdaftar</h3>
                        <p class="text-sm text-neutral-700 mt-1 max-w-md mx-auto">
                            Anda belum mendaftarkan komoditas hasil tani. Mulai unggah komoditas Anda agar dapat dilihat dan ditawar oleh para pedagang.
                        </p>
                        <div class="mt-6">
                            <x-ui.button href="{{ route('farmer.commodities.create') }}" context="farmer" size="lg" icon="plus">
                                Daftarkan Komoditas Pertama
                            </x-ui.button>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-neutral-200">
                            <thead class="bg-neutral-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Komoditas
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Kapasitas Harian
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Est. Masuk Panen
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Status Tawaran
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-neutral-0 divide-y divide-neutral-200 text-sm">
                                @foreach ($commodities as $commodity)
                                    <tr class="hover:bg-neutral-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-bold text-neutral-900">
                                                {{ $commodity->name }}
                                            </div>
                                            @if ($commodity->notes)
                                                <div class="text-xs text-neutral-500 mt-0.5 line-clamp-1 max-w-xs" title="{{ $commodity->notes }}">
                                                    {{ $commodity->notes }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap tabular-nums">
                                            <div class="text-neutral-900 font-medium">
                                                <span class="text-farmer-700 font-bold">{{ number_format($commodity->remaining_daily_capacity, 2, ',', '.') }}</span>
                                                <span class="text-neutral-500">/</span>
                                                <span>{{ number_format($commodity->initial_daily_capacity, 2, ',', '.') }} {{ $commodity->unit }}/hari</span>
                                            </div>
                                            <div class="text-xs text-neutral-500 mt-0.5">
                                                Sisa Kapasitas Acuan
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-neutral-700">
                                            {{ \Carbon\Carbon::parse($commodity->estimated_harvest_date)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="flex flex-col items-center gap-1.5">
                                                <x-ui.status-badge
                                                    :status="$commodity->status"
                                                    type="commodity"
                                                    :label="$commodity->status === 'open' ? 'Terbuka (Open)' : 'Ditutup (Closed)'"
                                                />

                                                <form action="{{ route('farmer.commodities.toggle-status', $commodity) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs underline text-neutral-500 hover:text-farmer-700 focus:outline-none transition" title="Ganti status ketersediaan tawaran">
                                                        {{ $commodity->status === 'open' ? 'Tutup Tawaran' : 'Buka Tawaran' }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                <x-ui.button href="{{ route('farmer.commodities.edit', $commodity) }}" variant="secondary" size="sm" icon="edit" title="Ubah data komoditas">
                                                    Edit
                                                </x-ui.button>

                                                <form action="{{ route('farmer.commodities.destroy', $commodity) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus komoditas ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-ui.button type="submit" variant="danger" size="sm" icon="trash" title="Hapus komoditas">
                                                        Hapus
                                                    </x-ui.button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($commodities->hasPages())
                        <div class="p-4 border-t border-neutral-200 flex justify-end">
                            <x-ui.pagination :paginator="$commodities" />
                        </div>
                    @endif
                @endif
            </x-ui.card>

        </div>
    </div>
</x-app-layout>
