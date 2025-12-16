<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Generator as Faker;
class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker)
    {
        // DB::table('kategoris')->insert([
        //     [
        //         'nama_kategori' => 'Elektronik',
        //         'deskripsi' => 'Kategori untuk produk elektronik seperti laptop, smartphone, dan lainnya.',
        //         'created_at' => now()
        //     ],
        //     [
        //         'nama_kategori' => 'Fashion',
        //         'deskripsi' => 'Kategori untuk produk fashion seperti pakaian, sepatu, dan aksesoris.',
        //         'created_at' => now()
        //     ],
        //     [
        //         'nama_kategori' => 'Audio',
        //         'deskripsi' => 'Kategori untuk produk audio seperti headphone, speaker, dan lainnya.',
        //         'created_at' => now()
        //     ],
        // ]);

        for ($i = 0; $i < 10; $i++) { // Membuat 20 barang
            Kategori::create([
                'nama_kategori' => $faker->word,
                'deskripsi' => $faker->sentence
            ]);
        }


    }
}
