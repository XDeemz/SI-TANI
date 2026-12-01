<?php

namespace Tests\Feature;

use App\Models\Commodity;
use App\Models\CommodityOffer;
use App\Models\RecapPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapPaymentConfirmationTest extends TestCase
{
    use RefreshDatabase;

    private function createClosedContract(array $commodityAttributes = [], array $periodAttributes = []): array
    {
        $farmer = User::factory()->create([
            'name' => 'Petani Gunawan',
            'phone' => '081234567890',
            'payment_info' => 'BRI 1122-3344-5566 a.n. Gunawan / Tunai',
        ]);

        $trader = User::factory()->create([
            'name' => 'Pedagang Sentosa',
            'phone' => '089876543210',
        ]);

        $commodity = Commodity::create(array_merge([
            'farmer_id' => $farmer->id,
            'name' => 'Cabai Rawit Merah',
            'unit' => 'kg',
            'initial_daily_capacity' => 100.00,
            'remaining_daily_capacity' => 60.00,
            'estimated_harvest_date' => now()->addDays(5)->toDateString(),
            'status' => 'open',
        ], $commodityAttributes));

        $offer = CommodityOffer::create([
            'commodity_id' => $commodity->id,
            'trader_id' => $trader->id,
            'offered_daily_capacity' => 40.00,
            'offered_price' => 30000.00,
            'status' => 'approved',
            'responded_at' => now(),
        ]);

        $period = RecapPeriod::create(array_merge([
            'commodity_offer_id' => $offer->id,
            'commodity_id' => $commodity->id,
            'farmer_id' => $farmer->id,
            'trader_id' => $trader->id,
            'locked_capacity' => 40.00,
            'status' => 'closed',
            'started_at' => now()->subDays(3),
            'ended_at' => now()->subHour(),
            'total_amount' => 1200000.00,
        ], $periodAttributes));

        return compact('farmer', 'trader', 'commodity', 'offer', 'period');
    }

    public function test_unauthenticated_user_cannot_mark_period_as_paid(): void
    {
        ['period' => $period] = $this->createClosedContract();

        $this->patch("/rekap/{$period->id}/mark-paid")->assertRedirect('/login');
        $this->post("/rekap/{$period->id}/mark-paid")->assertRedirect('/login');
    }

    public function test_farmer_can_mark_closed_period_as_paid_and_restore_locked_capacity(): void
    {
        ['farmer' => $farmer, 'commodity' => $commodity, 'period' => $period] = $this->createClosedContract([
            'initial_daily_capacity' => 100.00,
            'remaining_daily_capacity' => 60.00,
        ], [
            'locked_capacity' => 40.00,
            'status' => 'closed',
        ]);

        $response = $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid");

        $response->assertRedirect(route('rekap.show', $period));
        $response->assertSessionHas('success');

        $period->refresh();
        $commodity->refresh();

        $this->assertSame('paid', $period->status);
        $this->assertNotNull($period->paid_at);
        $this->assertSame('100.00', (string) $commodity->remaining_daily_capacity);
    }

    public function test_capacity_restoration_never_exceeds_initial_daily_capacity(): void
    {
        // Misal petani menurunkan atau sisa kapasitas sudah mendekati batas atas
        ['farmer' => $farmer, 'commodity' => $commodity, 'period' => $period] = $this->createClosedContract([
            'initial_daily_capacity' => 100.00,
            'remaining_daily_capacity' => 85.00,
        ], [
            'locked_capacity' => 40.00,
            'status' => 'closed',
        ]);

        $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid")
            ->assertRedirect(route('rekap.show', $period));

        $period->refresh();
        $commodity->refresh();

        $this->assertSame('paid', $period->status);
        $this->assertSame('100.00', (string) $commodity->remaining_daily_capacity);
    }

    public function test_deal_cancellation_with_zero_total_amount_can_be_marked_paid_and_restores_full_capacity(): void
    {
        ['farmer' => $farmer, 'trader' => $trader, 'commodity' => $commodity, 'period' => $period] = $this->createClosedContract([
            'initial_daily_capacity' => 120.00,
            'remaining_daily_capacity' => 70.00,
        ], [
            'locked_capacity' => 50.00,
            'status' => 'ready',
            'started_at' => null,
            'ended_at' => null,
            'total_amount' => 0.00,
        ]);

        // Pedagang memulai lalu langsung mengakhiri periode dengan total_amount = 0.00 (batal transaksi)
        $this->actingAs($trader)->patch("/rekap/{$period->id}/start")->assertSessionHas('success');
        $this->actingAs($trader)->patch("/rekap/{$period->id}/close")->assertSessionHas('success');

        $period->refresh();
        $this->assertSame('closed', $period->status);
        $this->assertSame('0.00', (string) $period->total_amount);

        // Petani menandai Lunas / Selesai via alias route untuk memulihkan kapasitas terkunci
        $this->actingAs($farmer)->post("/recap-periods/{$period->id}/mark-paid")
            ->assertRedirect(route('rekap.show', $period))
            ->assertSessionHas('success');

        $period->refresh();
        $commodity->refresh();

        $this->assertSame('paid', $period->status);
        $this->assertNotNull($period->paid_at);
        $this->assertSame('120.00', (string) $commodity->remaining_daily_capacity);
    }

    public function test_multi_buyer_isolation_restores_only_settled_traders_locked_capacity(): void
    {
        $farmer = User::factory()->create();
        $trader1 = User::factory()->create();
        $trader2 = User::factory()->create();

        $commodity = Commodity::create([
            'farmer_id' => $farmer->id,
            'name' => 'Beras Pandan Wangi',
            'unit' => 'kg',
            'initial_daily_capacity' => 200.00,
            'remaining_daily_capacity' => 50.00, // 80 + 70 sudah terkunci
            'estimated_harvest_date' => now()->addDays(10)->toDateString(),
            'status' => 'open',
        ]);

        $offer1 = CommodityOffer::create([
            'commodity_id' => $commodity->id,
            'trader_id' => $trader1->id,
            'offered_daily_capacity' => 80.00,
            'offered_price' => 14000.00,
            'status' => 'approved',
            'responded_at' => now(),
        ]);

        $period1 = RecapPeriod::create([
            'commodity_offer_id' => $offer1->id,
            'commodity_id' => $commodity->id,
            'farmer_id' => $farmer->id,
            'trader_id' => $trader1->id,
            'locked_capacity' => 80.00,
            'status' => 'closed',
            'started_at' => now()->subDays(2),
            'ended_at' => now()->subHour(),
            'total_amount' => 1120000.00,
        ]);

        $offer2 = CommodityOffer::create([
            'commodity_id' => $commodity->id,
            'trader_id' => $trader2->id,
            'offered_daily_capacity' => 70.00,
            'offered_price' => 14500.00,
            'status' => 'approved',
            'responded_at' => now(),
        ]);

        $period2 = RecapPeriod::create([
            'commodity_offer_id' => $offer2->id,
            'commodity_id' => $commodity->id,
            'farmer_id' => $farmer->id,
            'trader_id' => $trader2->id,
            'locked_capacity' => 70.00,
            'status' => 'closed',
            'started_at' => now()->subDays(2),
            'ended_at' => now()->subHour(),
            'total_amount' => 1015000.00,
        ]);

        // Petani melunasi transaksi pedagang 1 saja
        $this->actingAs($farmer)->patch("/rekap/{$period1->id}/mark-paid")
            ->assertRedirect(route('rekap.show', $period1));

        $period1->refresh();
        $period2->refresh();
        $commodity->refresh();

        $this->assertSame('paid', $period1->status);
        $this->assertSame('closed', $period2->status);
        $this->assertNull($period2->paid_at);
        // 50.00 + 80.00 = 130.00 (porsi 70.00 milik pedagang 2 tetap terkunci)
        $this->assertSame('130.00', (string) $commodity->remaining_daily_capacity);
    }

    public function test_authorization_and_idempotency_prevent_unauthorized_or_duplicate_capacity_restoration(): void
    {
        ['farmer' => $farmer, 'trader' => $trader, 'commodity' => $commodity, 'period' => $period] = $this->createClosedContract([
            'initial_daily_capacity' => 100.00,
            'remaining_daily_capacity' => 20.00,
        ], [
            'locked_capacity' => 40.00,
            'status' => 'ready',
            'started_at' => null,
            'ended_at' => null,
        ]);
        $stranger = User::factory()->create();

        // Status 'ready' -> ditolak 403 bahkan untuk petani
        $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid")->assertForbidden();
        $this->assertSame('20.00', (string) $commodity->fresh()->remaining_daily_capacity);

        // Status 'active' -> ditolak 403
        $period->update(['status' => 'active', 'started_at' => now()]);
        $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid")->assertForbidden();
        $this->assertSame('20.00', (string) $commodity->fresh()->remaining_daily_capacity);

        // Status 'closed' -> pedagang dan pihak ketiga tetap ditolak 403
        $period->update(['status' => 'closed', 'ended_at' => now()]);
        $this->actingAs($trader)->patch("/rekap/{$period->id}/mark-paid")->assertForbidden();
        $this->actingAs($stranger)->patch("/rekap/{$period->id}/mark-paid")->assertForbidden();
        $this->assertSame('closed', $period->fresh()->status);
        $this->assertSame('20.00', (string) $commodity->fresh()->remaining_daily_capacity);

        // Petani melunasi sekali -> berhasil (20.00 + 40.00 = 60.00)
        $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid")
            ->assertRedirect(route('rekap.show', $period));
        $this->assertSame('paid', $period->fresh()->status);
        $this->assertSame('60.00', (string) $commodity->fresh()->remaining_daily_capacity);

        // Permintaan ulang pada status 'paid' ditolak 403 dan kapasitas tidak bertambah ganda
        $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid")->assertForbidden();
        $this->assertSame('60.00', (string) $commodity->fresh()->remaining_daily_capacity);
    }

    public function test_show_displays_payment_confirmation_controls_and_status_for_farmer_and_trader(): void
    {
        ['farmer' => $farmer, 'trader' => $trader, 'period' => $period] = $this->createClosedContract([], [
            'locked_capacity' => 40.00,
            'status' => 'closed',
        ]);

        // Saat closed: petani melihat tombol Tandai Lunas / Selesai; pedagang melihat info menunggu konfirmasi
        $farmerClosedView = $this->actingAs($farmer)->get("/rekap/{$period->id}");
        $farmerClosedView->assertOk();
        $farmerClosedView->assertSeeText('Tandai Lunas / Selesai');
        $farmerClosedView->assertSee(route('rekap.mark-paid', $period));

        $traderClosedView = $this->actingAs($trader)->get("/rekap/{$period->id}");
        $traderClosedView->assertOk();
        $traderClosedView->assertDontSeeText('Tandai Lunas / Selesai');
        $traderClosedView->assertSeeText('Tagihan sedang menunggu konfirmasi pelunasan dari petani');

        // Setelah paid: tombol hilang dan keduanya melihat status Lunas / Selesai, paid_at, serta info kapasitas kembali
        $this->actingAs($farmer)->patch("/rekap/{$period->id}/mark-paid")
            ->assertRedirect(route('rekap.show', $period));
        $period->refresh();

        foreach ([$farmer, $trader] as $viewer) {
            $paidView = $this->actingAs($viewer)->get("/rekap/{$period->id}");
            $paidView->assertOk();
            $paidView->assertSeeText('Lunas / Selesai');
            $paidView->assertSeeText($period->paid_at->translatedFormat('d M Y, H:i'));
            $paidView->assertSeeText('40,00 kg/hari');
            $paidView->assertSeeText('telah dikembalikan');
            $paidView->assertDontSeeText('Tandai Lunas / Selesai');
        }
    }
}
