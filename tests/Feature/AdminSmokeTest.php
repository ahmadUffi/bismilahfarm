<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use App\Models\Kambing;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\KambingSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, KambingSeeder::class]);
    }

    public function test_landing_page_shows_seeded_kambing_and_settings(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Gibas Super')
            ->assertSee('23+')
            ->assertSee('Simulasi Cicilan')
            ->assertSee('6281234567890');
    }

    public function test_register_route_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound(); // route register dihapus total
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/kambing')->assertRedirect('/login');
        $this->get('/admin/gallery')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_admin_can_crud_kambing(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        // index
        $this->actingAs($admin)->get('/admin/kambing')->assertOk()->assertSee('Gibas Super');

        // create
        $this->actingAs($admin)->post('/admin/kambing', [
            'name' => 'Kambing Uji',
            'category' => 'kecil',
            'weight' => '20kg',
            'age' => '1 Tahun',
            'price' => 1500000,
            'stock' => 7,
            'image_file' => UploadedFile::fake()->image('uji.jpg'),
            'is_active' => '1',
            'is_premium' => '1',
            'sort_order' => 99,
        ])->assertRedirect('/admin/kambing');

        $kambing = Kambing::where('name', 'Kambing Uji')->firstOrFail();
        $this->assertTrue($kambing->is_premium);
        $this->assertSame(7, $kambing->stock);
        $this->assertNotNull($kambing->image);
        Storage::disk('public')->assertExists($kambing->image);

        // update
        $this->actingAs($admin)->put("/admin/kambing/{$kambing->id}", [
            'name' => 'Kambing Uji Edit',
            'category' => 'besar',
            'price' => 2000000,
            'stock' => 3,
            'is_active' => '1',
        ])->assertRedirect('/admin/kambing');
        $this->assertDatabaseHas('kambings', ['id' => $kambing->id, 'name' => 'Kambing Uji Edit', 'category' => 'besar', 'stock' => 3]);

        // delete
        $this->actingAs($admin)->delete("/admin/kambing/{$kambing->id}")->assertRedirect('/admin/kambing');
        $this->assertDatabaseMissing('kambings', ['id' => $kambing->id]);
    }

    public function test_admin_can_update_settings_and_landing_reflects(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/admin/settings', [
            'site_name' => 'Kandang Berkah',
            'whatsapp_number' => '628999000111',
            'instagram_url' => 'https://instagram.com/baru',
            'facebook_url' => 'https://facebook.com/baru',
            'tiktok_url' => 'https://www.tiktok.com/@bismilahfarm',
            'contact_email' => 'baru@example.com',
        ])->assertRedirect('/admin/settings');

        $this->assertEquals('628999000111', Setting::get('whatsapp_number'));
        $this->assertEquals('https://www.tiktok.com/@bismilahfarm', Setting::get('tiktok_url'));

        // Landing memuat nomor WA & sosmed baru
        $this->get('/')
            ->assertSee('628999000111')
            ->assertSee('instagram.com/baru')
            ->assertSee('tiktok.com/@bismilahfarm');
    }

    public function test_admin_can_manage_gallery_with_a_maximum_of_eight_images(): void
    {
        Storage::fake('public');
        GalleryImage::query()->delete();
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/gallery')
            ->assertOk()
            ->assertSee('Kelola Galeri');

        foreach (range(1, 8) as $number) {
            $this->actingAs($admin)->post('/admin/gallery', [
                'image_file' => UploadedFile::fake()->image("galeri-{$number}.jpg"),
                'alt_text' => "Galeri {$number}",
            ])->assertRedirect('/admin/gallery');
        }

        $this->assertSame(8, GalleryImage::count());

        $this->actingAs($admin)->post('/admin/gallery', [
            'image_file' => UploadedFile::fake()->image('kelebihan.jpg'),
        ])->assertSessionHasErrors('image_file');

        $image = GalleryImage::firstOrFail();
        $path = $image->image;
        $this->actingAs($admin)->delete("/admin/gallery/{$image->id}")
            ->assertRedirect('/admin/gallery');

        $this->assertDatabaseMissing('gallery_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_can_replace_the_hero_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/admin/settings', [
            'site_name' => 'bismilahfarm',
            'hero_image_file' => UploadedFile::fake()->image('hero-baru.jpg'),
        ])->assertRedirect('/admin/settings');

        $heroImage = Setting::get('hero_image');
        $this->assertNotNull($heroImage);
        Storage::disk('public')->assertExists($heroImage);
        $this->get('/')->assertSee(Storage::url($heroImage), false);
    }

    public function test_admin_can_change_password(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/password', [
            'current_password' => 'password',
            'password' => 'rahasia-baru-123',
            'password_confirmation' => 'rahasia-baru-123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('rahasia-baru-123', $admin->fresh()->password));
    }

    public function test_reseeding_does_not_reset_an_existing_admin_password(): void
    {
        $this->seed(AdminUserSeeder::class);
        $admin = User::firstOrFail();
        $admin->update(['password' => Hash::make('password-yang-sudah-diubah')]);

        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(Hash::check('password-yang-sudah-diubah', $admin->fresh()->password));
    }

    public function test_reseeding_does_not_reset_an_existing_product(): void
    {
        $kambing = Kambing::where('name', 'Gibas Super')->firstOrFail();
        $kambing->update(['price' => 9990000, 'stock' => 17]);

        $this->seed(KambingSeeder::class);

        $this->assertDatabaseHas('kambings', [
            'id' => $kambing->id,
            'price' => 9990000,
            'stock' => 17,
        ]);
    }
}
