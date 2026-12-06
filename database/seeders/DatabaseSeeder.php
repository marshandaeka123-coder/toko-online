<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 admin
        $this->call(AdminUserSeeder::class);

        // 4 kategori (harus ada sebelum produk)
        foreach (['Elektronik', 'Pakaian', 'Makanan', 'Buku'] as $nama) {
            Category::firstOrCreate(['slug' => Str::slug($nama)], ['name' => $nama]);
        }

        // 20 produk
        Product::factory(20)->create();
    }
}
