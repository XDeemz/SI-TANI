<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('rekap.show', $recapPeriod) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold transition">
                        &larr; Ruang Rekapitulasi
                    </a>
                    <span class="text-gray-300">&bull;</span>
                    <span class="text-xs text-gray-500">Nota Resmi Transaksi (F-12)</span>
                </div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    Nota Transaksi: NOTA-{{ str_pad((string) $recapPeriod->id, 5, '0', STR_PAD_LEFT) }}
                </h2>
            </div>
        </div>
    </x-slot>

    @php
        $receiptCode = 'NOTA-' . str_pad((string) $recapPeriod->id, 5, '0', STR_PAD_LEFT);
    @endphp

    <div class="py-8 print:py-0">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 print:max-w-none print:px-0 space-y-5">

            {{-- Bilah Navigasi & Aksi Cetak (Disembunyikan saat cetak) --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 sm:px-0 print:hidden">
                <a
                    href="{{ route('rekap.show', $recapPeriod) }}"
                    class="inline-flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 transition shadow-sm gap-1.5"
                >
                    &larr; Kembali ke Ruang Rekap
                </a>

                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 text-white rounded-lg text-xs font-semibold hover:bg-gray-800 transition shadow-sm gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak / Simpan PDF
                </button>
            </div>

            {{-- Dokumen Nota Resmi --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm print:shadow-none print:border-0 print:rounded-none overflow-hidden">

                {{-- Header Nota: Brand, Kode Referensi & Cap Status --}}
                <div class="p-6 sm:p-8 border-b border-gray-200 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-widest text-emerald-700">
                            SI-TANI &bull; Nota Rekapitulasi Resmi
                        </div>
                        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mt-1">
                            {{ $receiptCode }}
                        </h1>
                        <p class="text-xs text-gray-500 mt-1">
                            Referensi Kontrak #{{ $recapPeriod->id }} &bull; Realisasi Setoran Harian Hasil Tani
                        </p>
                    </div>

                    <div class="sm:text-right space-y-2">
                        @if ($recapPeriod->status === 'paid')
                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-800 border border-purple-300">
                                <svg class="w-4 h-4 mr-1.5 text-purple-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                {{ $recapPeriod->statusLabel() }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-300">
                                <span class="w-2 h-2 rounded-full bg-amber-500 mr-1.5"></span>
                                {{ $recapPeriod->statusLabel() }}
                            </span>
                        @endif

                        <div class="text-xs text-gray-600 space-y-0.5">
                            <div>
                                Mulai Periode: <span class="font-semibold text-gray-900">{{ $recapPeriod->started_at ? $recapPeriod->started_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                            </div>
                            <div>
                                Penutupan Periode: <span class="font-semibold text-gray-900">{{ $recapPeriod->ended_at ? $recapPeriod->ended_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                            </div>
                            @if ($recapPeriod->status === 'paid' && $recapPeriod->paid_at)
                                <div>
                                    Tanggal Pelunasan: <span class="font-bold text-purple-800">{{ $recapPeriod->paid_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Identitas Komoditas & Pihak Terkait --}}
                <div class="p-6 sm:p-8 border-b border-gray-200 space-y-5">
                    <div class="rounded-lg bg-gray-50 border border-gray-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Komoditas Kontrak</span>
                            <span class="text-base font-extrabold text-gray-900">
                                {{ $recapPeriod->commodity->name }}
                            </span>
                            <span class="text-xs text-gray-600 ml-1">({{ $recapPeriod->commodity->unit }})</span>
                        </div>
                        <div class="sm:text-right text-xs">
                            <span class="text-gray-500 block">Kapasitas Terkunci Acuan:</span>
                            <span class="font-bold text-gray-900">
                                {{ number_format((float) $recapPeriod->locked_capacity, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}/hari
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-lg border border-gray-200 p-4 space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 block">Pihak Penjual (Petani)</span>
                            <div class="text-sm font-bold text-gray-900">{{ $recapPeriod->farmer->name }}</div>
                            <div class="text-gray-600">
                                Kontak: <span class="font-semibold text-gray-800">{{ $recapPeriod->farmer->phone ?: '-' }}</span>
                            </div>
                            <div class="text-gray-500">
                                Email: <span>{{ $recapPeriod->farmer->email }}</span>
                            </div>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4 space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-700 block">Pihak Pembeli (Pedagang)</span>
                            <div class="text-sm font-bold text-gray-900">{{ $recapPeriod->trader->name }}</div>
                            <div class="text-gray-600">
                                Kontak: <span class="font-semibold text-gray-800">{{ $recapPeriod->trader->phone ?: '-' }}</span>
                            </div>
                            <div class="text-gray-500">
                                Email: <span>{{ $recapPeriod->trader->email }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel Rincian Harian Kronologis --}}
                <div class="p-6 sm:p-8 border-b border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-gray-800">
                            Rincian Realisasi Harian
                        </h3>
                        <span class="text-xs text-gray-500">
                            {{ $recapPeriod->recapItems->count() }} Baris Transaksi
                        </span>
                    </div>

                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200 text-xs">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 text-center font-semibold text-gray-600 uppercase tracking-wider w-12">No</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Tanggal Transaksi</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold text-gray-600 uppercase tracking-wider">Bobot Bersih</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold text-gray-600 uppercase tracking-wider">Harga Aktual</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold text-gray-600 uppercase tracking-wider">Subtotal</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-600 uppercase tracking-wider">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($recapPeriod->recapItems as $item)
                                    <tr>
                                        <td class="px-3 py-3 text-center text-gray-500 font-semibold">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($item->transaction_date)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right font-semibold text-gray-900">
                                            {{ number_format((float) $item->net_weight, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-gray-700">
                                            {{ $formatRupiah($item->actual_price) }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right font-bold text-gray-900">
                                            {{ $formatRupiah($item->subtotal) }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">
                                            {{ $item->notes ?: '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            Tidak ada baris setoran panen harian yang tercatat (kontrak ditutup tanpa realisasi pengiriman / pembatalan kesepakatan dengan total Rp 0,00).
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-bold text-gray-900">
                                <tr>
                                    <td colspan="2" class="px-4 py-3">Total Keseluruhan</td>
                                    <td class="px-4 py-3 text-right">
                                        {{ number_format((float) $totalWeight, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}
                                    </td>
                                    <td class="px-4 py-3 text-right">-</td>
                                    <td class="px-4 py-3 text-right text-emerald-800">
                                        {{ $formatRupiah($recapPeriod->total_amount) }}
                                    </td>
                                    <td class="px-4 py-3"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Total Tagihan Akhir & Informasi Metode Pembayaran Petani --}}
                <div class="p-6 sm:p-8 bg-gray-50/60 grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <div class="space-y-2 text-xs">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-600 block">
                            Metode Pembayaran Petani (Non-Integrasi)
                        </span>
                        <p class="text-gray-500">
                            Pembayaran dilakukan di luar sistem (Tunai / Transfer Rekening / QRIS):
                        </p>
                        @if (filled($recapPeriod->farmer->payment_info))
                            <div class="bg-white border border-gray-200 rounded-lg p-3 text-gray-900 font-medium whitespace-pre-line leading-relaxed">{{ $recapPeriod->farmer->payment_info }}</div>
                        @else
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-amber-900 leading-relaxed">
                                Informasi pembayaran belum diisi oleh petani. Koordinasikan pembayaran Tunai / transfer / QRIS secara langsung melalui kontak petani ({{ $recapPeriod->farmer->phone ?: $recapPeriod->farmer->email }}).
                            </div>
                        @endif
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-3">
                        <div class="flex items-center justify-between text-xs text-gray-600">
                            <span>Total Bobot Bersih:</span>
                            <span class="font-bold text-gray-900">{{ number_format((float) $totalWeight, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Total Tagihan Akhir</span>
                            <span class="text-2xl font-extrabold text-gray-900 mt-0.5 block">
                                {{ $formatRupiah($recapPeriod->total_amount) }}
                            </span>
                        </div>
                        <div class="text-[11px] text-gray-500 pt-1">
                            Status Nota: <strong class="text-gray-800">{{ $recapPeriod->statusLabel() }}</strong>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
