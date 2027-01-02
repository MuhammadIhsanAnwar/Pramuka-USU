<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Kegiatan', 'Pengumuman', 'Prestasi'] as $categoryName) {
            NewsCategory::query()->firstOrCreate(
                ['name' => $categoryName],
                [
                    'slug' => Str::slug($categoryName),
                    'is_active' => true,
                ],
            );
        }

        $settings = [
            ['setting_key' => 'site_name', 'setting_group' => 'general', 'label' => 'Nama Situs', 'setting_type' => 'text', 'setting_value' => 'Pramuka USU', 'is_public' => true],
            ['setting_key' => 'hero_title', 'setting_group' => 'home', 'label' => 'Judul Hero', 'setting_type' => 'text', 'setting_value' => 'Gerakan Pramuka Universitas Sumatera Utara', 'is_public' => true],
            ['setting_key' => 'hero_subtitle', 'setting_group' => 'home', 'label' => 'Subjudul Hero', 'setting_type' => 'textarea', 'setting_value' => 'Wadah pembinaan karakter, kepemimpinan, dan pengabdian di lingkungan Universitas Sumatera Utara.', 'is_public' => true],
            ['setting_key' => 'contact_email', 'setting_group' => 'contact', 'label' => 'Email Kontak', 'setting_type' => 'text', 'setting_value' => 'pramuka@usu.ac.id', 'is_public' => true],
            ['setting_key' => 'contact_phone', 'setting_group' => 'contact', 'label' => 'Telepon Kontak', 'setting_type' => 'text', 'setting_value' => '+62 61 12345678', 'is_public' => true],
            ['setting_key' => 'home_background_image', 'setting_group' => 'home', 'label' => 'Gambar Latar Beranda', 'setting_type' => 'image', 'setting_value' => '/storage/beranda/Beranda.png', 'is_public' => true],
            ['setting_key' => 'intro_video', 'setting_group' => 'home', 'label' => 'Video Intro Beranda', 'setting_type' => 'video', 'setting_value' => '/storage/beranda/Intro.mp4', 'is_public' => true],
            ['setting_key' => 'maintenance_mode', 'setting_group' => 'general', 'label' => 'Mode Pemeliharaan', 'setting_type' => 'toggle', 'setting_value' => false, 'is_public' => false],
            ['setting_key' => 'archive_page_enabled', 'setting_group' => 'general', 'label' => 'Halaman Arsip', 'setting_type' => 'toggle', 'setting_value' => true, 'is_public' => false],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->firstOrCreate(
                ['setting_key' => $setting['setting_key']],
                $setting,
            );
        }

    }
}
