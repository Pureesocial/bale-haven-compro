<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\UnitType;
use App\Models\User;
use App\Support\Content;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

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

        $this->get(route('units'))->assertOk()->assertSee('Pilihan unit terbaru')->assertSee($unit->label);
        $this->get(route('roi'))->assertOk()->assertSee('id="roicalc"', false);
        $this->get(route('gallery'))->assertOk()->assertSee('id="gallery"', false);
        $this->get(route('contact', ['unit' => $unit->label]))->assertOk()
            ->assertSee('selected>'.$unit->label.'</option>', false);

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
            ->assertSee('linkedin.com', false);

        $this->assertSame('https://www.instagram.com/reel/C1abcDEF234/embed', Content::reelEmbed('https://www.instagram.com/reels/C1abcDEF234/'));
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
