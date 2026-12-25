<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Usaha Perjalanan Wisata',
                'slug' => 'usaha-perjalanan-wisata',
                'level' => 'Sarjana Terapan (D4)',
                'description' => 'Perancangan tur, manajemen destinasi, dan pemanduan ekowisata berkelanjutan.',
                'image' => 'images/paket_loksado.jpg',
            ],
            [
                'name' => 'Perhotelan & Tata Graha',
                'slug' => 'perhotelan-tata-graha',
                'level' => 'Diploma Tiga (D3)',
                'description' => 'Operasional kantor depan, layanan kamar, dan keramahtamahan berstandar global.',
                'image' => 'images/facility_hotel_lab.jpg',
            ],
            [
                'name' => 'Seni Kuliner & Gastronomi',
                'slug' => 'seni-kuliner-gastronomi',
                'level' => 'Diploma Tiga (D3)',
                'description' => 'Pengolahan boga Nusantara, pastri modern, dan manajemen dapur komersial.',
                'image' => 'images/news_campus_culinary.jpg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }
    }
}
