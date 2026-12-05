<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use App\Models\RecapPeriod;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecapPeriodController extends Controller
{
    use AuthorizesRequests;

    /**
     * Tampilkan daftar ruang rekapitulasi terpisah berdasarkan peran kontekstual (Pedagang vs Petani).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Periode rekap di mana pengguna berperan sebagai Pedagang
        $traderRecaps = RecapPeriod::with(['commodity', 'commodityOffer', 'farmer', 'trader'])
            ->where('trader_id', $user->id)
            ->latest('updated_at')
            ->get();

        // Periode rekap di mana pengguna berperan sebagai Petani
        $farmerRecaps = RecapPeriod::with(['commodity', 'commodityOffer', 'farmer', 'trader'])
            ->where('farmer_id', $user->id)
            ->latest('updated_at')
            ->get();

        return view('recap-periods.index', compact('traderRecaps', 'farmerRecaps'));
    }

    /**
     * Tampilkan detail ruang rekap dan riwayat baris sheet per pasangan kontrak terisolasi.
     */
    public function show(Request $request, RecapPeriod $recapPeriod): View
    {
        $this->authorize('view', $recapPeriod);

        $recapPeriod->load([
            'commodity',
            'commodityOffer',
            'farmer',
            'trader',
            'recapItems' => function ($query) {
                $query->orderBy('transaction_date', 'asc');
            },
        ]);

        $user = $request->user();
        $isTrader = (int) $user->id === (int) $recapPeriod->trader_id;
        $isFarmer = (int) $user->id === (int) $recapPeriod->farmer_id;
        $formatRupiah = fn (float|int|string|null $amount): string => RecapPeriod::formatRupiah($amount);
        $formattedTotalAmount = RecapPeriod::formatRupiah($recapPeriod->total_amount);

        return view('recap-periods.show', compact(
            'recapPeriod',
            'isTrader',
            'isFarmer',
            'formatRupiah',
            'formattedTotalAmount'
        ));
    }

    /**
     * Mulai periode rekap oleh pedagang (ready -> active).
     */
    public function start(RecapPeriod $recapPeriod): RedirectResponse
    {
        $this->authorize('start', $recapPeriod);

        $recapPeriod->update([
            'status' => 'active',
            'started_at' => now(),
        ]);

        return back()->with('success', 'Periode rekapitulasi berhasil dimulai. Anda kini dapat mencatat baris setoran panen harian.');
    }

    /**
     * Akhiri periode rekap oleh pedagang dan hitung total akumulasi tagihan (active -> closed).
     */
    public function close(RecapPeriod $recapPeriod): RedirectResponse
    {
        $this->authorize('close', $recapPeriod);

        $totalAmount = 0.0;

        DB::transaction(function () use ($recapPeriod, &$totalAmount): void {
            $lockedPeriod = RecapPeriod::whereKey($recapPeriod->id)->lockForUpdate()->firstOrFail();

            if ($lockedPeriod->status !== 'active') {
                abort(403, 'Periode rekapitulasi tidak dalam status aktif.');
            }

            $totalAmount = round((float) $lockedPeriod->recapItems()->sum('subtotal'), 2);

            $lockedPeriod->update([
                'status' => 'closed',
                'ended_at' => now(),
                'total_amount' => $totalAmount,
            ]);
        });

        return back()->with('success', 'Periode rekapitulasi diakhiri. Total tagihan: ' . RecapPeriod::formatRupiah($totalAmount) . '.');
    }

    /**
     * Tandai periode rekap sebagai Lunas / Selesai oleh petani (closed -> paid)
     * serta kembalikan locked_capacity ke sisa kapasitas komoditas secara atomik.
     */
    public function markAsPaid(RecapPeriod $recapPeriod): RedirectResponse
    {
        $this->authorize('markAsPaid', $recapPeriod);

        $commodityUnit = 'kg';

        DB::transaction(function () use ($recapPeriod, &$commodityUnit) {
            $lockedPeriod = RecapPeriod::whereKey($recapPeriod->id)->lockForUpdate()->firstOrFail();

            if ($lockedPeriod->status !== 'closed') {
                abort(403, 'Periode rekapitulasi tidak dalam status menunggu pembayaran.');
            }

            $commodity = Commodity::whereKey($lockedPeriod->commodity_id)->lockForUpdate()->firstOrFail();

            $lockedPeriod->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $commodity->remaining_daily_capacity = min(
                (float) $commodity->initial_daily_capacity,
                round((float) $commodity->remaining_daily_capacity + (float) $lockedPeriod->locked_capacity, 2)
            );
            $commodity->save();

            $commodityUnit = $commodity->unit;
        });

        return redirect()
            ->route('rekap.show', $recapPeriod)
            ->with(
                'success',
                'Transaksi berhasil ditandai Lunas / Selesai. Kapasitas harian komoditas sebesar '
                . number_format((float) $recapPeriod->locked_capacity, 2, ',', '.')
                . " {$commodityUnit}/hari telah dikembalikan ke komoditas terkait."
            );
    }

    /**
     * Tampilkan halaman nota resmi siap cetak/simpan (F-12) saat periode sudah 'closed' atau 'paid'.
     */
    public function receipt(RecapPeriod $recapPeriod): View
    {
        $this->authorize('viewReceipt', $recapPeriod);

        $recapPeriod->load([
            'commodity',
            'commodityOffer',
            'farmer',
            'trader',
            'recapItems' => function ($query) {
                $query->orderBy('transaction_date', 'asc');
            },
        ]);

        $totalWeight = round((float) $recapPeriod->recapItems->sum('net_weight'), 2);
        $formatRupiah = fn (float|int|string|null $amount): string => RecapPeriod::formatRupiah($amount);

        return view('recap-periods.receipt', compact('recapPeriod', 'totalWeight', 'formatRupiah'));
    }
}
