<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Generator as Faker;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker)
    {
        // Ambil semua ID kategori yang sudah ada
        $kategoriIds = Kategori::pluck('id');

        for ($i = 0; $i < 100; $i++) { // Membuat 20 barang
            Product::create([
                'nama_product' => $faker->word,
                'harga' => $faker->numberBetween(100000, 1000000),
                'deskripsi_product' => $faker->sentence,
                'kategori_id' => $kategoriIds->random() // Pilih ID kategori secara acak
            ]);
        }
    }
}
