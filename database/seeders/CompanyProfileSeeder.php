<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Seed Akun Administrator Default NDS
        User::updateOrCreate(
            ['email' => 'admin@nusantaradigital.co.id'],
            [
                'name' => 'Super Admin NDS',
                'password' => Hash::make('AdminNDS2026!'),
            ]
        );
        
        // 1. Seed Pengaturan Profil Perusahaan
        $settings = [
            'company_name' => 'Nusantara Digital Solution',
            'company_tagline' => 'Mitra Transformasi Rekayasa Web & Keamanan Siber',
            'about_us' => 'Nusantara Digital Solution (NDS) adalah perusahaan pengembang perangkat lunak dan konsultan infrastruktur TI yang berfokus pada kualitas arsitektur dan keamanan sistem.',
            'contact_email' => 'info@nusantaradigital.co.id',
            'contact_phone' => '+62 711 445566',
            'address' => 'Jl. Jend. Sudirman KM 3.5, Palembang, Sumatera Selatan',
        ];


        foreach ($settings as $key => $value) {
            CompanySetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // 2. Data kategori
        $categoryNames = [
            'Web Application',
            'Network & Cloud Infrastructure',
            'Cybersecurity Audit',
            'Enterprise System',
            'Artificial Intelligence',
        ];

        $categories = [];

        foreach ($categoryNames as $name) {
            $slug = \Illuminate\Support\Str::slug($name);

            $categories[$name] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        // 3. Data layanan
        $services = [
            [
                'title' => 'Custom Web Engineering',
                'slug' => 'custom-web-engineering',
                'icon' => 'bi-code-slash',
                'excerpt' => 'Pengembangan aplikasi web profesional.',
                'description' => 'Layanan pembuatan aplikasi web sesuai kebutuhan klien.',
                'is_active' => true,
            ],
            [
                'title' => 'Server & Cloud Architecture',
                'slug' => 'server-cloud-architecture',
                'icon' => 'bi-cloud',
                'excerpt' => 'Solusi server dan infrastruktur cloud.',
                'description' => 'Layanan pengelolaan server dan cloud.',
                'is_active' => true,
            ],
            [
                'title' => 'Vulnerability Assessment',
                'slug' => 'vulnerability-assessment',
                'icon' => 'bi-shield-check',
                'excerpt' => 'Pemeriksaan keamanan sistem.',
                'description' => 'Layanan audit keamanan aplikasi dan sistem.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }

        // 4. Data portofolio
        Portfolio::updateOrCreate(
            ['slug' => 'portal-akademik-kampus-terpadu'],
            [
                'category_id' => $categories['Web Application']->id,
                'title' => 'Portal Akademik Kampus Terpadu',
                'client_name' => 'Universitas Nusantara',
                'image' => 'portfolio-akademik.jpg',
                'description' => 'Sistem informasi akademik kampus terpadu.',
                'project_date' => '2026-01-15',
                'status' => 'published',
            ]
        );

        // 5. Seed Portofolio Artificial Intelligence
        Portfolio::updateOrCreate(
            ['slug' => \Illuminate\Support\Str::slug('AI-Powered Business Intelligence')],
            [
                'category_id' => $categories['Artificial Intelligence']->id,
                'title' => 'AI-Powered Business Intelligence',
                'client_name' => 'PT. Digital Inovasi Indonesia',
                'image' => 'portfolio-ai.jpg',
                'project_url' => 'https://ai.nusantaradigital.co.id',
                'is_featured' => true,
                'description' => 'Pengembangan sistem business intelligence berbasis kecerdasan buatan untuk membantu analisis data dan mendukung pengambilan keputusan perusahaan.',
                'project_date' => '2026-09-15',
                'status' => 'published',
            ]
        );

        // 6. Seed Data Pesan Masuk (Inquiry)
        Inquiry::create([
            'sender_name' => 'Andi Saputra',
            'sender_email' => 'andi.saputra@email.com',
            'phone_number' => '081234567890',
            'subject' => 'Permintaan Pembuatan Website Perusahaan',
            'message' => 'Halo, kami ingin berkonsultasi mengenai layanan pembuatan website perusahaan. Mohon informasi lebih lanjut mengenai layanan dan estimasi biayanya.',
            'is_read' => false,
        ]);

        Portfolio::updateOrCreate(
            ['slug' => 'audit-keamanan-sistem-pembayaran-qris'],
            [
                'category_id' => $categories['Cybersecurity Audit']->id,
                'title' => 'Audit Keamanan Sistem Pembayaran QRIS',
                'client_name' => 'PT Digital Payment',
                'image' => 'portfolio-qris.jpg',
                'description' => 'Audit keamanan sistem pembayaran digital.',
                'project_date' => '2026-02-15',
                'status' => 'published',
            ]
        );
    }
}