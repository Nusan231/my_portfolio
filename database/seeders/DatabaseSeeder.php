<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(['email' => 'admin@email.com'], [
            'name' => 'Nusan Agrarin',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'bio' => 'Saya adalah siswa SMK Muhammadiyah jurusan Rekayasa Perangkat Lunak yang akan lulus tahun ini. Saya pribadi yang mampu bekerja dalam tim dan cepat beradaptasi dalam pembelajaran.',
            'phone' => '081234567890',
            'birth_date' => '2006-01-01',
            'github_link' => 'https://github.com/nusan',
        ]);

        \App\Models\Project::create([
            'title' => 'Sistem Pemilu Sekolah',
            'description' => 'Aplikasi berbasis web untuk evoting OSIS dengan Laravel dan TailwindCSS.',
            'image' => null,
            'link' => 'https://github.com/nusan/pemilu-sekolah',
            'date' => '2023-10-15',
        ]);

        \App\Models\Project::create([
            'title' => 'E-Commerce Sederhana',
            'description' => 'Toko online untuk produk kerajinan tangan lokal. Integrasi dengan payment gateway.',
            'image' => null,
            'link' => 'https://github.com/nusan/ecommerce-craft',
            'date' => '2024-02-20',
        ]);
    }
}
