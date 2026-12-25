<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'browser_title',
    'brand_name',
    'hero_title',
    'hero_description',
    'hero_primary_label',
    'hero_primary_url',
    'hero_secondary_label',
    'hero_secondary_url',
    'hero_image_url',
    'hero_image_caption',
    'quick_access_heading',
    'programs_heading',
    'news_heading',
    'copyright_text',
])]
class HomeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'browser_title',
        'brand_name',
        'hero_title',
        'hero_description',
        'hero_primary_label',
        'hero_primary_url',
        'hero_secondary_label',
        'hero_secondary_url',
        'hero_image_url',
        'hero_image_caption',
        'quick_access_heading',
        'programs_heading',
        'news_heading',
        'copyright_text',
    ];

    /**
     * Default front page content.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'browser_title' => 'Portal SMK ISLAM',
            'brand_name' => 'SMK ISLAM',
            'hero_title' => 'Membangun Generasi Unggul, Beriman, dan Terampil.',
            'hero_description' => 'Selamat datang di Portal Digital SMK ISLAM. Pusat pembelajaran, informasi, dan pengembangan karir siswa.',
            'hero_primary_label' => 'Daftar Sekarang',
            'hero_primary_url' => '#',
            'hero_secondary_label' => 'Lihat Video Profil',
            'hero_secondary_url' => '#',
            'hero_image_url' => null,
            'hero_image_caption' => 'Foto Siswa-siswi SMK ISLAM',
            'quick_access_heading' => null,
            'programs_heading' => 'Program Keahlian Unggulan',
            'news_heading' => 'Berita dan Pengumuman Terbaru',
            'copyright_text' => 'SMK ISLAM. Hak Cipta Dilindungi.',
        ];
    }

    /** Return the single home page setting, creating defaults when empty. */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], static::defaults());
    }
}
