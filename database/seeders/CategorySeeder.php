<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Mengisi beberapa kategori awal.
     */
    public function run(): void
    {
        $categories = ['Nasional', 'Teknologi', 'Ekonomi', 'Olahraga', 'Hiburan'];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Kumpulan berita seputar '.strtolower($name)
.'.']
            );
        }
    }
}
