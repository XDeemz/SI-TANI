<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('rekap.show', $recapPeriod) }}" class="text-xs text-brand-800 hover:text-brand-900 font-semibold transition">
                        &larr; Ruang Rekapitulasi
                    </a>
                    <span class="text-neutral-500">&bull;</span>
                    <span class="text-xs text-neutral-500">Nota Resmi Transaksi (F-12)</span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    Nota Transaksi: NOTA-{{ str_pad((string) $recapPeriod->id, 5, '0', STR_PAD_LEFT) }}
                </h2>
            </div>
        </div>
    </x-slot>

    @php
        $receiptCode = 'NOTA-' . str_pad((string) $recapPeriod->id, 5, '0', STR_PAD_LEFT);
    @endphp

    <div class="py-8 print:py-0">
        <div class="max-w-4xl mx-auto px-4 md:px-8 print:max-w-none print:px-0 space-y-5">

            {{-- Bilah Navigasi & Aksi Cetak (Disembunyikan saat cetak) --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
                <x-ui.button href="{{ route('rekap.show', $recapPeriod) }}" variant="secondary" size="lg" icon="arrow-left">
                    Kembali ke Ruang Rekap
                </x-ui.button>

                <x-ui.button type="button" context="brand" size="lg" icon="print" onclick="window.print()">
                    Cetak / Simpan PDF
                </x-ui.button>
            </div>

            {{-- Dokumen Nota Resmi --}}
            <div class="bg-neutral-0 rounded-xl border border-neutral-200 shadow-sm print:shadow-none print:border-0 print:rounded-none overflow-hidden">

                {{-- Header Nota: Logo Resmi, Kode Referensi & Cap Status --}}
                <div class="p-6 sm:p-8 border-b border-neutral-200 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <img src="{{ asset('images/logo/Horizontal_Dark.png') }}" alt="SI-TANI" class="h-8 w-auto mb-3">
                        <div class="text-xs font-bold uppercase tracking-widest text-brand-800">
                            Nota Rekapitulasi Resmi
                        </div>
                        <h1 class="font-heading text-2xl font-bold text-neutral-900 tracking-tight mt-0.5 tabular-nums">
                            {{ $receiptCode }}
                        </h1>
                        <p class="text-xs text-neutral-500 mt-1">
                            Referensi Kontrak #{{ $recapPeriod->id }} &bull; Realisasi Setoran Harian Hasil Tani
                        </p>
                    </div>

                    <div class="sm:text-right space-y-2">
                        <x-ui.status-badge :status="$recapPeriod->status" :label="$recapPeriod->statusLabel()" class="text-xs font-bold uppercase tracking-wider px-3.5 py-1" />

                        <div class="text-xs text-neutral-700 space-y-0.5">
                            <div>
                                Mulai Periode: <span class="font-semibold text-neutral-900">{{ $recapPeriod->started_at ? $recapPeriod->started_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                            </div>
                            <div>
                                Penutupan Periode: <span class="font-semibold text-neutral-900">{{ $recapPeriod->ended_at ? $recapPeriod->ended_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                            </div>
                            @if ($recapPeriod->status === 'paid' && $recapPeriod->paid_at)
                                <div>
                                    Tanggal Pelunasan: <span class="font-bold text-success">{{ $recapPeriod->paid_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Identitas Komoditas & Pihak Terkait --}}
                <div class="p-6 sm:p-8 border-b border-neutral-200 space-y-5">
                    <div class="rounded-lg bg-neutral-50 border border-neutral-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-neutral-500 block">Komoditas Kontrak</span>
                            <span class="font-heading text-base font-bold text-neutral-900">
                                {{ $recapPeriod->commodity->name }}
                            </span>
                            <span class="text-xs text-neutral-700 ml-1">({{ $recapPeriod->commodity->unit }})</span>
                        </div>
                        <div class="sm:text-right text-xs">
                            <span class="text-neutral-500 block">Kapasitas Terkunci Acuan:</span>
                            <span class="font-bold text-neutral-900 tabular-nums">
                                {{ number_format((float) $recapPeriod->locked_capacity, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}/hari
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-lg border border-neutral-200 p-4 space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-farmer-700 block">Pihak Penjual (Petani)</span>
                            <div class="text-sm font-bold text-neutral-900">{{ $recapPeriod->farmer->name }}</div>
                            <div class="text-neutral-700">
                                Kontak: <span class="font-semibold text-neutral-900 tabular-nums">{{ $recapPeriod->farmer->phone ?: '-' }}</span>
                            </div>
                            <div class="text-neutral-500">
                                Email: <span>{{ $recapPeriod->farmer->email }}</span>
                            </div>
                        </div>

                        <div class="rounded-lg border border-neutral-200 p-4 space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-trader-800 block">Pihak Pembeli (Pedagang)</span>
                            <div class="text-sm font-bold text-neutral-900">{{ $recapPeriod->trader->name }}</div>
                            <div class="text-neutral-700">
                                Kontak: <span class="font-semibold text-neutral-900 tabular-nums">{{ $recapPeriod->trader->phone ?: '-' }}</span>
                            </div>
                            <div class="text-neutral-500">
                                Email: <span>{{ $recapPeriod->trader->email }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel Rincian Harian Kronologis --}}
                <div class="p-6 sm:p-8 border-b border-neutral-200">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-neutral-900">
                            Rincian Realisasi Harian
                        </h3>
                        <span class="text-xs text-neutral-500 tabular-nums">
                            {{ $recapPeriod->recapItems->count() }} Baris Transaksi
                        </span>
                    </div>

                    <div class="overflow-x-auto border border-neutral-200 rounded-lg">
                        <table class="min-w-full divide-y divide-neutral-200 text-xs">
                            <thead class="bg-neutral-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 text-center font-semibold text-neutral-700 uppercase tracking-wider w-12">No</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-neutral-700 uppercase tracking-wider">Tanggal Transaksi</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold text-neutral-700 uppercase tracking-wider">Bobot Bersih</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold text-neutral-700 uppercase tracking-wider">Harga Aktual</th>
                                    <th scope="col" class="px-4 py-3 text-right font-semibold text-neutral-700 uppercase tracking-wider">Subtotal</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-neutral-700 uppercase tracking-wider">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-neutral-0 divide-y divide-neutral-200">
                                @forelse ($recapPeriod->recapItems as $item)
                                    <tr>
                                        <td class="px-3 py-3 text-center text-neutral-500 font-semibold tabular-nums">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap font-medium text-neutral-900">
                                            {{ \Carbon\Carbon::parse($item->transaction_date)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right font-semibold text-neutral-900 tabular-nums">
                                            {{ number_format((float) $item->net_weight, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-neutral-700 tabular-nums">
                                            {{ $formatRupiah($item->actual_price) }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right font-bold text-neutral-900 tabular-nums">
                                            {{ $formatRupiah($item->subtotal) }}
                                        </td>
                                        <td class="px-4 py-3 text-neutral-700">
                                            {{ $item->notes ?: '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-neutral-500">
                                            Tidak ada baris setoran panen harian yang tercatat (kontrak ditutup tanpa realisasi pengiriman / pembatalan kesepakatan dengan total Rp 0,00).
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-neutral-50 border-t-2 border-neutral-200 font-bold text-neutral-900">
                                <tr>
                                    <td colspan="2" class="px-4 py-3">Total Keseluruhan</td>
                                    <td class="px-4 py-3 text-right tabular-nums">
                                        {{ number_format((float) $totalWeight, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}
                                    </td>
                                    <td class="px-4 py-3 text-right">-</td>
                                    <td class="px-4 py-3 text-right text-brand-800 tabular-nums">
                                        {{ $formatRupiah($recapPeriod->total_amount) }}
                                    </td>
                                    <td class="px-4 py-3"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Total Tagihan Akhir & Informasi Metode Pembayaran Petani --}}
                <div class="p-6 sm:p-8 bg-neutral-50 grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <div class="space-y-2 text-xs">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-neutral-700 block">
                            Metode Pembayaran Petani (Non-Integrasi)
                        </span>
                        <p class="text-neutral-500">
                            Pembayaran dilakukan di luar sistem (Tunai / Transfer Rekening / QRIS):
                        </p>
                        @if (filled($recapPeriod->farmer->payment_info))
                            <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-3 text-neutral-900 font-medium whitespace-pre-line leading-relaxed">{{ $recapPeriod->farmer->payment_info }}</div>
                        @else
                            <div class="bg-[#B7791F]/10 border border-warning/30 rounded-lg p-3 text-neutral-900 leading-relaxed">
                                Informasi pembayaran belum diisi oleh petani. Koordinasikan pembayaran Tunai / transfer / QRIS secara langsung melalui kontak petani ({{ $recapPeriod->farmer->phone ?: $recapPeriod->farmer->email }}).
                            </div>
                        @endif
                    </div>

                    <div class="bg-neutral-0 border border-neutral-200 rounded-xl p-5 space-y-3">
                        <div class="flex items-center justify-between text-xs text-neutral-700">
                            <span>Total Bobot Bersih:</span>
                            <span class="font-bold text-neutral-900 tabular-nums">{{ number_format((float) $totalWeight, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}</span>
                        </div>
                        <div class="pt-3 border-t border-neutral-200">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-neutral-500 block">Total Tagihan Akhir</span>
                            <span class="font-heading text-2xl font-bold text-neutral-900 mt-0.5 block tabular-nums">
                                {{ $formatRupiah($recapPeriod->total_amount) }}
                            </span>
                        </div>
                        <div class="text-[11px] text-neutral-500 pt-1">
                            Status Nota: <strong class="text-neutral-900">{{ $recapPeriod->statusLabel() }}</strong>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
