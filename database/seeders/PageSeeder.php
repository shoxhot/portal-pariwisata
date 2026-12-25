<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['key' => Page::KEY_SAMBUTAN],
            [
                'title' => 'Sambutan Direktur',
                'body' => 'Selamat datang di portal resmi Politeknik Pariwisata Banua. Melalui pembelajaran terapan di kampus dan praktik lapangan langsung bersama komunitas desa wisata, kami menyiapkan lulusan yang tangguh, ramah, dan berwawasan lestari.',
                'image' => 'images/director_portrait.jpg',
                'meta' => [
                    'eyebrow' => 'Sambutan Direktur',
                    'quote' => 'Pariwisata bukan sekadar perjalanan, melainkan ruang belajar hidup untuk menjaga martabat budaya dan ekosistem sungai kita.',
                    'person_name' => 'Dr. Hj. Ratna Kusumawardhani, M.Par.',
                    'person_role' => 'Direktur Politeknik Pariwisata Banua',
                    'image_alt' => 'Potret Direktur Politeknik Pariwisata Banua',
                ],
            ],
        );

        Page::updateOrCreate(
            ['key' => Page::KEY_VISI_MISI],
            [
                'title' => 'Visi & Misi',
                'body' => 'Politeknik Pariwisata Banua menegaskan arah pendidikan vokasi pariwisata yang berakar pada kearifan lokal dan berdaya saing global.',
                'image' => null,
                'meta' => [
                    'eyebrow' => 'Arah Kampus',
                    'intro' => 'Politeknik Pariwisata Banua menegaskan arah pendidikan vokasi pariwisata yang berakar pada kearifan lokal dan berdaya saing global.',
                    'vision' => 'Menjadi perguruan tinggi vokasi pariwisata unggul yang melahirkan SDM profesional, berbudaya, dan peduli terhadap kelestarian alam serta kehidupan masyarakat Kalimantan Selatan.',
                    'missions' => [
                        'Menyelenggarakan pendidikan vokasi pariwisata yang adaptif terhadap kebutuhan industri dan perkembangan teknologi.',
                        'Mengembangkan pembelajaran berbasis praktik lapangan dan kemitraan bersama masyarakat, desa wisata, serta pelaku industri pariwisata.',
                        'Melakukan penelitian terapan dan pengabdian kepada masyarakat untuk mendukung pariwisata berkelanjutan di lahan basah dan pegunungan Meratus.',
                        'Memperkuat karakter mahasiswa yang menjunjung etika, keramahtamahan, dan pelestarian budaya Banjar.',
                        'Membangun tata kelola kampus yang transparan, akuntabel, dan kolaboratif.',
                    ],
                ],
            ],
        );
    }
}
