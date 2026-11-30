<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class transaksiBukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 200; $i++) {
            \App\Models\transaksiBuku::create([
                'nama_buku' => $faker->sentence(3),
                'tanggal_transaksi' => $faker->dateTimeThisYear(),
                'total_harga' => $faker->numberBetween(10000, 100000),
                'status' => $faker->randomElement(['pending', 'completed', 'canceled']),
                'id_user' => \App\Models\User::inRandomOrder()->first()->id,
            ]);
        }
    }
}
