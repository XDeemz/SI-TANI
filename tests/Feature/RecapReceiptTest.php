<?php

namespace Tests\Feature;

use App\Models\Commodity;
use App\Models\CommodityOffer;
use App\Models\RecapItem;
use App\Models\RecapPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapReceiptTest extends TestCase
{
    use RefreshDatabase;

    private function createSetup(array $periodAttributes = [], array $farmerAttributes = []): array
    {
        $farmer = User::factory()->create(array_merge([
            'name' => 'Petani Harjo',
            'phone' => '081211112222',
            'payment_info' => "Mandiri 1370001122334 a.n. Petani Harjo\nQRIS tersedia di lokasi panen",
        ], $farmerAttributes));

        $trader = User::factory()->create([
            'name' => 'Pedagang Maju',
            'phone' => '081399998888',
        ]);

        $commodity = Commodity::create([
            'farmer_id' => $farmer->id,
            'name' => 'Bawang Merah Super',
            'unit' => 'kg',
            'initial_daily_capacity' => 150.00,
            'remaining_daily_capacity' => 100.00,
            'estimated_harvest_date' => now()->addDays(7)->toDateString(),
            'status' => 'open',
        ]);

        $offer = CommodityOffer::create([
            'commodity_id' => $commodity->id,
            'trader_id' => $trader->id,
            'offered_daily_capacity' => 50.00,
            'offered_price' => 26000.00,
            'status' => 'approved',
            'responded_at' => now(),
        ]);

        $period = RecapPeriod::create(array_merge([
            'commodity_offer_id' => $offer->id,
            'commodity_id' => $commodity->id,
            'farmer_id' => $farmer->id,
            'trader_id' => $trader->id,
            'locked_capacity' => 50.00,
            'status' => 'closed',
            'started_at' => now()->subDays(3),
            'ended_at' => now()->subHour(),
            'total_amount' => 1850500.50,
        ], $periodAttributes));

        return compact('farmer', 'trader', 'commodity', 'offer', 'period');
    }

    public function test_unauthenticated_user_cannot_access_receipt(): void
    {
        ['period' => $period] = $this->createSetup();

        $this->get("/rekap/{$period->id}/nota")->assertRedirect('/login');
    }

    public function test_farmer_and_trader_can_view_receipt_with_all_required_fields_when_closed_or_paid(): void
    {
        ['farmer' => $farmer, 'trader' => $trader, 'period' => $period] = $this->createSetup([
            'status' => 'closed',
            'total_amount' => 1850500.50,
        ]);

        RecapItem::create([
            'recap_period_id' => $period->id,
            'transaction_date' => '2026-11-21',
            'net_weight' => 40.25,
            'actual_price' => 26000.00,
            'subtotal' => 1046500.00,
            'notes' => 'Setoran hari kedua',
        ]);

        RecapItem::create([
            'recap_period_id' => $period->id,
            'transaction_date' => '2026-11-20',
            'net_weight' => 30.00,
            'actual_price' => 26800.02,
            'subtotal' => 804000.50,
            'notes' => 'Setoran hari pertama',
        ]);

        $expectedCode = 'NOTA-' . str_pad((string) $period->id, 5, '0', STR_PAD_LEFT);

        // Status closed: dapat diakses oleh Petani & Pedagang (termasuk alias route)
        foreach ([$farmer, $trader] as $viewer) {
            $response = $this->actingAs($viewer)->get("/rekap/{$period->id}/nota");
            $response->assertOk();
            $response->assertSeeText($expectedCode);
            $response->assertSeeText('Bawang Merah Super');
            $response->assertSeeText('50,00 kg/hari');
            $response->assertSeeText('Petani Harjo');
            $response->assertSeeText('081211112222');
            $response->assertSeeText('Pedagang Maju');
            $response->assertSeeText('081399998888');
            $response->assertSeeText('Menunggu Pembayaran');
            $response->assertSeeText('70,25 kg');
            $response->assertSeeText('Rp 1.850.500,50');
            $response->assertSeeText('Rp 804.000,50');
            $response->assertSeeText('Rp 1.046.500,00');
            $response->assertSeeText('Mandiri 1370001122334 a.n. Petani Harjo');
            $response->assertSeeTextInOrder(['Setoran hari pertama', 'Setoran hari kedua']);
            $response->assertSee('window.print()', false);
        }

        // Status paid: menampilkan cap Lunas / Selesai dan tanggal pelunasan paid_at
        $paidAt = now();
        $period->update(['status' => 'paid', 'paid_at' => $paidAt]);

        $paidResponse = $this->actingAs($trader)->get(route('recap-periods.receipt', $period));
        $paidResponse->assertOk();
        $paidResponse->assertSeeText('Lunas / Selesai');
        $paidResponse->assertSeeText($paidAt->translatedFormat('d M Y, H:i'));
        $paidResponse->assertDontSeeText('Menunggu Pembayaran');
    }

    public function test_receipt_is_forbidden_when_period_is_ready_or_active(): void
    {
        ['farmer' => $farmer, 'trader' => $trader, 'period' => $period] = $this->createSetup([
            'status' => 'ready',
            'started_at' => null,
            'ended_at' => null,
            'total_amount' => 0.00,
        ]);

        // Status ready -> 403 untuk petani dan pedagang
        $this->actingAs($farmer)->get("/rekap/{$period->id}/nota")->assertForbidden();
        $this->actingAs($trader)->get("/rekap/{$period->id}/nota")->assertForbidden();

        // Status active -> 403 untuk petani dan pedagang
        $period->update(['status' => 'active', 'started_at' => now()]);
        $this->actingAs($farmer)->get("/rekap/{$period->id}/nota")->assertForbidden();
        $this->actingAs($trader)->get("/rekap/{$period->id}/nota")->assertForbidden();
    }

    public function test_third_party_user_cannot_view_receipt(): void
    {
        ['period' => $period] = $this->createSetup(['status' => 'closed']);
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get("/rekap/{$period->id}/nota")->assertForbidden();

        $period->update(['status' => 'paid', 'paid_at' => now()]);
        $this->actingAs($stranger)->get("/rekap/{$period->id}/nota")->assertForbidden();
    }

    public function test_show_page_displays_lihat_nota_button_only_when_closed_or_paid(): void
    {
        ['farmer' => $farmer, 'trader' => $trader, 'period' => $period] = $this->createSetup([
            'status' => 'ready',
            'started_at' => null,
            'ended_at' => null,
        ]);

        // ready -> tidak tampil
        $this->actingAs($trader)->get("/rekap/{$period->id}")
            ->assertOk()
            ->assertDontSeeText('Lihat Nota');

        // active -> tidak tampil
        $period->update(['status' => 'active', 'started_at' => now()]);
        $this->actingAs($farmer)->get("/rekap/{$period->id}")
            ->assertOk()
            ->assertDontSeeText('Lihat Nota');

        // closed -> tampil untuk petani dan pedagang
        $period->update(['status' => 'closed', 'ended_at' => now()]);
        foreach ([$farmer, $trader] as $viewer) {
            $this->actingAs($viewer)->get("/rekap/{$period->id}")
                ->assertOk()
                ->assertSeeText('Lihat Nota')
                ->assertSee(route('rekap.receipt', $period));
        }

        // paid -> tetap tampil untuk petani dan pedagang
        $period->update(['status' => 'paid', 'paid_at' => now()]);
        foreach ([$farmer, $trader] as $viewer) {
            $this->actingAs($viewer)->get("/rekap/{$period->id}")
                ->assertOk()
                ->assertSeeText('Lihat Nota')
                ->assertSee(route('rekap.receipt', $period));
        }
    }

    public function test_receipt_handles_zero_items_cancellation_and_empty_payment_info(): void
    {
        ['trader' => $trader, 'period' => $period] = $this->createSetup([
            'status' => 'closed',
            'total_amount' => 0.00,
        ], [
            'payment_info' => null,
        ]);

        $response = $this->actingAs($trader)->get("/rekap/{$period->id}/nota");
        $response->assertOk();
        $response->assertSeeText('0,00 kg');
        $response->assertSeeText('Rp 0,00');
        $response->assertSeeText('Tidak ada baris setoran panen harian yang tercatat');
        $response->assertSeeText('Informasi pembayaran belum diisi oleh petani');
    }
}
