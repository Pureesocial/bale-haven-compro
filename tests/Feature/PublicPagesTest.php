<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Setting;
use App\Models\UnitType;
use App\Models\User;
use App\Support\Content;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cms_faq_updates_only_the_selected_language(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('role', 'super_admin')->firstOrFail());
        $editor = route('admin.content.edit', 'faq-en');
        $this->get($editor)->assertOk()->assertSee('What is leasehold?');
        $values = ['title' => 'Buyer questions', 'items' => [
            ['question' => 'Second topic first?', 'answer' => 'Answer two.'],
            ['question' => 'First topic second?', 'answer' => 'Answer one.'],
        ]];
        $this->put($editor, ['values' => $values])->assertRedirect($editor);
        $this->put($editor, ['values' => ['title' => 'Invalid', 'items' => [['question' => 'Incomplete']]]])
            ->assertSessionHasErrors('values.items.0.answer');
        $this->get('/en/faq')->assertOk()->assertSeeInOrder(['Buyer questions', 'Second topic first?', 'First topic second?'])
            ->assertDontSee('What is leasehold?');
        $this->withCookie('lang', 'id')->get('/faq')->assertOk()->assertSee('Apa itu leasehold?')->assertDontSee('Buyer questions');
    }

    public function test_pre_advertising_copy_metadata_and_whatsapp_links(): void
    {
        $this->seed(DatabaseSeeder::class);
        foreach (['hero', 'instagram', 'leasehold', 'contact', 'market', 'menu'] as $group) {
            Content::save($group, Content::defaults($group));
        }

        $this->withCookie('lang', 'id')->get(route('home'))->assertOk()
            ->assertSee('Skema leasehold 28 tahun merupakan perjanjian sewa jangka panjang yang terbuka untuk WNI maupun WNA.')
            ->assertSee('Jaminan sewa 8% berlaku untuk pembelian langsung dari developer')
            ->assertSee('Angka investasi adalah estimasi, bukan jaminan hasil, kecuali jaminan sewa 8% selama 12 bulan pertama sesuai perjanjian Notariil.')
            ->assertDontSee('Status kepemilikan WNA/WNI')
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('Saya%20menghubungi%20melalui%20website', false)
            ->assertSee('href="'.route('roi').'"', false);

        $this->withCookie('lang', 'id')->get(route('contact'))->assertOk()
            ->assertSee('name="dial" required', false);
        $this->withCookie('lang', 'id')->get(route('faq'))->assertOk()
            ->assertSeeInOrder(['Apakah WNI dan WNA dapat menggunakan skema leasehold?', 'Apa itu leasehold?']);
        $this->withCookie('lang', 'en')->get(route('home'))->assertOk()
            ->assertSee('<title>Investment Apartments in Kuta by PT Kizuna Jepang Indonesia - Bale Haven</title>', false)
            ->assertSee('The 8% rental guarantee applies to purchases directly from the developer');
        $this->withCookie('lang', 'ja')->get(route('home'))->assertOk()
            ->assertSee('不動産投資はフリーホールドである必要はありません。');
    }

    public function test_visit_request_keeps_international_phone_and_requested_appointment(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
        $date = today()->addWeek()->toDateString();
        $payload = [
            'name' => 'Visit test', 'whatsapp' => '09012345678', 'dial' => '81',
            'purpose' => 'Investasi', 'unit_interest' => UnitType::firstOrFail()->label,
            'visit' => '1', 'visit_mode' => 'online', 'visit_date' => $date,
        ];
        $this->post(route('inquiry.store'), $payload)->assertSessionHasErrors('privacy_consent');
        $this->assertDatabaseCount('leads', 0);
        $this->post(route('inquiry.store'), $payload + ['privacy_consent' => '1'])
            ->assertRedirect(route('inquiry.thanks'));
        $this->assertDatabaseHas('leads', [
            'whatsapp' => '+819012345678',
            'notes' => 'Permintaan kunjungan: '.$date.' · Konsultasi online',
        ]);
    }

    public function test_legacy_localised_contact_url_keeps_selected_unit(): void
    {
        $this->get('/ja/hubungi-kami?unit=Studio%20A')
            ->assertMovedPermanently()
            ->assertRedirect(route('contact.ja', ['unit' => 'Studio A']));
    }

    public function test_marketing_copy_migration_updates_defaults_without_overwriting_custom_content(): void
    {
        Setting::updateOrCreate(['key' => 'developer'], ['value' => json_encode([
            'note' => 'PBG (Persetujuan Bangunan Gedung) telah terbit. Informasi Perjanjian Kontrak Awal (PPSM), notaris, dan hak pelanggan akan dijelaskan lengkap oleh tim legal sebelum proses akad.',
            'title' => 'Custom title',
        ], JSON_THROW_ON_ERROR)]);
        Setting::updateOrCreate(['key' => 'contact'], ['value' => json_encode(['disclaimer' => 'Custom disclaimer'], JSON_THROW_ON_ERROR)]);

        $migration = require database_path('migrations/2026_12_13_004818_update_existing_marketing_copy.php');
        $migration->up();

        $developer = json_decode(Setting::findOrFail('developer')->value, true, 512, JSON_THROW_ON_ERROR);
        $this->assertStringContainsString('Notariil', $developer['note']);
        $this->assertSame('Custom title', $developer['title']);
        $contact = json_decode(Setting::findOrFail('contact')->value, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('Custom disclaimer', $contact['disclaimer']);
    }

    public function test_analytics_identifies_only_successful_inquiries(): void
    {
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
        config(['balehaven.ga4_id' => 'G-TEST123', 'balehaven.meta_pixel_id' => '123456789']);
        $unit = UnitType::where('is_published', true)->firstOrFail();

        $this->get(route('home'))->assertOk()
            ->assertSee('G-TEST123')
            ->assertSee('123456789')
            ->assertSee('js/analytics.js', false);
        $this->get(route('inquiry.thanks'))->assertOk()->assertDontSee('data-lead-id', false);
        $this->from(route('contact'))->post(route('inquiry.store'), [])->assertSessionHasErrors();
        $this->get(route('inquiry.thanks'))->assertDontSee('data-lead-id', false);

        $this->post(route('inquiry.store'), [
            'name' => 'Private Name', 'whatsapp' => '081234567890', 'purpose' => 'Investasi',
            'unit_interest' => $unit->label, 'privacy_consent' => '1', 'ad_code' => 'private-code',
        ])->assertRedirect(route('inquiry.thanks'));
        $lead = Lead::where('name', 'Private Name')->firstOrFail();
        $this->get(route('inquiry.thanks'))->assertOk()
            ->assertSee('data-lead-id="'.$lead->id.'"', false)
            ->assertDontSee('Private%20Name', false)
            ->assertDontSee('private-code', false);
        $this->get(route('inquiry.thanks'))->assertDontSee('data-lead-id', false);
    }

    public function test_analytics_tags_are_not_loaded_without_ids(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['balehaven.ga4_id' => null, 'balehaven.meta_pixel_id' => null]);

        $this->get(route('home'))->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false)
            ->assertDontSee('connect.facebook.net/en_US/fbevents.js', false);
    }

    public function test_content_editor_identifies_each_section_and_its_preview(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'super_admin')->firstOrFail();
        $this->actingAs($admin);

        foreach (array_keys(config('content.groups')) as $group) {
            $this->get(route('admin.content.edit', $group))->assertOk()
                ->assertSee('aria-current="page"', false)
                ->assertSee('Lihat bagian di website');
        }

        $this->get(route('admin.content.edit', 'gallery'))->assertSee('Halaman Galeri')
            ->assertSee('href="'.route('gallery').'"', false);
        $this->get(route('admin.content.edit', 'units'))->assertSee('Beranda dan halaman Unit &amp; Harga', false)
            ->assertSee('href="'.route('units').'"', false);

        $editor = User::create([
            'name' => 'Editor', 'email' => 'editor@example.test', 'password' => 'test-password',
            'role' => 'viewer', 'permissions' => ['content.manage'], 'is_active' => true,
        ]);
        $this->actingAs($editor)->get(route('admin.content.edit', 'roi'))->assertOk()
            ->assertSee('oleh pengguna yang memiliki izin')
            ->assertDontSee('href="'.route('admin.units.index').'"', false);
    }

    public function test_sections_have_pages_and_share_cms_content(): void
    {
        $this->seed(DatabaseSeeder::class);
        Content::save('units', array_replace(Content::defaults('units'), ['title' => 'Pilihan unit terbaru']));
        $unit = UnitType::where('is_published', true)->firstOrFail();

        $this->get(route('home'))->assertOk()
            ->assertSee('Pilihan unit terbaru')
            ->assertSee('id="units"', false)
            ->assertDontSee('id="roicalc"', false)
            ->assertDontSee('id="gallery"', false)
            ->assertDontSee('id="inquiry"', false);

        $this->get(route('units'))->assertOk()->assertSee('Pilihan unit terbaru')->assertSee($unit->display_label);
        $this->get(route('roi'))->assertOk()->assertSee('id="roicalc"', false);
        $this->get(route('gallery'))->assertOk()->assertSee('id="gallery"', false);
        $this->get(route('contact', ['unit' => $unit->label]))->assertOk()
            ->assertSee('value="'.e($unit->label).'" selected>'.$unit->display_label.'</option>', false);

        $this->from(route('contact'))->post(route('inquiry.store'), [])->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'whatsapp', 'purpose', 'unit_interest', 'privacy_consent']);

        $this->post(route('inquiry.store'), [
            'name' => 'Calon Investor',
            'whatsapp' => '081234567890',
            'purpose' => Lead::PURPOSES[0],
            'unit_interest' => $unit->label,
            'privacy_consent' => '1',
        ])->assertRedirect(route('inquiry.thanks'));
        $this->assertDatabaseHas('leads', ['name' => 'Calon Investor', 'unit_interest' => $unit->label]);
    }

    public function test_cms_form_options_and_unit_photos_are_used_on_public_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'super_admin')->firstOrFail();
        $unit = UnitType::where('is_published', true)->firstOrFail();
        $unit->update(['images' => ['uploads/site/unit-studio-a.jpg', 'uploads/site/unit-studio-b.jpg']]);
        $this->get(route('units'))->assertOk()
            ->assertSee('data-unit-photo="0"', false)
            ->assertSee('data-unit-photo="1"', false);

        $imageBytes = file_get_contents(public_path('uploads/site/int-living.jpg'));
        $this->actingAs($admin)->from(route('admin.units.edit', $unit))
            ->put(route('admin.units.update', $unit), [
                'name' => $unit->name, 'size' => $unit->size, 'category' => $unit->category,
                'keep' => $unit->images,
                'photos' => [
                    UploadedFile::fake()->createWithContent('one.jpg', $imageBytes),
                    UploadedFile::fake()->createWithContent('two.jpg', $imageBytes),
                ],
            ])->assertSessionHasErrors('photos');
        $this->assertSame($unit->images, $unit->fresh()->images);

        $values = Content::defaults('inquiry');
        $values['purposes'] = [['label' => 'Usaha Keluarga']];
        $values['purpose_label'] = 'Tujuan Anda';
        $values['budgets'] = [];
        $values['timelines'] = [];
        $this->actingAs($admin)->put(route('admin.content.update', 'inquiry'), ['values' => $values])
            ->assertRedirect(route('admin.content.edit', 'inquiry'));

        $this->get(route('contact'))->assertOk()->assertSee('Usaha Keluarga')->assertSee('Tujuan Anda')
            ->assertDontSee('Kisaran Anggaran')->assertDontSee('Rencana Waktu Pembelian');
        $payload = ['name' => 'Calon Investor', 'whatsapp' => '081234567890', 'purpose' => 'Usaha Keluarga',
            'unit_interest' => $unit->label, 'privacy_consent' => '1'];
        $this->post(route('inquiry.store'), $payload)->assertRedirect(route('inquiry.thanks'));
        $this->assertDatabaseHas('leads', ['purpose' => 'Usaha Keluarga']);
        $payload['purpose'] = Lead::PURPOSES[0];
        $this->from(route('contact'))->post(route('inquiry.store'), $payload)->assertSessionHasErrors('purpose');

        $values['purposes'] = [];
        $this->from(route('admin.content.edit', 'inquiry'))
            ->put(route('admin.content.update', 'inquiry'), ['values' => $values])
            ->assertSessionHasErrors('values.purposes');

        $roi = Content::defaults('roi');
        $roi['lease_years'] = 0;
        $this->from(route('admin.content.edit', 'roi'))
            ->put(route('admin.content.update', 'roi'), ['values' => $roi])
            ->assertSessionHasErrors('values.lease_years');

        $payment = Content::defaults('payment');
        $payment['description3'] = 'Pembayaran tahap pembangunan';
        $this->actingAs($admin)->put(route('admin.content.update', 'payment'), ['values' => $payment])
            ->assertSessionHasNoErrors();
        $this->get(route('home'))->assertSee('Pembayaran tahap pembangunan');
    }

    public function test_gallery_image_can_be_uploaded_from_a_list_in_cms(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'super_admin')->firstOrFail();
        $image = UploadedFile::fake()->createWithContent('gallery.jpg', file_get_contents(public_path('uploads/site/int-living.jpg')));
        $this->actingAs($admin)->put(route('admin.content.update', 'gallery'), [
            'values' => Content::defaults('gallery'),
            'files' => ['items' => [['image' => $image]]],
        ])->assertSessionHasNoErrors();

        $path = Content::group('gallery')['items'][0]['image'];
        try {
            $this->assertFileExists(public_path($path));
            $this->get(route('gallery'))->assertOk()->assertSee($path);
        } finally {
            if (str_starts_with($path, 'uploads/site/') && $path !== 'uploads/site/int-living.jpg') {
                @unlink(public_path($path));
            }
        }
    }

    public function test_language_switch_translates_site_and_keeps_leads_in_indonesian(): void
    {
        $this->seed(DatabaseSeeder::class);
        $unit = UnitType::where('is_published', true)->firstOrFail();
        Content::save('inquiry', Content::defaults('inquiry'));

        $this->get(route('lang', 'xx'))->assertNotFound();
        $this->get(route('lang', 'en'))->assertRedirect()->assertCookie('lang', 'en');

        $this->withCookie('lang', 'en')->get(route('contact'))->assertOk()
            ->assertSee('<html lang="en"', false);
        $this->withCookie('lang', 'ja')->get(route('home'))->assertOk()->assertSee('<html lang="ja"', false);

        $this->withCookie('lang', 'en')->post(route('inquiry.store'), [
            'name' => 'Investor', 'whatsapp' => '081234567890', 'purpose' => 'Investasi',
            'unit_interest' => $unit->label, 'privacy_consent' => '1',
        ])->assertRedirect(route('inquiry.thanks'));
        $this->assertDatabaseHas('leads', ['purpose' => 'Investasi']);
    }

    public function test_instagram_reels_and_footer_social_icons(): void
    {
        $this->seed(DatabaseSeeder::class);
        $values = Content::defaults('instagram');
        $values['reels'] = [
            ['title' => 'Tur unit', 'url' => 'https://www.instagram.com/reel/C1abcDEF234/?igsh=x', 'image' => ''],
        ];
        Content::save('instagram', $values);

        $this->get(route('home'))->assertOk()
            ->assertSee('https://www.instagram.com/reel/C1abcDEF234/embed', false)
            ->assertSee('linkedin.com', false)
            ->assertSee('https://www.youtube.com/@bale-haven', false)
            ->assertSee('https://www.tiktok.com/@balehaven', false);

        $this->assertSame('https://www.instagram.com/reel/C1abcDEF234/embed', Content::reelEmbed('https://www.instagram.com/reels/C1abcDEF234/'));
    }

    public function test_terms_are_translated_for_each_supported_language(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach ([
            'id' => 'Syarat & Ketentuan',
            'en' => 'Terms & Conditions',
            'zh' => '条款与条件',
            'ja' => '利用規約',
            'ru' => 'Условия использования',
            'fr' => 'Conditions générales',
            'ko' => '이용약관',
        ] as $locale => $title) {
            $response = $this->withCookie('lang', $locale)->get(route('terms'))
                ->assertOk()
                ->assertSee($title)
                ->assertDontSee('terms.guarantee.body');
            if ($locale !== 'id') {
                $response->assertDontSee('Jaminan pendapatan bersih 8% berlaku');
            }
        }
    }

    public function test_privacy_and_faq_are_translated_for_each_supported_language(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach ([
            'id' => ['Kebijakan Privasi', 'Pertanyaan Umum'],
            'en' => ['Privacy Policy', 'Frequently Asked Questions'],
            'zh' => ['隐私政策', '常见问题'],
            'ja' => ['プライバシーポリシー', 'よくある質問'],
            'ru' => ['Политика конфиденциальности', 'Часто задаваемые вопросы'],
            'fr' => ['Politique de confidentialité', 'Questions fréquentes'],
            'ko' => ['개인정보 처리방침', '자주 묻는 질문'],
        ] as $locale => [$privacy, $faq]) {
            $this->withCookie('lang', $locale)->get(route('privacy'))->assertOk()
                ->assertSee($privacy)->assertDontSee('privacy.tracking.body');
            $this->withCookie('lang', $locale)->get(route('faq'))->assertOk()
                ->assertSee($faq)->assertDontSee('faq.guarantee.answer');
        }
    }

    public function test_reel_in_content_cards_language_urls_and_project_photos(): void
    {
        $this->seed(DatabaseSeeder::class);
        $ig = Content::defaults('instagram');
        $ig['reels'] = [];
        $ig['items'] = [['title' => 'Kartu reel', 'url' => 'https://www.instagram.com/reel/Zz9yXw8Vv7u/', 'image' => '']];
        Content::save('instagram', $ig);

        $dev = Content::defaults('developer');
        $dev['portfolio'][0]['photo1'] = 'a.jpg';
        $dev['portfolio'][0]['photo2'] = 'b.jpg';
        Content::save('developer', $dev);

        $this->get('/')->assertOk()
            ->assertSee('https://www.instagram.com/reel/Zz9yXw8Vv7u/embed', false)
            ->assertSee('data-proj', false)
            ->assertSee('hreflang="ja"', false);

        $this->get('/ja')->assertOk()->assertSee('<html lang="ja"', false);
        $this->get('/en/faq')->assertOk()->assertSee('<html lang="en"', false);
    }
}
