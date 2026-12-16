<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\SiteVisit;
use App\Models\User;
use App\Support\Traffic;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrafficTest extends TestCase
{
    use RefreshDatabase;

    private const PHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';

    private const DESKTOP = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 Edg/130.0';

    protected function setUp(): void
    {
        parent::setUp();
        config(['balehaven.geo_lookup' => false]);
    }

    public function test_page_views_record_device_source_and_locale_without_ip(): void
    {
        $this->withHeaders(['User-Agent' => self::PHONE, 'Referer' => 'https://www.google.com/search?q=bali'])
            ->withCookie('lang', 'en')->get('/unit-harga?x=1')->assertOk();

        $visit = SiteVisit::sole();
        $this->assertSame(['view', '/unit-harga', 'en', 'mobile', 'Safari', 'iOS'], [$visit->kind, $visit->path, $visit->locale, $visit->device, $visit->browser, $visit->os]);
        $this->assertSame(['google.com', 'organic'], [$visit->source, $visit->medium]);
        $this->assertSame(16, strlen($visit->visitor));
        $this->assertStringNotContainsString('127.0.0.1', json_encode($visit->toArray()));
    }

    public function test_locale_prefix_is_removed_and_utm_wins_over_referrer(): void
    {
        $this->withHeaders(['User-Agent' => self::DESKTOP, 'Referer' => 'https://example.org/'])
            ->get('/ja/gallery?utm_source=Instagram&utm_medium=social&utm_campaign=Launch')->assertOk();

        $visit = SiteVisit::sole();
        $this->assertSame('/gallery', $visit->path);
        $this->assertSame(['instagram', 'social', 'launch', 'Edge', 'Windows', 'desktop'], [$visit->source, $visit->medium, $visit->campaign, $visit->browser, $visit->os, $visit->device]);
    }

    public function test_bots_cms_assets_and_staff_are_not_counted(): void
    {
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/cms/login')->assertOk();
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/lang/en');
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/tidak-ada')->assertNotFound();
        $this->assertSame(0, SiteVisit::count());

        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('role', 'super_admin')->firstOrFail())
            ->withHeaders(['User-Agent' => self::DESKTOP])->get('/')->assertOk();
        $this->assertSame(0, SiteVisit::count());
    }

    public function test_internal_navigation_is_not_a_traffic_source(): void
    {
        $this->withHeaders(['User-Agent' => self::DESKTOP, 'Referer' => 'http://localhost/'])->get('/faq')->assertOk();
        $this->assertSame('(internal)', SiteVisit::sole()->source);
    }

    public function test_whatsapp_and_lead_events_are_recorded_and_validated(): void
    {
        $h = ['User-Agent' => self::PHONE];
        $this->withHeaders($h)->post('/t/e', ['name' => 'whatsapp_click', 'label' => 'fab', 'path' => '/en/unit-harga?private=1'])->assertNoContent();
        $this->withHeaders($h)->post('/t/e', ['name' => 'drop_table'])->assertSessionHasErrors('name');

        $event = SiteVisit::events('whatsapp_click')->sole();
        $this->assertSame(['fab', '/unit-harga', 'mobile'], [$event->label, $event->path, $event->device]);
        $this->assertSame(0, SiteVisit::views()->count());
    }

    public function test_dashboard_needs_permission_and_summarises_visits(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->get(route('admin.traffic'))->assertRedirect(route('admin.login'));

        $h = ['User-Agent' => self::PHONE, 'Referer' => 'https://l.instagram.com/'];
        $this->withHeaders($h)->get('/')->assertOk();
        $this->withHeaders($h)->get('/faq')->assertOk();
        $this->withHeaders($h)->post('/t/e', ['name' => 'whatsapp_click', 'label' => 'footer']);
        Lead::create(['name' => 'Budi', 'whatsapp' => '628111', 'purpose' => 'Investasi', 'unit_interest' => 'Studio A']);

        $viewer = User::create(['name' => 'V', 'email' => 'v@test.id', 'password' => 'secret-123', 'role' => 'viewer', 'is_active' => true]);
        $this->actingAs($viewer)->get(route('admin.traffic'))->assertForbidden();

        $admin = User::where('role', 'super_admin')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.traffic', ['range' => 7]))->assertOk()
            ->assertSee('Traffic Website')
            ->assertSee('instagram.com')
            ->assertSee('Ponsel')
            ->assertSee('Footer')
            ->assertSee('/faq');
    }

    public function test_sitemap_and_robots_cover_public_pages_only(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/en/gallery', $xml);
        $this->assertStringContainsString('hreflang="ja"', $xml);
        $this->assertStringNotContainsString('/cms', $xml);
        $this->assertStringContainsString('Disallow: /cms', file_get_contents(public_path('robots.txt')));
    }

    public function test_user_agent_parsing(): void
    {
        $this->assertSame('tablet', Traffic::device('Mozilla/5.0 (Linux; Android 13; SM-X700) AppleWebKit/537.36 Chrome/120 Safari/537.36'));
        $this->assertSame('Instagram (app)', Traffic::browser('Mozilla/5.0 (iPhone) AppleWebKit Mobile/15E148 Instagram 300.0'));
        $this->assertTrue(Traffic::isBot(null));
        $this->assertFalse(Traffic::isBot(self::DESKTOP));
    }
}
