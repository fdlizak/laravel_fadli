<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rumah_sakit')->insert([
            [
                'nama'   => 'RS Harapan',
                'alamat' => 'Jakarta',
                'email'  => 'rs.harapan@example.com',
                'telepon'=> '021111111',
            ],
            [
                'nama'   => 'RS Sehat',
                'alamat' => 'Bandung',
                'email'  => 'rs.sehat@example.com',
                'telepon'=> '022222222',
            ],
        ]);
    }
}
