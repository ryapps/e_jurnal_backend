<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            [
                'name' => 'Landing Page',
                'slug' => 'landing-page',
                'title' => 'Selamat Datang di Landing Page',
                'description' => 'Informasi singkat mengenai aplikasi dan layanan.'
            ],
            [
                'name' => 'Aplikasi',
                'slug' => 'aplikasi',
                'title' => 'Daftar Aplikasi',
                'description' => 'Kumpulan aplikasi yang tersedia untuk digunakan.'
            ],
            [
                'name' => 'Berita',
                'slug' => 'berita',
                'title' => 'Berita Terbaru',
                'description' => 'Update berita terbaru dan informasi penting.'
            ],
            [
                'name' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'title' => 'Profil Perusahaan',
                'description' => 'Informasi mengenai visi, misi, dan sejarah kami.'
            ],
            [
                'name' => 'Kontak',
                'slug' => 'kontak',
                'title' => 'Hubungi Kami',
                'description' => 'Formulir dan informasi kontak resmi.'
            ],
        ];

        foreach ($sections as $section) {
            Section::create($section);
        }
    }
}
