<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1.5">
                <x-ui.breadcrumb :items="[
                    ['label' => 'Dashboard', 'href' => route('dashboard')],
                    ['label' => 'Ruang Rekapitulasi', 'href' => route('rekap.index')],
                    ['label' => 'Kontrak #' . $recapPeriod->id],
                ]" />
                <div class="flex items-center gap-2">
                    <span class="text-xs text-neutral-500 tabular-nums">ID Kontrak #{{ $recapPeriod->id }}</span>
                    <span class="text-neutral-500">&bull;</span>
                    <span
                        class="inline-block px-2.5 py-0.5 text-[11px] font-semibold {{ $isTrader ? 'bg-trader-100 text-trader-800' : 'bg-farmer-100 text-farmer-700' }} rounded-full">
                        {{ $isTrader ? 'Akses Pedagang' : 'Mode Pantau Petani — Read-Only' }}
                    </span>
                </div>
                <h2 class="font-heading font-bold text-2xl text-neutral-900 leading-tight">
                    Lembar Rekap: {{ $recapPeriod->commodity->name }}
                </h2>
                <p class="text-sm text-neutral-700 mt-0.5">
                    Ruang pencatatan setoran panen dan perhitungan tagihan harian terisolasi untuk pasangan 1 Petani
                    &ndash; 1 Pedagang.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.button href="{{ route('rekap.index') }}" variant="secondary" size="md" icon="arrow-left">
                    Kembali ke Daftar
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

            {{-- Indikator Peran Kontekstual Saat Ini --}}
            @if ($isTrader)
                <div
                    class="bg-trader-100 border border-trader-500/25 rounded-xl p-4 flex items-center gap-3 text-neutral-900">
                    <div
                        class="w-10 h-10 rounded-full bg-neutral-0 text-trader-800 flex items-center justify-center shrink-0 border border-trader-500/20">
                        <x-ui.icon name="shopping-bag" class="w-5 h-5 text-trader-800" />
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-trader-800 block">Indikator Akses:
                            Pedagang</span>
                        <p class="text-xs text-neutral-700 mt-0.5">
                            Anda memiliki wewenang untuk mengontrol siklus periode (Mulai &amp; Akhiri Rekap) serta
                            melakukan pencatatan harian bertahap pada lembar kerja sheet.
                        </p>
                    </div>
                </div>
            @else
                <div
                    class="bg-farmer-100 border border-farmer-500/25 rounded-xl p-4 flex items-center gap-3 text-neutral-900">
                    <div
                        class="w-10 h-10 rounded-full bg-neutral-0 text-farmer-700 flex items-center justify-center shrink-0 border border-farmer-500/20">
                        <x-ui.icon name="eye" class="w-5 h-5 text-farmer-700" />
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-farmer-700 block">Indikator Akses:
                            Petani (Mode Pantau — Read-Only)</span>
                        <p class="text-xs text-neutral-700 mt-0.5">
                            Anda dapat memantau realisasi setoran harian yang dicatat oleh pedagang. Tombol pelunasan
                            akan aktif setelah pedagang mengakhiri periode rekap.
                        </p>
                    </div>
                </div>
            @endif

            {{-- Kartu Identitas Ruang Rekap Terisolasi (F-07) --}}
            <x-ui.card padding="p-6" class="overflow-hidden">
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-neutral-200">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span
                                class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-neutral-50 border border-neutral-200 text-neutral-700">
                                Identitas Ruang Rekap Terisolasi
                            </span>
                            <span class="text-neutral-500">&bull;</span>
                            <x-ui.status-badge :status="$recapPeriod->status" :label="$recapPeriod->statusLabel()" />
                        </div>
                        <h1 class="font-heading text-2xl font-bold text-neutral-900 tracking-tight">
                            {{ $recapPeriod->commodity->name }}
                        </h1>
                        <p class="text-xs text-neutral-500 mt-1">
                            Satuan Hasil Panen: <span
                                class="font-semibold text-neutral-900">{{ $recapPeriod->commodity->unit }}</span>
                            @if ($recapPeriod->started_at)
                                &bull; Dimulai: <span
                                    class="font-medium text-neutral-900">{{ $recapPeriod->started_at->translatedFormat('d M Y, H:i') }}</span>
                            @endif
                            @if ($recapPeriod->ended_at)
                                &bull; Berakhir: <span
                                    class="font-medium text-neutral-900">{{ $recapPeriod->ended_at->translatedFormat('d M Y, H:i') }}</span>
                            @endif
                        </p>
                    </div>

                    {{-- Dua Kolom Metrik Ringkasan --}}
                    <div class="grid grid-cols-2 gap-4 shrink-0">
                        <div class="bg-neutral-50 border border-neutral-200 rounded-xl p-3.5 text-center min-w-[140px]">
                            <span
                                class="text-[11px] font-semibold text-neutral-500 uppercase tracking-wider block">Kapasitas
                                Terkunci</span>
                            <span class="text-base font-bold text-neutral-900 mt-1 block tabular-nums">
                                {{ number_format($recapPeriod->locked_capacity, 2, ',', '.') }}
                                {{ $recapPeriod->commodity->unit }}/hari
                            </span>
                        </div>
                        <div class="bg-brand-100 border border-brand-600/25 rounded-xl p-3.5 text-center min-w-[160px]">
                            <span class="text-[11px] font-semibold text-brand-800 uppercase tracking-wider block">Total
                                Akumulasi</span>
                            <span class="text-base font-bold text-brand-900 mt-1 block tabular-nums">
                                {{ $formattedTotalAmount }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Pasangan Kontrak Terkait --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-6 text-xs">
                    {{-- Petani --}}
                    <div
                        class="p-4 rounded-xl border {{ $isFarmer ? 'border-farmer-500/40 bg-farmer-100/50' : 'border-neutral-200 bg-neutral-50' }}">
                        <div class="flex items-center justify-between mb-2">
                            <span
                                class="font-bold text-neutral-700 flex items-center gap-1.5 uppercase tracking-wider text-[11px]">
                                <x-ui.icon name="leaf" class="w-3.5 h-3.5 text-farmer-700" />
                                <span>Petani (Pemilik Komoditas)</span>
                            </span>
                            @if ($isFarmer)
                                <span
                                    class="px-2 py-0.5 rounded-full bg-farmer-700 text-white font-semibold text-[10px]">Akun
                                    Anda</span>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <div class="text-sm font-bold text-neutral-900">{{ $recapPeriod->farmer->name }}</div>
                            <div class="text-neutral-700">
                                Kontak: <span
                                    class="font-medium text-neutral-900 tabular-nums">{{ $recapPeriod->farmer->phone ?? $recapPeriod->farmer->email }}</span>
                            </div>
                            <div class="text-neutral-700">
                                Info Pembayaran: <span
                                    class="font-medium text-neutral-900">{{ $recapPeriod->farmer->payment_info ?: 'Belum diisi (koordinasi langsung / tunai)' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Pedagang --}}
                    <div
                        class="p-4 rounded-xl border {{ $isTrader ? 'border-trader-500/40 bg-trader-100/50' : 'border-neutral-200 bg-neutral-50' }}">
                        <div class="flex items-center justify-between mb-2">
                            <span
                                class="font-bold text-neutral-700 flex items-center gap-1.5 uppercase tracking-wider text-[11px]">
                                <x-ui.icon name="shopping-bag" class="w-3.5 h-3.5 text-trader-800" />
                                <span>Pedagang (Mitra Pembeli)</span>
                            </span>
                            @if ($isTrader)
                                <span
                                    class="px-2 py-0.5 rounded-full bg-trader-800 text-white font-semibold text-[10px]">Akun
                                    Anda</span>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <div class="text-sm font-bold text-neutral-900">{{ $recapPeriod->trader->name }}</div>
                            <div class="text-neutral-700">
                                Kontak: <span
                                    class="font-medium text-neutral-900 tabular-nums">{{ $recapPeriod->trader->phone ?? $recapPeriod->trader->email }}</span>
                            </div>
                            @if ($recapPeriod->commodityOffer)
                                <div class="text-neutral-700">
                                    Harga Penawaran Acuan: <span
                                        class="font-medium text-brand-800 tabular-nums">{{ $formatRupiah($recapPeriod->commodityOffer->offered_price) }}/{{ $recapPeriod->commodity->unit }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </x-ui.card>

            {{-- Area Kontrol Siklus Periode (F-08) --}}
            <x-ui.card padding="p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-heading font-bold text-base text-neutral-900 flex items-center gap-2">
                            <x-ui.icon name="clock" class="w-4 h-4 text-brand-800" />
                            <span>Kontrol Siklus Periode Rekap</span>
                        </h3>
                        <p class="text-xs text-neutral-500 mt-0.5">
                            Alur status transaksi: <strong class="text-neutral-900">Siap Dimulai</strong> &rarr; <strong
                                class="text-neutral-900">Aktif</strong> &rarr; <strong class="text-neutral-900">Menunggu
                                Pembayaran</strong> &rarr; <strong class="text-neutral-900">Lunas / Selesai</strong>.
                        </p>
                        @if ($recapPeriod->started_at || $recapPeriod->ended_at)
                            <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-neutral-700">
                                @if ($recapPeriod->started_at)
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-neutral-50 border border-neutral-200 px-2.5 py-1 rounded-[6px]">
                                        <x-ui.icon name="play" class="w-3 h-3 text-success" />
                                        <span class="text-neutral-500">Waktu Mulai:</span>
                                        <span
                                            class="font-semibold text-neutral-900">{{ $recapPeriod->started_at->translatedFormat('d M Y, H:i') }}</span>
                                    </span>
                                @endif
                                @if ($recapPeriod->ended_at)
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-neutral-50 border border-neutral-200 px-2.5 py-1 rounded-[6px]">
                                        <x-ui.icon name="stop" class="w-3 h-3 text-warning" />
                                        <span class="text-neutral-500">Waktu Berakhir:</span>
                                        <span
                                            class="font-semibold text-neutral-900">{{ $recapPeriod->ended_at->translatedFormat('d M Y, H:i') }}</span>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Kontrol Aksi Transisi Status --}}
                    <div>
                        @if ($isTrader)
                            @if ($recapPeriod->status === 'ready')
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <div class="text-xs text-neutral-500 max-w-xs text-left sm:text-right">
                                        Mulai periode saat setoran pertama masuk, atau mulai lalu langsung akhiri jika
                                        ingin membatalkan kesepakatan.
                                    </div>
                                    <form action="{{ route('rekap.start', $recapPeriod) }}" method="POST"
                                        onsubmit="return confirm('Mulai periode rekapitulasi sekarang? Anda akan dapat mencatat setoran harian pada lembar kerja sheet.');">
                                        @csrf
                                        @method('PATCH')
                                        <x-ui.button type="submit" context="trader" size="lg" icon="play">
                                            Mulai Periode
                                        </x-ui.button>
                                    </form>
                                </div>
                            @elseif ($recapPeriod->status === 'active')
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <div class="text-xs text-neutral-500 max-w-xs text-left sm:text-right">
                                        Akhiri periode ketika seluruh rangkaian setoran panen selesai. Tindakan ini
                                        memfinalisasi total tagihan dan mengunci tabel rekap secara permanen.
                                    </div>
                                    <form action="{{ route('rekap.close', $recapPeriod) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin mengakhiri periode rekapitulasi? Seluruh baris rekap harian akan dikunci permanen dan total tagihan akan difinalisasi.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 h-10 px-4 bg-warning text-white rounded-[6px] font-sans font-medium text-[14px] hover:bg-[#9C6518] focus:outline-none focus:ring-2 focus:ring-brand-800 focus:ring-offset-2 transition whitespace-nowrap">
                                            <x-ui.icon name="stop" class="w-[18px] h-[18px]" />
                                            Akhiri Periode
                                        </button>
                                    </form>
                                </div>
                            @elseif ($recapPeriod->status === 'closed')
                                <div
                                    class="px-4 py-2.5 rounded-lg bg-[#B7791F]/10 border border-warning/30 text-neutral-900 text-xs">
                                    <div class="font-bold flex items-center gap-1.5 text-warning">
                                        <span class="w-2 h-2 rounded-full bg-warning"></span>
                                        Periode Telah Ditutup &amp; Tabel Rekap Terkunci (Read-Only)
                                    </div>
                                    <p class="text-neutral-700 mt-0.5">
                                        Total tagihan telah difinalisasi. Menunggu konfirmasi pelunasan oleh petani
                                        mitra.
                                    </p>
                                </div>
                            @elseif ($recapPeriod->status === 'paid')
                                <div
                                    class="px-4 py-2.5 rounded-lg bg-[#23834B]/10 border border-success/30 text-neutral-900 text-xs">
                                    <div class="font-bold flex items-center gap-1.5 text-success">
                                        <x-ui.icon name="check" class="w-3.5 h-3.5 text-success" />
                                        Transaksi Selesai &amp; Lunas
                                    </div>
                                    <p class="text-neutral-700 mt-0.5">
                                        Kapasitas komoditas yang terkunci telah dikembalikan secara otomatis.
                                    </p>
                                </div>
                            @endif
                        @else
                            @if ($recapPeriod->status === 'ready')
                                <div
                                    class="px-4 py-2.5 rounded-lg bg-[#3478B9]/10 border border-info/30 text-neutral-900 text-xs">
                                    <div class="font-semibold flex items-center gap-1.5 text-info">
                                        <span class="w-2 h-2 rounded-full bg-info"></span>
                                        Status: Siap Dimulai
                                    </div>
                                    <p class="text-neutral-700 mt-0.5">
                                        Menunggu pedagang mitra memulai periode rekap saat pasokan hasil panen pertama
                                        siap dikirim.
                                    </p>
                                </div>
                            @elseif ($recapPeriod->status === 'active')
                                <div
                                    class="px-4 py-2.5 rounded-lg bg-[#23834B]/10 border border-success/30 text-neutral-900 text-xs">
                                    <div class="font-semibold flex items-center gap-1.5 text-success">
                                        <span class="w-2 h-2 rounded-full bg-success"></span>
                                        Status: Periode Aktif Berjalan
                                    </div>
                                    <p class="text-neutral-700 mt-0.5">
                                        Pedagang sedang aktif mencatat setoran harian. Anda dapat memantau realisasi
                                        bobot dan subtotal secara transparan.
                                    </p>
                                </div>
                            @elseif ($recapPeriod->status === 'closed')
                                <div
                                    class="px-4 py-2.5 rounded-lg bg-[#B7791F]/10 border border-warning/30 text-neutral-900 text-xs">
                                    <div class="font-semibold flex items-center gap-1.5 text-warning">
                                        <span class="w-2 h-2 rounded-full bg-warning"></span>
                                        Status: Menunggu Pembayaran
                                    </div>
                                    <p class="text-neutral-700 mt-0.5">
                                        Pedagang telah mengakhiri periode dan tabel rekap terkunci. Anda dapat
                                        mengonfirmasi pelunasan setelah dana diterima.
                                    </p>
                                </div>
                            @elseif ($recapPeriod->status === 'paid')
                                <div
                                    class="px-4 py-2.5 rounded-lg bg-[#23834B]/10 border border-success/30 text-neutral-900 text-xs">
                                    <div class="font-semibold flex items-center gap-1.5 text-success">
                                        <x-ui.icon name="check" class="w-3.5 h-3.5 text-success" />
                                        Status: Transaksi Lunas / Selesai
                                    </div>
                                    <p class="text-neutral-700 mt-0.5">
                                        Pembayaran telah lunas dan kuota kapasitas komoditas telah dikembalikan.
                                    </p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </x-ui.card>

            {{-- Panel Ringkasan Tagihan & Informasi Pembayaran (F-10, F-11, F-12) --}}
            <x-ui.card id="billing-summary-panel" padding="p-0" class="overflow-hidden">
                <div
                    class="px-6 py-4 bg-neutral-50 border-b border-neutral-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-heading font-bold text-base text-neutral-900 flex items-center gap-2">
                            <x-ui.icon name="money" class="w-4 h-4 text-brand-800" />
                            <span>Ringkasan Tagihan &amp; Informasi Pembayaran</span>
                        </h3>
                        <p class="text-xs text-neutral-500 mt-0.5">
                            Pembayaran dilakukan secara non-integrasi (Tunai / Transfer / QRIS) di luar sistem.
                        </p>
                    </div>
                    <div>
                        <x-ui.status-badge :status="$recapPeriod->status" :label="$recapPeriod->statusLabel()" />
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Kolom Kiri: Akumulasi Total Tagihan & Status Periode/Pembayaran --}}
                    <div
                        class="rounded-xl border {{ $recapPeriod->status === 'closed' ? 'border-warning/30 bg-[#B7791F]/5' : 'border-brand-600/25 bg-brand-100/50' }} p-5 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-xs font-bold uppercase tracking-wider text-neutral-700">
                                    Akumulasi Total Tagihan
                                </span>
                                <span
                                    class="text-[11px] font-semibold px-2 py-0.5 rounded {{ in_array($recapPeriod->status, ['closed', 'paid'], true) ? 'bg-neutral-900 text-white' : 'bg-neutral-0 text-neutral-700 border border-neutral-200' }}">
                                    {{ in_array($recapPeriod->status, ['closed', 'paid'], true) ? 'Tagihan Final' : ($recapPeriod->status === 'active' ? 'Estimasi Berjalan' : 'Belum Dimulai') }}
                                </span>
                            </div>

                            <div
                                class="font-heading text-3xl font-bold tracking-tight text-neutral-900 mt-1 tabular-nums">
                                {{ $formattedTotalAmount }}
                            </div>

                            <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                @if ($recapPeriod->status === 'ready')
                                    Periode masih berstatus <strong>Siap Dimulai</strong>. Tagihan akan mulai
                                    terakumulasi setelah pedagang memulai periode dan mencatat setoran harian.
                                @elseif ($recapPeriod->status === 'active')
                                    Nominal di atas merupakan <strong>estimasi berjalan</strong> dari
                                    {{ $recapPeriod->recapItems->count() }} baris realisasi harian. Nilai akhir
                                    difinalisasi saat pedagang mengakhiri periode.
                                @elseif ($recapPeriod->status === 'closed')
                                    Nominal di atas merupakan <strong>tagihan final</strong> dan tabel rekap telah
                                    dikunci. Silakan selesaikan pembayaran non-integrasi sesuai metode pembayaran petani
                                    di samping.
                                @elseif ($recapPeriod->status === 'paid')
                                    Tagihan final telah dinyatakan <strong>Lunas / Selesai</strong>. Kapasitas harian
                                    terkunci sebesar
                                    <strong
                                        class="tabular-nums">{{ number_format((float) $recapPeriod->locked_capacity, 2, ',', '.') }}
                                        {{ $recapPeriod->commodity->unit }}/hari</strong>
                                    telah dikembalikan ke komoditas terkait.
                                @endif
                            </p>
                        </div>

                        <div class="pt-3 border-t border-neutral-200 text-xs space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-neutral-500">Status Periode &amp; Pembayaran:</span>
                                <span class="font-bold text-neutral-900">{{ $recapPeriod->statusLabel() }}</span>
                            </div>
                            @if ($recapPeriod->ended_at)
                                <div class="flex items-center justify-between">
                                    <span class="text-neutral-500">Tanggal Finalisasi Tagihan:</span>
                                    <span
                                        class="font-medium text-neutral-900">{{ $recapPeriod->ended_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                            @endif
                            @if ($recapPeriod->status === 'paid' && $recapPeriod->paid_at)
                                <div class="flex items-center justify-between">
                                    <span class="text-neutral-500">Tanggal Pelunasan:</span>
                                    <span
                                        class="font-semibold text-success">{{ $recapPeriod->paid_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Kolom Kanan: Informasi Metode Pembayaran Petani & Aksi Modul D --}}
                    <div
                        class="rounded-xl border border-neutral-200 bg-neutral-50 p-5 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-neutral-700">
                                    Informasi Metode Pembayaran Petani
                                </span>
                                <span
                                    class="text-[11px] font-medium px-2 py-0.5 rounded bg-neutral-0 border border-neutral-200 text-neutral-700">
                                    Tunai / Rekening / QRIS
                                </span>
                            </div>

                            <div class="space-y-2.5 text-xs">
                                <div class="flex items-center justify-between pb-2 border-b border-neutral-200">
                                    <span class="text-neutral-500">Penerima Pembayaran (Petani):</span>
                                    <span class="font-bold text-neutral-900">{{ $recapPeriod->farmer->name }}</span>
                                </div>

                                <div class="flex items-center justify-between pb-2 border-b border-neutral-200">
                                    <span class="text-neutral-500">Nomor Telepon / WhatsApp Petani:</span>
                                    <span class="font-semibold text-neutral-900 tabular-nums">
                                        {{ $recapPeriod->farmer->phone ?: 'Belum diisi' }}
                                    </span>
                                </div>

                                <div>
                                    <span class="text-neutral-500 block mb-1.5">Detail Metode &amp; Instruksi
                                        Pembayaran:</span>
                                    @if (filled($recapPeriod->farmer->payment_info))
                                        <div
                                            class="bg-neutral-0 border border-neutral-200 rounded-lg p-3 text-neutral-900 font-medium whitespace-pre-line leading-relaxed">
                                            {{ $recapPeriod->farmer->payment_info }}</div>
                                    @else
                                        <div
                                            class="bg-[#B7791F]/10 border border-warning/30 rounded-lg p-3 text-neutral-900 leading-relaxed space-y-2">
                                            <p>
                                                Informasi pembayaran belum diisi oleh petani. Koordinasikan pembayaran
                                                Tunai, transfer rekening, atau QRIS secara langsung melalui kontak
                                                petani.
                                            </p>
                                            @if ($isFarmer)
                                                <div>
                                                    <a href="{{ route('profile.edit') }}"
                                                        class="inline-flex items-center font-semibold text-farmer-700 hover:underline">
                                                        Lengkapi Informasi Pembayaran di Edit Profil &rarr;
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Slot Aksi Modul D (F-11 & F-12) --}}
                        <div id="billing-action-slot"
                            class="pt-3 border-t border-neutral-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            @if ($recapPeriod->status === 'closed')
                                <p class="text-[11px] text-warning font-medium">
                                    @if ($isFarmer)
                                        Konfirmasi pelunasan setelah pembayaran Tunai / QRIS diterima di luar sistem
                                        (atau untuk menyelesaikan kontrak yang dibatalkan).
                                    @else
                                        Tagihan sedang menunggu konfirmasi pelunasan dari petani setelah pembayaran
                                        Tunai / QRIS dilakukan di luar sistem.
                                    @endif
                                </p>
                            @elseif ($recapPeriod->status === 'paid')
                                <p class="text-[11px] text-success font-medium">
                                    Status <strong>Lunas / Selesai</strong>
                                    tercatat{{ $recapPeriod->paid_at ? ' pada ' . $recapPeriod->paid_at->translatedFormat('d M Y, H:i') : '' }}.
                                    Kapasitas harian (<span
                                        class="tabular-nums">{{ number_format((float) $recapPeriod->locked_capacity, 2, ',', '.') }}
                                        {{ $recapPeriod->commodity->unit }}/hari</span>) telah dikembalikan.
                                </p>
                            @else
                                <p class="text-[11px] text-neutral-500">
                                    Aksi konfirmasi pelunasan dan tampilan nota akan aktif setelah periode diakhiri.
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if ($isFarmer && $recapPeriod->status === 'closed')
                                    <form action="{{ route('rekap.mark-paid', $recapPeriod) }}" method="POST"
                                        onsubmit="return confirm('Tandai transaksi ini sebagai Lunas / Selesai? Aksi ini bersifat final (mengonfirmasi pembayaran Tunai/QRIS telah diterima di luar sistem atau menyelesaikan kontrak yang dibatalkan) dan otomatis mengembalikan kapasitas terkunci sebesar {{ number_format((float) $recapPeriod->locked_capacity, 2, ',', '.') }} {{ $recapPeriod->commodity->unit }}/hari ke komoditas.');">
                                        @csrf
                                        @method('PATCH')
                                        <x-ui.button type="submit" context="farmer" size="md" icon="check">
                                            Tandai Lunas / Selesai
                                        </x-ui.button>
                                    </form>
                                @endif
                                @if (in_array($recapPeriod->status, ['closed', 'paid'], true))
                                    <x-ui.button href="{{ route('rekap.receipt', $recapPeriod) }}"
                                        variant="secondary" size="md" icon="receipt">
                                        Lihat Nota
                                    </x-ui.button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </x-ui.card>

            {{-- Tabel Riwayat Baris Rekap Harian (F-09 - Sheet View) --}}
            @php
                $canManageItems = $isTrader && $recapPeriod->status === 'active';
                $isEditingOld = (bool) old('_editing_item_id');
            @endphp

            <div class="bg-neutral-0 rounded-xl border border-neutral-200"
                @if ($canManageItems) x-data="{
                        newWeight: @js(!$isEditingOld ? old('net_weight', '') : ''),
                        newPrice: @js(!$isEditingOld ? old('actual_price', '') : ''),
                        editingId: @js(old('_editing_item_id')),
                        editDate: @js($isEditingOld ? old('transaction_date', '') : ''),
                        editWeight: @js($isEditingOld ? old('net_weight', '') : ''),
                        editPrice: @js($isEditingOld ? old('actual_price', '') : ''),
                        editNotes: @js($isEditingOld ? old('notes', '') : ''),
                        editActionTemplate: @js(route('rekap.items.update', [$recapPeriod, '__ITEM__'])),
                        get editAction() {
                            return this.editingId ? this.editActionTemplate.replace('__ITEM__', this.editingId) : '#';
                        },
                        formatRupiah(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value || 0);
                        },
                        openEdit(id, date, weight, price, notes) {
                            this.editingId = id;
                            this.editDate = date;
                            this.editWeight = weight;
                            this.editPrice = price;
                            this.editNotes = notes ?? '';
                        },
                        closeEdit() {
                            this.editingId = null;
                        }
                    }" @endif>
                <div
                    class="p-6 border-b border-neutral-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-neutral-900 flex items-center gap-2">
                            <x-ui.icon name="list-check" class="w-5 h-5 text-brand-800" />
                            <span>Catatan Realisasi Harian (Tampilan Sheet)</span>
                        </h3>
                        <p class="text-xs text-neutral-500 mt-0.5">
                            Daftar kronologis setoran panen dan perhitungan subtotal aktual harian per tanggal
                            transaksi.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($recapPeriod->status !== 'active')
                            <span
                                class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-[#B7791F]/10 text-warning border border-warning/30">
                                <x-ui.icon name="lock" class="w-3.5 h-3.5 text-warning" />
                                Sheet Terkunci
                            </span>
                        @elseif ($isFarmer)
                            <span
                                class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-farmer-100 text-farmer-700 border border-farmer-500/25">
                                <x-ui.icon name="eye" class="w-3.5 h-3.5 text-farmer-700" />
                                Read-Only
                            </span>
                        @endif
                        <span
                            class="text-xs font-semibold px-3 py-1 rounded-full bg-neutral-50 border border-neutral-200 text-neutral-700 tabular-nums">
                            {{ $recapPeriod->recapItems->count() }} Baris Catatan
                        </span>
                    </div>
                </div>

                {{-- Banner Status Penguncian Sheet / Mode Pantau --}}
                @if ($recapPeriod->status !== 'active')
                    <div
                        class="px-6 py-3.5 bg-[#B7791F]/10 border-b border-neutral-200 text-xs text-neutral-900 flex items-start gap-2.5">
                        <x-ui.icon name="lock" class="w-4 h-4 text-warning shrink-0 mt-0.5" />
                        <div>
                            @if ($recapPeriod->status === 'ready')
                                <span class="font-bold">Sheet Pencatatan Belum Dibuka (Status: Siap Dimulai).</span>
                                <span class="text-neutral-700">Penambahan, perubahan, dan penghapusan baris rekap
                                    dinonaktifkan sampai pedagang memulai periode rekap.</span>
                            @else
                                <span class="font-bold">Sheet Rekap Terkunci Permanen (Read-Only).</span>
                                <span class="text-neutral-700">Karena periode sudah berstatus
                                    {{ $recapPeriod->status === 'closed' ? 'Menunggu Pembayaran' : 'Lunas / Selesai' }},
                                    seluruh kontrol mutasi baris rekap disembunyikan dan diblokir.</span>
                            @endif
                        </div>
                    </div>
                @elseif ($isFarmer)
                    <div
                        class="px-6 py-3.5 bg-farmer-100/60 border-b border-neutral-200 text-xs text-neutral-900 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="font-bold text-farmer-700">Mode Pantau Petani (Read-Only):</span>
                            <span>Tabel rekap harian hanya dapat diisi dan diubah oleh pedagang selama periode
                                aktif.</span>
                        </div>
                        <div class="text-farmer-700 font-medium">
                            Referensi Pembayaran Anda: <span
                                class="font-bold text-neutral-900">{{ $recapPeriod->farmer->payment_info ?: 'Belum diisi' }}</span>
                        </div>
                    </div>
                @endif

                {{-- Formulir Tambah Cepat Bergaya Sheet (Khusus Pedagang saat active, Tema Trader) --}}
                @if ($canManageItems)
                    <div class="p-6 bg-trader-100/60 border-b border-neutral-200">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <h4 class="font-heading text-sm font-bold text-neutral-900">Tambah Baris Rekap Harian
                                </h4>
                                <p class="text-xs text-neutral-700 mt-0.5">
                                    Tanggal bebas dipilih (fleksibel H+1), maksimal 1 baris per tanggal. Isi bobot
                                    bersih <strong class="font-semibold">0</strong> apabila hari libur / tidak ada
                                    pengambilan.
                                </p>
                            </div>
                            <div
                                class="bg-neutral-0 border border-neutral-200 rounded-lg px-3 py-1.5 text-right shrink-0">
                                <span
                                    class="text-[10px] font-semibold uppercase tracking-wider text-trader-800 block">Pratinjau
                                    Subtotal</span>
                                <span class="text-sm font-bold text-neutral-900 tabular-nums"
                                    x-text="formatRupiah((Number(newWeight) || 0) * (Number(newPrice) || 0))">Rp
                                    0,00</span>
                            </div>
                        </div>

                        @if ($errors->any() && !$isEditingOld)
                            <div class="mb-4 rounded-lg bg-[#C43D3D]/10 border border-error/30 p-3 text-xs text-error">
                                <ul class="list-disc list-inside space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('rekap.items.store', $recapPeriod) }}" method="POST"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                            @csrf
                            <div class="lg:col-span-3">
                                <x-ui.date-picker id="new_transaction_date" label="Tanggal Transaksi"
                                    name="transaction_date" mode="day" :value="!$isEditingOld
                                        ? old('transaction_date', now()->toDateString())
                                        : now()->toDateString()" required />
                            </div>

                            <div class="lg:col-span-2">
                                <label for="new_net_weight"
                                    class="block text-xs font-semibold text-neutral-900 mb-1">Bobot
                                    ({{ $recapPeriod->commodity->unit }})</label>
                                <input id="new_net_weight" type="number" name="net_weight" step="0.01"
                                    min="0" x-model="newWeight" placeholder="0.00" required
                                    class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 tabular-nums focus:border-brand-800 focus:ring-brand-800 bg-neutral-0">
                            </div>

                            <div class="lg:col-span-3">
                                <label for="new_actual_price"
                                    class="block text-xs font-semibold text-neutral-900 mb-1">Harga Aktual (Rp)</label>
                                <input id="new_actual_price" type="number" name="actual_price" step="0.01"
                                    min="0" x-model="newPrice"
                                    placeholder="{{ $recapPeriod->commodityOffer ? number_format((float) $recapPeriod->commodityOffer->offered_price, 0, '', '') : '0' }}"
                                    required
                                    class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 tabular-nums focus:border-brand-800 focus:ring-brand-800 bg-neutral-0">
                            </div>

                            <div class="lg:col-span-2">
                                <label for="new_notes"
                                    class="block text-xs font-semibold text-neutral-900 mb-1">Catatan
                                    (Opsional)</label>
                                <input id="new_notes" type="text" name="notes" maxlength="255"
                                    value="{{ !$isEditingOld ? old('notes') : '' }}"
                                    placeholder="Mis. Libur / kualitas A"
                                    class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 focus:border-brand-800 focus:ring-brand-800 bg-neutral-0">
                            </div>

                            <div class="lg:col-span-2">
                                <x-ui.button type="submit" context="trader" size="lg" class="w-full">
                                    + Tambah Baris
                                </x-ui.button>
                            </div>
                        </form>
                    </div>
                @endif

                {{-- Tabel Baris Sheet --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-neutral-200 text-sm">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th scope="col"
                                    class="px-4 py-3.5 text-center text-xs font-semibold text-neutral-700 uppercase tracking-wider w-14">
                                    No
                                </th>
                                <th scope="col"
                                    class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                    Tanggal Transaksi
                                </th>
                                <th scope="col"
                                    class="px-6 py-3.5 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                    Bobot Bersih ({{ $recapPeriod->commodity->unit }})
                                </th>
                                <th scope="col"
                                    class="px-6 py-3.5 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                    Harga Aktual / {{ $recapPeriod->commodity->unit }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3.5 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                    Subtotal
                                </th>
                                <th scope="col"
                                    class="px-6 py-3.5 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                    Catatan
                                </th>
                                @if ($canManageItems)
                                    <th scope="col"
                                        class="px-6 py-3.5 text-center text-xs font-semibold text-neutral-700 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="bg-neutral-0 divide-y divide-neutral-200">
                            @forelse ($recapPeriod->recapItems as $item)
                                <tr class="hover:bg-neutral-50 transition">
                                    <td
                                        class="px-4 py-4 whitespace-nowrap text-center text-xs font-semibold text-neutral-500 tabular-nums">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-neutral-900">
                                        {{ \Carbon\Carbon::parse($item->transaction_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-right font-semibold text-neutral-900 tabular-nums">
                                        {{ number_format($item->net_weight, 2, ',', '.') }}
                                        {{ $recapPeriod->commodity->unit }}
                                        @if ((float) $item->net_weight === 0.0)
                                            <span
                                                class="ml-1 inline-block px-1.5 py-0.5 text-[10px] font-semibold bg-neutral-50 border border-neutral-200 text-neutral-700 rounded">Libur</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-neutral-700 tabular-nums">
                                        {{ $formatRupiah($item->actual_price) }}
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-right font-bold text-brand-800 tabular-nums">
                                        {{ $formatRupiah($item->subtotal) }}
                                    </td>
                                    <td class="px-6 py-4 text-xs text-neutral-700 whitespace-normal">
                                        {{ $item->notes ?: '-' }}
                                    </td>
                                    @if ($canManageItems)
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="inline-flex items-center gap-2">
                                                <x-ui.button type="button" variant="secondary" size="sm"
                                                    icon="edit"
                                                    @click="openEdit({{ $item->id }}, @js($item->transaction_date->format('Y-m-d')), @js((string) $item->net_weight), @js((string) $item->actual_price), @js($item->notes ?? ''))">
                                                    Edit
                                                </x-ui.button>
                                                <form
                                                    action="{{ route('rekap.items.destroy', [$recapPeriod, $item]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Hapus baris rekap tanggal {{ \Carbon\Carbon::parse($item->transaction_date)->translatedFormat('d M Y') }}? Total tagihan akan diperbarui otomatis.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-ui.button type="submit" variant="danger" size="sm"
                                                        icon="trash">
                                                        Hapus
                                                    </x-ui.button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $canManageItems ? 7 : 6 }}"
                                        class="px-6 py-12 text-center text-neutral-500">
                                        <div
                                            class="w-12 h-12 mx-auto mb-3 bg-neutral-50 border border-neutral-200 rounded-full flex items-center justify-center text-neutral-500">
                                            <x-ui.icon name="document" class="w-6 h-6 text-neutral-500" />
                                        </div>
                                        <p class="font-medium text-neutral-900 text-sm">Belum ada baris setoran panen
                                            tercatat</p>
                                        <p class="text-xs text-neutral-500 mt-1 max-w-sm mx-auto">
                                            @if ($canManageItems)
                                                Gunakan formulir tambah cepat di atas untuk mencatat setoran panen
                                                harian pertama atau hari libur (bobot 0).
                                            @elseif ($recapPeriod->status === 'ready')
                                                Baris setoran harian dapat diisi setelah periode rekap dimulai.
                                            @else
                                                Tidak ada baris realisasi harian yang tercatat pada periode ini.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($recapPeriod->recapItems->isNotEmpty())
                            <tfoot class="bg-neutral-50 font-bold text-neutral-900 border-t-2 border-neutral-200">
                                <tr>
                                    <td colspan="2" class="px-6 py-4">Total</td>
                                    <td class="px-6 py-4 text-right tabular-nums">
                                        {{ number_format($recapPeriod->recapItems->sum('net_weight'), 2, ',', '.') }}
                                        {{ $recapPeriod->commodity->unit }}
                                    </td>
                                    <td class="px-6 py-4 text-right">-</td>
                                    <td class="px-6 py-4 text-right text-brand-900 text-base tabular-nums">
                                        {{ $formattedTotalAmount }}
                                    </td>
                                    <td class="px-6 py-4"></td>
                                    @if ($canManageItems)
                                        <td class="px-6 py-4"></td>
                                    @endif
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                {{-- Modal Edit Baris Rekap Harian (Khusus Pedagang saat active) --}}
                @if ($canManageItems)
                    <div x-show="editingId !== null" x-cloak style="display: {{ $isEditingOld ? 'flex' : 'none' }};"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-neutral-900/50 p-4">
                        <div @click.away="closeEdit()"
                            class="bg-neutral-0 rounded-xl shadow-xl border border-neutral-200 w-full max-w-lg overflow-hidden">
                            <div
                                class="px-6 py-4 bg-trader-100 border-b border-neutral-200 flex items-center justify-between">
                                <h4 class="font-heading font-bold text-base text-neutral-900">Edit Baris Rekap Harian
                                </h4>
                                <button type="button" @click="closeEdit()"
                                    class="text-neutral-500 hover:text-neutral-900 text-lg font-bold">&times;</button>
                            </div>

                            <form :action="editAction" method="POST" class="p-6 space-y-4">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_editing_item_id" :value="editingId">

                                @if ($errors->any() && $isEditingOld)
                                    <div
                                        class="rounded-lg bg-[#C43D3D]/10 border border-error/30 p-3 text-xs text-error">
                                        <ul class="list-disc list-inside space-y-0.5">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div>
                                    <label for="edit_transaction_date"
                                        class="block text-xs font-semibold text-neutral-700 mb-1">Tanggal
                                        Transaksi</label>
                                    <input id="edit_transaction_date" type="date" name="transaction_date"
                                        x-model="editDate" required
                                        class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 focus:border-brand-800 focus:ring-brand-800">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="edit_net_weight"
                                            class="block text-xs font-semibold text-neutral-700 mb-1">Bobot Bersih
                                            ({{ $recapPeriod->commodity->unit }})</label>
                                        <input id="edit_net_weight" type="number" name="net_weight" step="0.01"
                                            min="0" x-model="editWeight" required
                                            class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 tabular-nums focus:border-brand-800 focus:ring-brand-800">
                                    </div>
                                    <div>
                                        <label for="edit_actual_price"
                                            class="block text-xs font-semibold text-neutral-700 mb-1">Harga Aktual
                                            (Rp)</label>
                                        <input id="edit_actual_price" type="number" name="actual_price"
                                            step="0.01" min="0" x-model="editPrice" required
                                            class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 tabular-nums focus:border-brand-800 focus:ring-brand-800">
                                    </div>
                                </div>

                                <div>
                                    <label for="edit_notes"
                                        class="block text-xs font-semibold text-neutral-700 mb-1">Catatan
                                        (Opsional)</label>
                                    <input id="edit_notes" type="text" name="notes" maxlength="255"
                                        x-model="editNotes"
                                        class="w-full rounded-[6px] border-neutral-200 text-sm font-sans text-neutral-900 focus:border-brand-800 focus:ring-brand-800">
                                </div>

                                <div
                                    class="rounded-lg bg-trader-100/70 border border-trader-500/20 p-3 flex items-center justify-between">
                                    <span class="text-xs font-semibold text-trader-800">Pratinjau Subtotal Baru</span>
                                    <span class="text-sm font-bold text-neutral-900 tabular-nums"
                                        x-text="formatRupiah((Number(editWeight) || 0) * (Number(editPrice) || 0))">Rp
                                        0,00</span>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-2">
                                    <x-ui.button type="button" variant="secondary" size="md"
                                        @click="closeEdit()">
                                        Batal
                                    </x-ui.button>
                                    <x-ui.button type="submit" context="trader" size="md" icon="check">
                                        Simpan Perubahan
                                    </x-ui.button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
