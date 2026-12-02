<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin dari AdminSeeder
        $this->call(AdminSeeder::class);

        // Seed data awal kategori dan genre agar form karya siap digunakan
        collect(['Cerpen', 'Puisi', 'Artikel', 'Esai', 'Opini'])
            ->each(fn ($name) => Category::firstOrCreate(['name' => $name]));

        collect(['Fiksi', 'Non Fiksi', 'Persahabatan', 'Kehidupan', 'Pendidikan'])
            ->each(fn ($name) => Genre::firstOrCreate(['name' => $name]));
    }
}