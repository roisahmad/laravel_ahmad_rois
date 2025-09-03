<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $pasien = [
            [
                'nama_pasien' => 'Budi Santoso',
                'alamat' => 'Jl. Sudirman No.123, Jakarta',
                'no_telepon' => '081234567890',
                'rumah_sakit_id' => 4
            ],
            [
                'nama_pasien' => 'Siti Rahayu',
                'alamat' => 'Jl. Thamrin No.456, Jakarta',
                'no_telepon' => '081234567891',
                'rumah_sakit_id' => 4
            ],
            [
                'nama_pasien' => 'Ahmad Fauzi',
                'alamat' => 'Jl. Gatot Subroto No.789, Jakarta',
                'no_telepon' => '081234567892',
                'rumah_sakit_id' => 5
            ],
            [
                'nama_pasien' => 'Dewi Kusuma',
                'alamat' => 'Jl. Casablanca No.321, Jakarta',
                'no_telepon' => '081234567893',
                'rumah_sakit_id' => 6
            ]
        ];

        foreach ($pasien as $psn) {
            Pasien::create($psn);
        }
    }
}
