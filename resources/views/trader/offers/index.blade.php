<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-semibold bg-trader-100 text-trader-800 rounded-full">
                        <x-ui.icon name="shopping-bag" class="w-3.5 h-3.5 text-trader-800" />
                        Mode Pedagang
                    </span>
                    <span class="text-neutral-500">&bull;</span>
                    <span class="text-xs text-neutral-500">Pemantauan Kontrak Pra-Panen</span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    {{ __('Tawaran Saya') }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Pantau status penawaran kapasitas dan harga yang telah Anda ajukan kepada petani mitra.
                </p>
            </div>
            <div>
                <x-ui.button href="{{ route('trader.commodities.index') }}" context="trader" size="lg" icon="search">
                    Cari Komoditas Lain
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

            <x-ui.card padding="p-0" class="overflow-hidden">
                @if ($offers->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-trader-100 text-trader-800 rounded-full flex items-center justify-center">
                            <x-ui.icon name="document-signed" class="w-8 h-8 text-trader-800" />
                        </div>
                        <h3 class="font-heading text-lg font-bold text-neutral-900">Belum Ada Tawaran yang Diajukan</h3>
                        <p class="text-sm text-neutral-700 mt-1 max-w-md mx-auto">
                            Anda belum mengajukan tawaran pra-panen ke komoditas petani manapun. Kunjungi katalog komoditas untuk memulai kerja sama.
                        </p>
                        <div class="mt-6">
                            <x-ui.button href="{{ route('trader.commodities.index') }}" context="trader" size="lg">
                                Eksplorasi Komoditas Sekarang &rarr;
                            </x-ui.button>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-neutral-200 text-sm">
                            <thead class="bg-neutral-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Komoditas &amp; Petani
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Kapasitas Harian
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Estimasi Harga Acuan
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Tanggal Diajukan
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-neutral-0 divide-y divide-neutral-200">
                                @foreach ($offers as $offer)
                                    <tr class="hover:bg-neutral-50 transition">
                                        <td class="px-6 py-4 whitespace-normal max-w-sm">
                                            <div class="font-bold text-neutral-900">
                                                {{ $offer->commodity->name }}
                                            </div>
                                            <div class="text-xs text-neutral-500 mt-0.5 flex items-center gap-1 tabular-nums">
                                                <span>Petani: {{ $offer->commodity->farmer->name }}</span>
                                                @if ($offer->commodity->farmer->phone)
                                                    <span>&bull; {{ $offer->commodity->farmer->phone }}</span>
                                                @endif
                                            </div>

                                            @if ($offer->farmer_notes && in_array($offer->status, ['approved', 'rejected']))
                                                @if ($offer->status === 'approved')
                                                    <div class="mt-2.5 p-2.5 rounded-lg bg-[#23834B]/10 border border-success/25 text-xs text-neutral-900">
                                                        <div class="font-semibold text-success flex items-center gap-1.5 mb-0.5">
                                                            <x-ui.icon name="check" class="w-3.5 h-3.5 text-success shrink-0" />
                                                            Catatan dari Petani:
                                                        </div>
                                                        <p class="text-neutral-700 mt-1 whitespace-pre-line leading-relaxed">{{ $offer->farmer_notes }}</p>
                                                    </div>
                                                @else
                                                    <div class="mt-2.5 p-2.5 rounded-lg bg-[#C43D3D]/10 border border-error/25 text-xs text-neutral-900">
                                                        <div class="font-semibold text-error flex items-center gap-1.5 mb-0.5">
                                                            <x-ui.icon name="exclamation" class="w-3.5 h-3.5 text-error shrink-0" />
                                                            Alasan Penolakan dari Petani:
                                                        </div>
                                                        <p class="text-neutral-700 mt-1 whitespace-pre-line leading-relaxed">{{ $offer->farmer_notes }}</p>
                                                    </div>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-neutral-900 tabular-nums">
                                            {{ number_format($offer->offered_daily_capacity, 2, ',', '.') }} {{ $offer->commodity->unit }}/hari
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-semibold text-trader-800 tabular-nums">
                                            Rp {{ number_format($offer->offered_price, 2, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-neutral-700">
                                            {{ $offer->created_at->translatedFormat('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <x-ui.status-badge
                                                :status="$offer->status"
                                                :label="$offer->status === 'pending' ? 'Menunggu Persetujuan' : null"
                                            />
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                            @if ($offer->status === 'pending')
                                                <form action="{{ route('trader.offers.destroy', $offer) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tawaran ini?');" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-ui.button type="submit" variant="danger" size="sm" icon="trash" title="Batalkan pengajuan tawaran">
                                                        Batalkan
                                                    </x-ui.button>
                                                </form>
                                            @elseif ($offer->status === 'approved' && $offer->recapPeriod)
                                                <x-ui.button href="{{ route('rekap.show', $offer->recapPeriod) }}" context="trader" size="sm">
                                                    Buka Ruang Rekap &rarr;
                                                </x-ui.button>
                                            @else
                                                <span class="text-xs text-neutral-500">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($offers->hasPages())
                        <div class="p-4 border-t border-neutral-200 flex justify-end">
                            <x-ui.pagination :paginator="$offers" />
                        </div>
                    @endif
                @endif
            </x-ui.card>

        </div>
    </div>
</x-app-layout>
