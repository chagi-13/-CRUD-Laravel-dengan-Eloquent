<?php

namespace Database\Seeders;

use App\Models\SiswaModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Faker\Factory as Faker;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SiswaModel::create([
        //     'nis' => '123456',
        //     'nama' => 'Hai Halo',
        //     'kelas' => 'XI RPL C',
        //     'alamat' => 'Jakarta',
        //     'hp' => '081234567534'
        // ]);

        $datafaker = Faker::create('id_ID');
        for($i=1; $i <= 50; $i++){
            SiswaModel::create([
                'nis' => $datafaker->numberBetween(10000, 99999),
                'nama'   => $datafaker->name,
                'kelas'  => $datafaker->randomElement(['X RPL', 'XI RPL', 'XII RPL']),
                'alamat' => $datafaker->address,
                'hp'     => $datafaker->phoneNumber
            ]);
        }
    }
}
