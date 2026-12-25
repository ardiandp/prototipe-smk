<?php

namespace Tests\Feature;

use App\Models\HomeLink;
use App\Models\HomeNews;
use App\Models\HomeProgram;
use App\Models\HomeQuickAccessCard;
use App\Models\HomeSetting;
use App\Models\SchoolProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageContentTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleName): User
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    public function test_front_page_renders_content_from_database(): void
    {
        SchoolProfile::factory()->create([
            'name' => 'SMK Islam Nusantara',
            'address' => 'Jl. Pesantren No. 7',
            'phone' => '021-777888',
            'email' => 'halo@smkislam.test',
        ]);

        HomeSetting::factory()->create([
            'browser_title' => 'Judul Kustom Sekolah',
            'brand_name' => 'Brand Kustom',
            'hero_title' => 'Hero Kustom Database',
            'hero_description' => 'Deskripsi hero dari database.',
            'hero_primary_label' => 'Tombol Daftar',
            'hero_primary_url' => '/daftar',
            'hero_secondary_label' => 'Tombol Profil',
            'hero_secondary_url' => '/profil',
            'quick_access_heading' => 'Akses Cepat Kustom',
            'programs_heading' => 'Program Kustom',
            'news_heading' => 'Berita Kustom',
            'copyright_text' => 'Hak Cipta Kustom.',
        ]);

        HomeQuickAccessCard::factory()->create([
            'title' => 'Kartu Database',
            'description' => 'Deskripsi kartu database',
            'icon' => 'fas fa-database',
            'color' => 'green',
            'sort_order' => 1,
        ]);

        HomeProgram::factory()->create([
            'title' => 'Jurusan Database',
            'description' => 'Deskripsi jurusan database',
            'sort_order' => 1,
        ]);

        HomeNews::factory()->create([
            'title' => 'Berita Database',
            'badge_label' => 'Pengumuman',
            'badge_color' => 'blue',
            'published_date' => '2026-01-15',
            'sort_order' => 1,
        ]);

        HomeLink::factory()->create(['type' => 'footer', 'label' => 'Tautan Footer Database', 'url' => '/footer-link']);
        HomeLink::factory()->create(['type' => 'social', 'label' => 'Instagram Kustom', 'icon' => 'fab fa-instagram', 'url' => 'https://instagram.test']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Judul Kustom Sekolah');
        $response->assertSee('Brand Kustom');
        $response->assertSee('Hero Kustom Database');
        $response->assertSee('Tombol Daftar');
        $response->assertSee('Akses Cepat Kustom');
        $response->assertSee('Kartu Database');
        $response->assertSee('Program Kustom');
        $response->assertSee('Jurusan Database');
        $response->assertSee('Berita Kustom');
        $response->assertSee('Berita Database');
        $response->assertSee('Pengumuman');
        $response->assertSee('Tautan Footer Database');
        $response->assertSee('Instagram Kustom');
        $response->assertSee('Jl. Pesantren No. 7');
        $response->assertSee('021-777888');
        $response->assertSee('halo@smkislam.test');
        $response->assertSee('Hak Cipta Kustom.');
    }

    public function test_front_page_hides_inactive_content(): void
    {
        HomeQuickAccessCard::factory()->create(['title' => 'Kartu Nonaktif', 'is_active' => false]);
        HomeProgram::factory()->create(['title' => 'Jurusan Nonaktif', 'is_active' => false]);
        HomeNews::factory()->create(['title' => 'Berita Nonaktif', 'is_active' => false]);
        HomeLink::factory()->create(['type' => 'footer', 'label' => 'Tautan Nonaktif', 'is_active' => false]);
        HomeLink::factory()->create(['type' => 'social', 'label' => 'Sosial Nonaktif', 'is_active' => false]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('Kartu Nonaktif');
        $response->assertDontSee('Jurusan Nonaktif');
        $response->assertDontSee('Berita Nonaktif');
        $response->assertDontSee('Tautan Nonaktif');
        $response->assertDontSee('Sosial Nonaktif');
    }

    public function test_guest_is_redirected_from_home_page_management(): void
    {
        $this->get(route('home-page.edit'))->assertRedirect(route('login'));
        $this->get(route('home-quick-access-cards.index'))->assertRedirect(route('login'));
    }

    public function test_teacher_cannot_manage_home_page(): void
    {
        $teacher = $this->userWithRole('teacher');

        $this->actingAs($teacher)->get(route('home-page.edit'))->assertForbidden();
        $this->actingAs($teacher)->put(route('home-page.update'), ['browser_title' => 'X', 'brand_name' => 'X'])->assertForbidden();
        $this->actingAs($teacher)->get(route('home-programs.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('home-news.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('home-links.index'))->assertForbidden();
    }

    public function test_admin_can_update_home_page_settings(): void
    {
        $home = HomeSetting::factory()->create();
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)->put(route('home-page.update'), [
            'browser_title' => 'Judul Baru',
            'brand_name' => 'Brand Baru',
            'hero_title' => 'Hero Baru',
            'hero_description' => 'Deskripsi baru',
            'hero_primary_label' => 'Daftar',
            'hero_primary_url' => '/ppdb',
            'hero_secondary_label' => 'Video',
            'hero_secondary_url' => '/video',
            'hero_image_url' => null,
            'hero_image_caption' => 'Caption baru',
            'quick_access_heading' => 'Akses Baru',
            'programs_heading' => 'Program Baru',
            'news_heading' => 'Berita Baru',
            'copyright_text' => 'Copyright Baru',
        ]);

        $response->assertRedirect(route('home-page.edit'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('home_settings', [
            'id' => $home->id,
            'browser_title' => 'Judul Baru',
            'brand_name' => 'Brand Baru',
            'hero_title' => 'Hero Baru',
        ]);
    }

    public function test_admin_can_crud_quick_access_cards(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->post(route('home-quick-access-cards.store'), [
            'icon' => 'fas fa-star',
            'color' => 'blue',
            'title' => 'Kartu Baru',
            'description' => 'Deskripsi kartu baru',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('home-quick-access-cards.index'));

        $card = HomeQuickAccessCard::where('title', 'Kartu Baru')->firstOrFail();

        $this->actingAs($admin)->put(route('home-quick-access-cards.update', $card), [
            'icon' => 'fas fa-star',
            'color' => 'teal',
            'title' => 'Kartu Diubah',
            'description' => 'Deskripsi diubah',
            'sort_order' => 3,
            'is_active' => '0',
        ])->assertRedirect(route('home-quick-access-cards.index'));

        $this->assertDatabaseHas('home_quick_access_cards', [
            'id' => $card->id,
            'title' => 'Kartu Diubah',
            'color' => 'teal',
            'is_active' => false,
        ]);

        $this->actingAs($admin)->delete(route('home-quick-access-cards.destroy', $card))
            ->assertRedirect(route('home-quick-access-cards.index'));
        $this->assertDatabaseMissing('home_quick_access_cards', ['id' => $card->id]);
    }

    public function test_admin_can_crud_programs_news_and_links(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->post(route('home-programs.store'), [
            'title' => 'Program Baru',
            'description' => 'Deskripsi program',
            'icon' => 'fas fa-code',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('home-programs.index'));
        $program = HomeProgram::where('title', 'Program Baru')->firstOrFail();
        $this->actingAs($admin)->delete(route('home-programs.destroy', $program))->assertRedirect(route('home-programs.index'));
        $this->assertDatabaseMissing('home_programs', ['id' => $program->id]);

        $this->actingAs($admin)->post(route('home-news.store'), [
            'badge_label' => 'Prestasi',
            'badge_color' => 'gold',
            'icon' => 'fas fa-trophy',
            'title' => 'Berita Baru',
            'url' => '/berita-baru',
            'published_date' => '2026-02-01',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('home-news.index'));
        $news = HomeNews::where('title', 'Berita Baru')->firstOrFail();
        $this->actingAs($admin)->delete(route('home-news.destroy', $news))->assertRedirect(route('home-news.index'));
        $this->assertDatabaseMissing('home_news', ['id' => $news->id]);

        $this->actingAs($admin)->post(route('home-links.store'), [
            'type' => 'social',
            'label' => 'YouTube Baru',
            'icon' => 'fab fa-youtube',
            'url' => 'https://youtube.test',
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('home-links.index'));
        $link = HomeLink::where('label', 'YouTube Baru')->firstOrFail();
        $this->actingAs($admin)->delete(route('home-links.destroy', $link))->assertRedirect(route('home-links.index'));
        $this->assertDatabaseMissing('home_links', ['id' => $link->id]);
    }

    public function test_invalid_home_content_is_rejected(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->from(route('home-quick-access-cards.create'))
            ->post(route('home-quick-access-cards.store'), [
                'color' => 'rainbow',
                'title' => '',
            ])
            ->assertRedirect(route('home-quick-access-cards.create'))
            ->assertSessionHasErrors(['color', 'title']);

        $this->actingAs($admin)
            ->from(route('home-news.create'))
            ->post(route('home-news.store'), [
                'badge_color' => 'black',
                'title' => '',
                'published_date' => 'bukan-tanggal',
            ])
            ->assertRedirect(route('home-news.create'))
            ->assertSessionHasErrors(['badge_color', 'title', 'published_date']);

        $this->actingAs($admin)
            ->from(route('home-links.create'))
            ->post(route('home-links.store'), [
                'type' => 'unknown',
                'label' => '',
            ])
            ->assertRedirect(route('home-links.create'))
            ->assertSessionHasErrors(['type', 'label']);
    }
}
