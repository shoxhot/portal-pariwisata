<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Hotel Praktik Terapan & Dapur Gastronomi',
                'description' => 'Dilengkapi 24 kamar simulasi, lobi resepsionis, studio perjalanan digital, serta laboratorium boga berstandar industri.',
                'image' => 'images/facility_hotel_lab.jpg',
            ],
            [
                'name' => 'Laboratorium Ekowisata & Pemanduan',
                'description' => 'Ruang belajar interpretasi alam, pemetaan jalur, dan simulasi pemanduan wisata edukasi berbasis masyarakat.',
                'image' => 'images/hero_banua_river.jpg',
            ],
            [
                'name' => 'Galeri Budaya & Studio Kriya',
                'description' => 'Ruang pamer kain Sasirangan, kriya Banjar, dan dokumentasi wisata budaya untuk pembelajaran lintas disiplin.',
                'image' => 'images/paket_sasirangan.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
