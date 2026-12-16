<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\UnitType;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppMessageTest extends TestCase
{
    use RefreshDatabase;

    private const ID = 'Halo, saya tertarik dengan Bale Haven. Saya menghubungi melalui website.';

    private const ZH = '你好，我对 Bale Haven 很感兴趣。我是通过网站联系你们的。';

    protected function setUp(): void
    {
        parent::setUp();
        config(['balehaven.geo_lookup' => false]);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_whatsapp_buttons_open_with_a_message_in_the_visitor_language(): void
    {
        $this->withCookie('lang', 'id')->get(route('home'))->assertOk()
            ->assertSee('?text='.rawurlencode(self::ID), false);

        $this->withCookie('lang', 'zh')->get(route('home'))->assertOk()
            ->assertSee('?text='.rawurlencode(self::ZH), false)
            ->assertDontSee(rawurlencode(self::ID), false);
    }

    public function test_after_the_form_the_whatsapp_message_is_in_the_visitor_language_but_the_lead_stays_indonesian(): void
    {
        $unit = UnitType::where('is_published', true)->where('name', '1 Bedroom')->firstOrFail();

        $this->withCookie('lang', 'zh')->post(route('inquiry.store'), [
            'name' => 'Li Wei', 'whatsapp' => '081234567890', 'purpose' => 'Investasi',
            'unit_interest' => $unit->label, 'privacy_consent' => '1',
        ])->assertRedirect(route('inquiry.thanks'));

        $this->assertSame($unit->label, Lead::sole()->unit_interest);

        $message = '你好 Bale Haven，我对 '.__('1 Bedroom', [], 'zh').' · '.str_replace(',', '.', trim(substr($unit->label, strlen($unit->name)), ' ·')).' 户型很感兴趣。我是通过网站联系你们的。';
        $this->withCookie('lang', 'zh')->get(route('inquiry.thanks'))->assertOk()
            ->assertSee('?text='.rawurlencode($message), false)
            ->assertDontSee('Saya menghubungi', false);
    }

    public function test_google_tag_manager_snippet_replaces_direct_ga4_when_configured(): void
    {
        config(['balehaven.gtm_id' => 'GTM-5J8KQGBF', 'balehaven.ga4_id' => 'G-TEST123']);

        $this->get(route('home'))->assertOk()
            ->assertSee("'gtm.start'", false)
            ->assertSee('GTM-5J8KQGBF', false)
            ->assertSee('googletagmanager.com/ns.html?id=GTM-5J8KQGBF', false)
            ->assertDontSee('googletagmanager.com/gtag/js', false);

        config(['balehaven.gtm_id' => null]);
        $this->get(route('home'))->assertOk()
            ->assertDontSee('ns.html', false)
            ->assertSee('googletagmanager.com/gtag/js?id=G-TEST123', false);
    }

    public function test_indonesian_message_is_unchanged(): void
    {
        $unit = UnitType::where('is_published', true)->firstOrFail();
        $this->withCookie('lang', 'id')->post(route('inquiry.store'), [
            'name' => 'Budi', 'whatsapp' => '081234567890', 'purpose' => 'Investasi',
            'unit_interest' => $unit->label, 'privacy_consent' => '1',
        ]);

        $this->withCookie('lang', 'id')->get(route('inquiry.thanks'))
            ->assertSee('?text='.rawurlencode('Halo Bale Haven, saya tertarik dengan unit '.$unit->label.'. Saya menghubungi melalui website.'), false);
    }
}
