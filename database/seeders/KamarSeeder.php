<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nomor_kamar' => 'A-101',
                'lantai' => 'Lantai 1',
                'harga_bulanan' => 1250000,
                'status' => 'tersedia',
                'catatan' => 'Kost Ruang Sore · Depok, Sleman · AC, Wi-Fi, KM dalam',
            ],
            [
                'nomor_kamar' => 'B-201',
                'lantai' => 'Lantai 2',
                'harga_bulanan' => 1050000,
                'status' => 'tersedia',
                'catatan' => 'Kost Ndalem Rindang · Mlati, Sleman · Wi-Fi, Dapur bersama',
            ],
            [
                'nomor_kamar' => 'C-102',
                'lantai' => 'Lantai 1',
                'harga_bulanan' => 950000,
                'status' => 'tersedia',
                'catatan' => 'Kost Omah Teduh · Gondokusuman · Wi-Fi, Parkir motor',
            ],
        ];

        foreach ($data as $item) {
            Kamar::updateOrCreate(
                ['nomor_kamar' => $item['nomor_kamar']],
                $item
            );
        }
    }
}
