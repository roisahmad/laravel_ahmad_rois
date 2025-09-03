<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RumahSakit;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $rumahsakit = [
            [
                'nama_rumah_sakit' => 'RS Cipto Mangunkusumo',
                'alamat' => 'Jl. Diponegoro No.71, Jakarta Pusat',
                'email' => 'info@rscm.co.id',
                'telepon' => '021-31900001'
            ],
            [
                'nama_rumah_sakit' => 'RS Siloam Hospitals',
                'alamat' => 'Jl. Garnisun Dalam No.8, Jakarta Pusat',
                'email' => 'info@siloamhospitals.com',
                'telepon' => '021-29703000'
            ],
            [
                'nama_rumah_sakit' => 'RS Premier Jatinegara',
                'alamat' => 'Jl. Raya Jatinegara Timur No.85-87, Jakarta Timur',
                'email' => 'info@premierhospitals.com',
                'telepon' => '021-29302000'
            ]
        ];

        foreach ($rumahsakit as $rmhsakit) {
            RumahSakit::create($rmhsakit);
        }
    }
}
