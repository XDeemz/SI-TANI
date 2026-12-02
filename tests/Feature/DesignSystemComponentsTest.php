<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class DesignSystemComponentsTest extends TestCase
{
    public function test_icon_component_renders_inline_flaticon_svg_with_current_color(): void
    {
        $html = Blade::render('<x-ui.icon name="leaf" class="w-5 h-5 text-brand-800" />');

        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString('fill="currentColor"', $html);
        $this->assertStringContainsString('w-5 h-5 text-brand-800', $html);
        $this->assertStringNotContainsString('fill="#374957"', $html);

        // Missing icon fails gracefully without exception
        $missing = Blade::render('<x-ui.icon name="non-existent-icon-xyz" />');
        $this->assertSame('', trim($missing));
    }

    public function test_button_component_supports_contexts_variants_sizes_and_disabled(): void
    {
        $farmerPrimary = Blade::render('<x-ui.button context="farmer" size="lg" icon="leaf">Simpan</x-ui.button>');
        $this->assertStringContainsString('bg-farmer-700', $farmerPrimary);
        $this->assertStringContainsString('h-10 px-4', $farmerPrimary);
        $this->assertStringContainsString('<svg', $farmerPrimary);

        $traderSecondary = Blade::render('<x-ui.button context="trader" variant="secondary" size="sm" href="/rekap">Lihat</x-ui.button>');
        $this->assertStringContainsString('<a', $traderSecondary);
        $this->assertStringContainsString('bg-neutral-0', $traderSecondary);
        $this->assertStringContainsString('border-neutral-200', $traderSecondary);
        $this->assertStringContainsString('h-6 px-2', $traderSecondary);

        $dangerDisabled = Blade::render('<x-ui.button variant="danger" :disabled="true">Hapus</x-ui.button>');
        $this->assertStringContainsString('bg-error', $dangerDisabled);
        $this->assertStringContainsString('disabled', $dangerDisabled);
    }

    public function test_status_badge_and_card_components_render_official_tokens(): void
    {
        $open = Blade::render('<x-ui.status-badge status="open" type="commodity" />');
        $this->assertStringContainsString('text-success', $open);
        $this->assertStringContainsString('Dibuka', $open);

        $closedCommodity = Blade::render('<x-ui.status-badge status="closed" type="commodity" />');
        $this->assertStringContainsString('text-error', $closedCommodity);
        $this->assertStringContainsString('Ditutup', $closedCommodity);

        $closedRecap = Blade::render('<x-ui.status-badge status="closed" />');
        $this->assertStringContainsString('text-warning', $closedRecap);
        $this->assertStringContainsString('Menunggu Pembayaran', $closedRecap);

        $readyRecap = Blade::render('<x-ui.status-badge status="ready" />');
        $this->assertStringContainsString('text-info', $readyRecap);
        $this->assertStringContainsString('Siap Dimulai', $readyRecap);

        $card = Blade::render('<x-ui.card>Konten Kartu</x-ui.card>');
        $this->assertStringContainsString('bg-neutral-0', $card);
        $this->assertStringContainsString('border-neutral-200', $card);
        $this->assertStringContainsString('rounded-xl', $card);
        $this->assertStringContainsString('Konten Kartu', $card);
    }

    public function test_guest_layout_loads_google_fonts_and_official_background(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Plus+Jakarta+Sans', false);
        $response->assertSee('Inter', false);
        $response->assertSee('bg-neutral-50', false);
        $response->assertSee('text-neutral-900', false);
        $response->assertSee('Vertical_Emerald.png', false);

        $registerResponse = $this->get('/register');
        $registerResponse->assertOk();
        $registerResponse->assertSee('Vertical_Emerald.png', false);
    }

    public function test_welcome_and_navigation_render_official_brand_logos(): void
    {
        $welcome = $this->get('/');
        $welcome->assertOk();
        $welcome->assertSee('Horizontal_Emerald.png', false);
        $welcome->assertSee('SI-TANI');
    }
}
