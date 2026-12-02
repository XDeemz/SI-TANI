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
                    <span class="text-xs text-neutral-500">Peninjauan Kontrak Pra-Panen</span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Tawaran Masuk') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Tinjau dan proses penawaran estimasi kuota harian dan harga dari pedagang untuk komoditas Anda.
                </p>
            </div>
            <div>
                <x-ui.button href="{{ route('farmer.commodities.index') }}" variant="secondary" size="lg" icon="box">
                    Komoditas Saya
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

            @if ($errors->any())
                <div class="bg-[#C43D3D]/10 border-l-4 border-error p-4 rounded-r-xl flex items-start gap-3">
                    <x-ui.icon name="exclamation" class="w-5 h-5 text-error shrink-0 mt-0.5" />
                    <div>
                        <p class="text-sm font-semibold text-error">Terdapat kesalahan pada formulir tawaran:</p>
                        <ul class="mt-1 list-disc list-inside text-xs text-error">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Filter Status Tabs --}}
            <div class="flex items-center gap-2 border-b border-neutral-200 pb-3 overflow-x-auto">
                <a href="{{ route('farmer.offers.index') }}" class="px-3.5 py-1.5 rounded-[6px] text-xs font-semibold transition {{ !request('status') ? 'bg-farmer-700 text-white' : 'text-neutral-700 hover:bg-neutral-0 border border-transparent hover:border-neutral-200' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('farmer.offers.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-[6px] text-xs font-semibold transition {{ request('status') === 'pending' ? 'bg-warning text-white' : 'text-neutral-700 hover:bg-neutral-0 border border-transparent hover:border-neutral-200' }}">
                    Menunggu ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('farmer.offers.index', ['status' => 'approved']) }}" class="px-3.5 py-1.5 rounded-[6px] text-xs font-semibold transition {{ request('status') === 'approved' ? 'bg-success text-white' : 'text-neutral-700 hover:bg-neutral-0 border border-transparent hover:border-neutral-200' }}">
                    Disetujui ({{ $counts['approved'] }})
                </a>
                <a href="{{ route('farmer.offers.index', ['status' => 'rejected']) }}" class="px-3.5 py-1.5 rounded-[6px] text-xs font-semibold transition {{ request('status') === 'rejected' ? 'bg-error text-white' : 'text-neutral-700 hover:bg-neutral-0 border border-transparent hover:border-neutral-200' }}">
                    Ditolak ({{ $counts['rejected'] }})
                </a>
            </div>

            {{-- Table Tawaran --}}
            <x-ui.card padding="p-0" class="overflow-hidden">
                @if ($offers->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-farmer-100 text-farmer-700 rounded-full flex items-center justify-center">
                            <x-ui.icon name="document" class="w-8 h-8 text-farmer-700" />
                        </div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">Tidak Ada Tawaran Masuk</h3>
                        <p class="text-sm text-neutral-700 mt-1 max-w-md mx-auto">
                            Saat ini belum ada tawaran dari pedagang yang sesuai dengan kriteria filter yang Anda pilih.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-neutral-200 text-sm">
                            <thead class="bg-neutral-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Komoditas
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Pedagang
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Kapasitas Diajukan
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Harga Penawaran
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Aksi Keputusan
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-neutral-0 divide-y divide-neutral-200">
                                @foreach ($offers as $offer)
                                    <tr class="hover:bg-neutral-50 transition" x-data="{ showAcceptModal: false, showRejectModal: false }">
                                        {{-- Komoditas --}}
                                        <td class="px-6 py-4 whitespace-normal max-w-xs">
                                            <div class="font-bold text-neutral-900">
                                                {{ $offer->commodity->name }}
                                            </div>
                                            <div class="text-xs text-neutral-500 mt-0.5 tabular-nums">
                                                Sisa Kapasitas Saat Ini:
                                                <span class="font-semibold text-farmer-700">
                                                    {{ number_format($offer->commodity->remaining_daily_capacity, 2, ',', '.') }} {{ $offer->commodity->unit }}/hari
                                                </span>
                                            </div>

                                            @if ($offer->farmer_notes && in_array($offer->status, ['approved', 'rejected']))
                                                <div class="mt-2.5 p-2.5 rounded-lg text-xs {{ $offer->status === 'approved' ? 'bg-farmer-100 text-neutral-900 border border-farmer-500/25' : 'bg-[#C43D3D]/10 text-neutral-900 border border-error/25' }}">
                                                    <span class="font-semibold block {{ $offer->status === 'approved' ? 'text-farmer-700' : 'text-error' }}">
                                                        {{ $offer->status === 'approved' ? 'Catatan Petani:' : 'Alasan Penolakan Petani:' }}
                                                    </span>
                                                    <span class="text-neutral-700 block mt-0.5 whitespace-pre-line">{{ $offer->farmer_notes }}</span>
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Pedagang --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-semibold text-neutral-900">
                                                {{ $offer->trader->name }}
                                            </div>
                                            <div class="text-xs text-neutral-500 mt-0.5 flex items-center gap-1 tabular-nums">
                                                @if ($offer->trader->phone)
                                                    <x-ui.icon name="phone-call" class="w-3.5 h-3.5 text-neutral-500" />
                                                    <span>{{ $offer->trader->phone }}</span>
                                                @else
                                                    <span>{{ $offer->trader->email }}</span>
                                                @endif
                                            </div>
                                        </td>

                                        {{-- Kapasitas Diajukan --}}
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-neutral-900 tabular-nums">
                                            {{ number_format($offer->offered_daily_capacity, 2, ',', '.') }} {{ $offer->commodity->unit }}/hari
                                        </td>

                                        {{-- Harga Penawaran --}}
                                        <td class="px-6 py-4 whitespace-nowrap font-semibold text-farmer-700 tabular-nums">
                                            Rp {{ number_format($offer->offered_price, 2, ',', '.') }}/{{ $offer->commodity->unit }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <x-ui.status-badge
                                                :status="$offer->status"
                                                :label="$offer->status === 'pending' ? 'Menunggu Keputusan' : null"
                                            />
                                        </td>

                                        {{-- Aksi Keputusan --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                            @if ($offer->status === 'pending')
                                                <div class="flex items-center justify-end gap-2">
                                                    <x-ui.button type="button" context="farmer" size="sm" @click="showAcceptModal = true" title="Setujui tawaran dan mulai kontrak">
                                                        Terima Tawaran
                                                    </x-ui.button>

                                                    <x-ui.button type="button" variant="danger" size="sm" @click="showRejectModal = true" title="Tolak tawaran">
                                                        Tolak
                                                    </x-ui.button>
                                                </div>

                                                {{-- Modal Terima Tawaran --}}
                                                <div x-show="showAcceptModal"
                                                     x-cloak
                                                     class="fixed inset-0 z-50 overflow-y-auto text-left"
                                                     aria-labelledby="modal-title-accept-{{ $offer->id }}"
                                                     role="dialog"
                                                     aria-modal="true"
                                                     style="display: none;">
                                                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                                        <div x-show="showAcceptModal"
                                                             x-transition:enter="ease-out duration-300"
                                                             x-transition:enter-start="opacity-0"
                                                             x-transition:enter-end="opacity-100"
                                                             x-transition:leave="ease-in duration-200"
                                                             x-transition:leave-start="opacity-100"
                                                             x-transition:leave-end="opacity-0"
                                                             @click="showAcceptModal = false"
                                                             class="fixed inset-0 bg-neutral-900/50 transition-opacity"
                                                             aria-hidden="true"></div>

                                                        <div x-show="showAcceptModal"
                                                             x-transition:enter="ease-out duration-300"
                                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                             x-transition:leave="ease-in duration-200"
                                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                             class="relative inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle bg-neutral-0 rounded-xl shadow-xl transform transition-all border border-neutral-200">
                                                            <form action="{{ route('farmer.offers.accept', $offer) }}" method="POST">
                                                                @csrf
                                                                @method('PATCH')

                                                                <div class="flex items-center gap-3 mb-4">
                                                                    <div class="w-10 h-10 rounded-full bg-farmer-100 text-farmer-700 flex items-center justify-center shrink-0">
                                                                        <x-ui.icon name="check" class="w-5 h-5 text-farmer-700" />
                                                                    </div>
                                                                    <div>
                                                                        <h3 class="font-heading text-lg font-bold text-neutral-900" id="modal-title-accept-{{ $offer->id }}">
                                                                            Terima Tawaran Pedagang
                                                                        </h3>
                                                                        <p class="text-xs text-neutral-500">
                                                                            Konfirmasi persetujuan kontrak pra-panen dengan mitra pedagang.
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <div class="bg-farmer-100/60 border border-farmer-500/25 rounded-lg p-3.5 mb-4 text-xs space-y-1.5 text-neutral-700">
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Pedagang:</span>
                                                                        <span class="font-semibold text-neutral-900">{{ $offer->trader->name }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Komoditas:</span>
                                                                        <span class="font-semibold text-neutral-900">{{ $offer->commodity->name }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Alokasi Kapasitas:</span>
                                                                        <span class="font-semibold text-farmer-700 tabular-nums">{{ number_format($offer->offered_daily_capacity, 2, ',', '.') }} {{ $offer->commodity->unit }}/hari</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Harga Kesepakatan:</span>
                                                                        <span class="font-semibold text-farmer-700 tabular-nums">Rp {{ number_format($offer->offered_price, 2, ',', '.') }}/{{ $offer->commodity->unit }}</span>
                                                                    </div>
                                                                    <div class="pt-2 border-t border-farmer-500/20 text-[11px] text-farmer-700">
                                                                        Sisa kuota harian komoditas akan dikurangi dan ruang rekapitulasi harian akan otomatis dibuat.
                                                                    </div>
                                                                </div>

                                                                <div class="mb-4">
                                                                    <label for="accept_notes_{{ $offer->id }}" class="block text-xs font-semibold text-neutral-700 mb-1">
                                                                        Pesan / Catatan Pengiriman <span class="text-neutral-500 font-normal">(Opsional)</span>
                                                                    </label>
                                                                    <textarea id="accept_notes_{{ $offer->id }}"
                                                                              name="farmer_notes"
                                                                              rows="3"
                                                                              maxlength="1000"
                                                                              placeholder="Catatan pengiriman atau jadwal mulai pasokan (opsional)"
                                                                              class="w-full text-sm rounded-[6px] border-neutral-200 focus:border-brand-800 focus:ring-brand-800 font-sans text-neutral-900 transition"></textarea>
                                                                    <p class="text-[11px] text-neutral-500 mt-1">Maksimal 1.000 karakter. Pesan ini dapat dibaca oleh pedagang.</p>
                                                                </div>

                                                                <div class="flex items-center justify-end gap-2 pt-3 border-t border-neutral-200">
                                                                    <x-ui.button type="button" variant="secondary" size="md" @click="showAcceptModal = false">
                                                                        Batal
                                                                    </x-ui.button>
                                                                    <x-ui.button type="submit" context="farmer" size="md" icon="check">
                                                                        Setujui Tawaran
                                                                    </x-ui.button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Modal Tolak Tawaran --}}
                                                <div x-show="showRejectModal"
                                                     x-cloak
                                                     class="fixed inset-0 z-50 overflow-y-auto text-left"
                                                     aria-labelledby="modal-title-reject-{{ $offer->id }}"
                                                     role="dialog"
                                                     aria-modal="true"
                                                     style="display: none;">
                                                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                                        <div x-show="showRejectModal"
                                                             x-transition:enter="ease-out duration-300"
                                                             x-transition:enter-start="opacity-0"
                                                             x-transition:enter-end="opacity-100"
                                                             x-transition:leave="ease-in duration-200"
                                                             x-transition:leave-start="opacity-100"
                                                             x-transition:leave-end="opacity-0"
                                                             @click="showRejectModal = false"
                                                             class="fixed inset-0 bg-neutral-900/50 transition-opacity"
                                                             aria-hidden="true"></div>

                                                        <div x-show="showRejectModal"
                                                             x-transition:enter="ease-out duration-300"
                                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                             x-transition:leave="ease-in duration-200"
                                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                                             class="relative inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle bg-neutral-0 rounded-xl shadow-xl transform transition-all border border-neutral-200">
                                                            <form action="{{ route('farmer.offers.reject', $offer) }}" method="POST">
                                                                @csrf
                                                                @method('PATCH')

                                                                <div class="flex items-center gap-3 mb-4">
                                                                    <div class="w-10 h-10 rounded-full bg-[#C43D3D]/15 text-error flex items-center justify-center shrink-0">
                                                                        <x-ui.icon name="cross" class="w-5 h-5 text-error" />
                                                                    </div>
                                                                    <div>
                                                                        <h3 class="font-heading text-lg font-bold text-neutral-900" id="modal-title-reject-{{ $offer->id }}">
                                                                            Tolak Tawaran Pedagang
                                                                        </h3>
                                                                        <p class="text-xs text-neutral-500">
                                                                            Berikan alasan penolakan agar pedagang mendapatkan transparansi.
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <div class="bg-neutral-50 border border-neutral-200 rounded-lg p-3.5 mb-4 text-xs space-y-1.5 text-neutral-700">
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Pedagang:</span>
                                                                        <span class="font-semibold text-neutral-900">{{ $offer->trader->name }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Komoditas:</span>
                                                                        <span class="font-semibold text-neutral-900">{{ $offer->commodity->name }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-neutral-500">Penawaran:</span>
                                                                        <span class="font-medium text-neutral-900 tabular-nums">{{ number_format($offer->offered_daily_capacity, 2, ',', '.') }} {{ $offer->commodity->unit }}/hari @ Rp {{ number_format($offer->offered_price, 2, ',', '.') }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="mb-4">
                                                                    <label for="reject_notes_{{ $offer->id }}" class="block text-xs font-semibold text-neutral-700 mb-1">
                                                                        Alasan Penolakan <span class="text-error font-semibold">* (Wajib diisi)</span>
                                                                    </label>
                                                                    <textarea id="reject_notes_{{ $offer->id }}"
                                                                              name="farmer_notes"
                                                                              rows="3"
                                                                              required
                                                                              maxlength="1000"
                                                                              placeholder="Tuliskan alasan penolakan untuk pedagang..."
                                                                              class="w-full text-sm rounded-[6px] border-neutral-200 focus:border-brand-800 focus:ring-brand-800 font-sans text-neutral-900 transition"></textarea>
                                                                    <p class="text-[11px] text-neutral-500 mt-1">Maksimal 1.000 karakter. Alasan ini akan dibaca langsung oleh pedagang.</p>
                                                                </div>

                                                                <div class="flex items-center justify-end gap-2 pt-3 border-t border-neutral-200">
                                                                    <x-ui.button type="button" variant="secondary" size="md" @click="showRejectModal = false">
                                                                        Batal
                                                                    </x-ui.button>
                                                                    <x-ui.button type="submit" variant="danger" size="md" icon="cross">
                                                                        Tolak Tawaran
                                                                    </x-ui.button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif ($offer->status === 'approved')
                                                <div class="flex items-center justify-end gap-2">
                                                    <span class="text-xs font-semibold text-farmer-700">
                                                        Kontrak Aktif
                                                    </span>
                                                    @if ($offer->recapPeriod)
                                                        <x-ui.button href="{{ route('rekap.show', $offer->recapPeriod) }}" context="farmer" size="sm">
                                                            Buka Ruang Rekap &rarr;
                                                        </x-ui.button>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-xs text-neutral-500">
                                                    Telah Ditolak
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($offers->hasPages())
                        <div class="p-4 border-t border-neutral-200">
                            {{ $offers->links() }}
                        </div>
                    @endif
                @endif
            </x-ui.card>

        </div>
    </div>
</x-app-layout>
