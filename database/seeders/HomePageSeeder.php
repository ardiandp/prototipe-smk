<?php

namespace Database\Seeders;

use App\Models\HomeLink;
use App\Models\HomeNews;
use App\Models\HomeProgram;
use App\Models\HomeQuickAccessCard;
use App\Models\HomeSetting;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    /** Run the database seeds. */
    public function run(): void
    {
        HomeSetting::updateOrCreate([], HomeSetting::defaults());

        $cards = [
            ['icon' => 'fas fa-laptop', 'color' => 'blue', 'title' => 'E-Learning', 'description' => 'Akses materi dan tugas online', 'sort_order' => 1],
            ['icon' => 'fas fa-book-open', 'color' => 'green', 'title' => 'Perpustakaan Digital', 'description' => 'Jelajah ribuan buku dan jurnal', 'sort_order' => 2],
            ['icon' => 'fas fa-user-chart', 'color' => 'teal', 'title' => 'Rapor Siswa', 'description' => 'Cek nilai, absensi, dan jadwal', 'sort_order' => 3],
        ];

        foreach ($cards as $card) {
            HomeQuickAccessCard::updateOrCreate(['title' => $card['title']], $card + ['is_active' => true]);
        }

        $programs = [
            ['icon' => 'fas fa-server', 'title' => 'Teknik Komputer dan Jaringan', 'description' => 'Fokus pada infrastruktur IT dan pemrograman', 'sort_order' => 1],
            ['icon' => 'fas fa-calculator', 'title' => 'Akuntansi dan Keuangan Lembaga', 'description' => 'Mempelajari pembukuan dan manajemen finansial', 'sort_order' => 2],
            ['icon' => 'fas fa-briefcase', 'title' => 'Manajemen Perkantoran', 'description' => 'Menciptakan tenaga administrasi profesional', 'sort_order' => 3],
        ];

        foreach ($programs as $program) {
            HomeProgram::updateOrCreate(['title' => $program['title']], $program + ['is_active' => true]);
        }

        $news = [
            ['badge_label' => 'Prestasi', 'badge_color' => 'gold', 'icon' => 'fas fa-trophy', 'title' => 'Lomba Kompetensi Siswa Tingkat Nasional', 'url' => '#', 'published_date' => '2024-05-12', 'sort_order' => 1],
            ['badge_label' => 'Kegiatan', 'badge_color' => 'green', 'icon' => 'fas fa-graduation-cap', 'title' => 'Wisuda dan Pelepasan Angkatan ke-15', 'url' => '#', 'published_date' => '2024-05-05', 'sort_order' => 2],
            ['badge_label' => 'Workshop', 'badge_color' => 'blue', 'icon' => 'fas fa-lightbulb', 'title' => 'Workshop Kewirausahaan Islami', 'url' => '#', 'published_date' => '2024-04-28', 'sort_order' => 3],
        ];

        foreach ($news as $item) {
            HomeNews::updateOrCreate(['title' => $item['title']], $item + ['is_active' => true]);
        }

        $footerLinks = [
            ['label' => 'PPDB Online', 'url' => '#', 'sort_order' => 1],
            ['label' => 'E-Learning', 'url' => '#', 'sort_order' => 2],
            ['label' => 'Alumni', 'url' => '#', 'sort_order' => 3],
            ['label' => 'Karir', 'url' => '#', 'sort_order' => 4],
        ];

        foreach ($footerLinks as $link) {
            HomeLink::updateOrCreate(
                ['type' => 'footer', 'label' => $link['label']],
                $link + ['type' => 'footer', 'is_active' => true]
            );
        }

        $socialLinks = [
            ['label' => 'Facebook', 'icon' => 'fab fa-facebook-f', 'url' => '#', 'sort_order' => 1],
            ['label' => 'Instagram', 'icon' => 'fab fa-instagram', 'url' => '#', 'sort_order' => 2],
            ['label' => 'YouTube', 'icon' => 'fab fa-youtube', 'url' => '#', 'sort_order' => 3],
            ['label' => 'TikTok', 'icon' => 'fab fa-tiktok', 'url' => '#', 'sort_order' => 4],
        ];

        foreach ($socialLinks as $link) {
            HomeLink::updateOrCreate(
                ['type' => 'social', 'label' => $link['label']],
                $link + ['type' => 'social', 'is_active' => true]
            );
        }
    }
}
