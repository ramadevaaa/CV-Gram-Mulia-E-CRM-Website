<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Admin CRM',
            'email' => 'admin@griyaalammulia.test',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
            'phone_number' => '081234567890',
            'address' => 'Kantor Cileungsi, Bogor',
            'verification_status' => 'verified',
        ]);



        User::create([
            'name' => 'Made Rama Devananda',
            'email' => 'procurement@sinarpresisi.test',
            'password' => Hash::make('password'),
            'user_type' => 'perusahaan',
            'phone_number' => '081198765432',
            'address' => 'Kawasan Industri Delta Silicon, Cikarang',
            'company_name' => 'PT Sinar Presisi Logam',
            'company_npwp' => '01.234.567.8-901.000',
            'company_position' => 'Procurement Manager',
            'verification_status' => 'verified',
        ]);

        User::create([
            'name' => 'Dewa Bagus Pradnyana',
            'email' => 'perorangan@gmail.test',
            'password' => Hash::make('password'),
            'user_type' => 'perorangan',
            'phone_number' => '081299887766',
            'address' => 'Jl. Jendral Sudirman No. 45, Jakarta',
            'verification_status' => 'verified',
        ]);

        User::create([
            'name' => 'Kadek Egy Putra',
            'email' => 'supplier@metal.test',
            'password' => Hash::make('password'),
            'user_type' => 'supplier',
            'phone_number' => '087766554433',
            'address' => 'Kawasan Industri Jababeka, Bekasi',
            'company_name' => 'CV Metal Supply Indonesia',
            'supplier_material_type' => 'Baja, Besi, Aluminium',
            'verification_status' => 'verified',
        ]);

        // Unverified Corporate Account (B2B Pending) for testing Cash/Transfer flow
        User::create([
            'name' => 'B2B Pending Test',
            'email' => 'b2b_pending@sinarpresisi.test',
            'password' => Hash::make('password'),
            'user_type' => 'perusahaan',
            'phone_number' => '081223344550',
            'address' => 'Kawasan Industri GIIC, Deltamas',
            'company_name' => 'PT Presisi Logam Pending',
            'company_npwp' => '01.234.567.8-999.000',
            'company_position' => 'Purchasing Staff',
            'verification_status' => 'pending',
        ]);

        // Unverified Supplier Account (Supplier Pending) for testing bidding block flow
        User::create([
            'name' => 'Supplier Pending Test',
            'email' => 'supplier_pending@metal.test',
            'password' => Hash::make('password'),
            'user_type' => 'supplier',
            'phone_number' => '087766554499',
            'address' => 'MM2100, Cibitung',
            'company_name' => 'CV Material Logam Pending',
            'supplier_material_type' => 'Tembaga, Kuningan',
            'verification_status' => 'pending',
        ]);

        // 2. Seed Articles
        Article::create([
            'title' => 'Peningkatan Kapasitas Produksi Metal Forming Terbaru',
            'slug' => 'peningkatan-kapasitas-produksi-metal-forming-terbaru',
            'category' => 'News',
            'content' => 'CV Griya Alam Mulia baru saja mendatangkan mesin stamping hidrolik berkapasitas 200 ton untuk mempercepat proses fabrikasi cetakan logam. Investasi ini dilakukan guna memenuhi kenaikan permintaan suku cadang kendaraan bermotor dari mitra industri di awal semester kedua tahun 2026. Dengan mesin baru ini, toleransi pengerjaan dapat dijaga hingga ±0.05 mm.',
            'is_published' => true,
        ]);

        Article::create([
            'title' => 'Pentingnya Toleransi Presisi dalam Pembuatan Dies',
            'slug' => 'pentingnya-toleransi-presisi-dalam-pembuatan-dies',
            'category' => 'Article',
            'content' => 'Dalam industri manufaktur logam, dies dan mold memegang peranan krusial untuk menghasilkan produk massal yang konsisten. Toleransi ukuran sekecil 0.1 mm pun dapat berdampak pada kegagalan perakitan komponen. Artikel ini membahas bagaimana teknik stamping presisi membantu meminimalkan cacat produk pada suku cadang otomotif.',
            'is_published' => true,
        ]);

        // 3. Call additional seeders
        $this->call([
            RecentChangesSeeder::class,
        ]);
    }
}
