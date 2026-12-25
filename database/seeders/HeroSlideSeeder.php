<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'order' => 1,
                'title' => 'Merawat Pesona Sungai dan Budaya Banua',
                'subtitle' => 'Politeknik Pariwisata Banua mempertemukan pendidikan vokasi perhotelan dengan kurasi paket wisata edukasi berakar pada kearifan lokal Kalimantan Selatan.',
                'image' => 'images/hero_banua_river.jpg',
            ],
            [
                'order' => 2,
                'title' => 'Belajar Langsung dari Hutan dan Sungai Meratus',
                'subtitle' => 'Ekspedisi lapangan mahasiswa memadukan interpretasi ekowisata, konservasi hutan tropis basah, dan pendampingan masyarakat adat Dayak Meratus.',
                'image' => 'images/paket_loksado.jpg',
            ],
            [
                'order' => 3,
                'title' => 'Kuliner Banjar sebagai Bahasa Budaya',
                'subtitle' => 'Laboratorium boga dan gastronomi kampus mengangkat bahan pangan lokal lahan basah menjadi sajian yang bercerita tentang tanah Banjar.',
                'image' => 'images/news_campus_culinary.jpg',
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(['order' => $slide['order']], $slide);
        }
    }
}
