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

    public function test_form_controls_input_textarea_select_checkbox_radio_toggle_render_design_tokens(): void
    {
        $input = Blade::render('<x-ui.input label="Nama" name="name" placeholder="Isi nama" error="Wajib diisi" :required="true" />');
        $this->assertStringContainsString('text-[#46514A]', $input);
        $this->assertStringContainsString('border-[#C43D3D]', $input);
        $this->assertStringContainsString('Wajib diisi', $input);

        $disabledTextarea = Blade::render('<x-ui.textarea label="Catatan" name="notes" :disabled="true" />');
        $this->assertStringContainsString('bg-[#E4E8E3]', $disabledTextarea);
        $this->assertStringContainsString('disabled', $disabledTextarea);

        $select = Blade::render('<x-ui.select label="Status" name="status" :options="[\'open\' => \'Terbuka\', \'closed\' => \'Tutup\']" selected="open" />');
        $this->assertStringContainsString('hover:bg-[#E4E8E3]', $select);
        $this->assertStringContainsString('<svg', $select);

        $checkbox = Blade::render('<x-ui.checkbox label="Setuju" name="agree" :checked="true" />');
        $this->assertStringContainsString('peer-checked:bg-[#205438]', $checkbox);

        $radio = Blade::render('<x-ui.radio label="Tunai" name="method" value="cash" :checked="true" />');
        $this->assertStringContainsString('peer-checked:border-[#205438]', $radio);

        $toggle = Blade::render('<x-ui.toggle label="Aktifkan" name="active" :checked="true" />');
        $this->assertStringContainsString('peer-checked:bg-[#205438]', $toggle);
    }

    public function test_navigation_and_date_picker_components_render_design_tokens(): void
    {
        $breadcrumb = Blade::render('<x-ui.breadcrumb :items="[[\'label\' => \'Beranda\', \'href\' => \'/\'], [\'label\' => \'Detail\']]" />');
        $this->assertStringContainsString('text-[#205438]', $breadcrumb);
        $this->assertStringContainsString('text-[#46514A]', $breadcrumb);

        $tabs = Blade::render('<x-ui.tabs :items="[[\'label\' => \'Semua\', \'count\' => \'05\', \'active\' => true], [\'label\' => \'Menunggu\', \'count\' => \'02\']]" />');
        $this->assertStringContainsString('border-[#205438]', $tabs);
        $this->assertStringContainsString('bg-[#9CA3AF]', $tabs);

        $pills = Blade::render('<x-ui.pills :items="[[\'label\' => \'Aktif\', \'count\' => 3, \'active\' => true], [\'label\' => \'Selesai\', \'count\' => 1]]" />');
        $this->assertStringContainsString('bg-[#E4E8E3]', $pills);
        $this->assertStringContainsString('bg-[#FFFFFF]', $pills);

        $pagination = Blade::render('<x-ui.pagination :currentPage="2" :lastPage="3" baseUrl="/rekap" />');
        $this->assertStringContainsString('bg-[#205438]', $pagination);
        $this->assertStringContainsString('hover:bg-[#EAF2EC]', $pagination);

        $picker = Blade::render('<x-ui.date-picker label="Periode" name="start_date" mode="range" value="2026-12-01" endValue="2026-12-10" />');
        $this->assertStringContainsString('bg-[#EAF2EC]', $picker);
        $this->assertStringContainsString('bg-[#205438]', $picker);
        $this->assertStringContainsString('name="start_date_end"', $picker);
    }
}
