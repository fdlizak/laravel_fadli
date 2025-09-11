<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pasien')->insert([
            [
                'nama' => 'Fadli Abdullah',
                'alamat' => 'Bandung',
                'no_telpon' => '081234567',
                'rumah_sakit_id' => 1, // RS Harapan
            ],
            [
                'nama' => 'Dina',
                'alamat' => 'Jakarta',
                'no_telpon' => '081234568',
                'rumah_sakit_id' => 2, // RS Sehat
            ],
        ]);
    }
}
