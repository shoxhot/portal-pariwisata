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
                'body' => "Pariwisata bukan sekadar perjalanan, melainkan ruang belajar hidup untuk menjaga martabat budaya dan ekosistem sungai kita.\n\nSelamat datang di portal resmi Politeknik Pariwisata Banua. Melalui pembelajaran terapan di kampus dan praktik lapangan langsung bersama komunitas desa wisata, kami menyiapkan lulusan yang tangguh, ramah, dan berwawasan lestari.\n\nDr. Hj. Ratna Kusumawardhani, M.Par.\nDirektur Politeknik Pariwisata Banua",
                'image' => 'images/director_portrait.jpg',
            ],
        );

        Page::updateOrCreate(
            ['key' => Page::KEY_VISI_MISI],
            [
                'title' => 'Visi & Misi',
                'body' => "Politeknik Pariwisata Banua menegaskan arah pendidikan vokasi pariwisata yang berakar pada kearifan lokal dan berdaya saing global.\n\nVisi:\nMenjadi perguruan tinggi vokasi pariwisata unggul yang melahirkan SDM profesional, berbudaya, dan peduli terhadap kelestarian alam serta kehidupan masyarakat Kalimantan Selatan.\n\nMisi:\n1. Menyelenggarakan pendidikan vokasi pariwisata yang adaptif terhadap kebutuhan industri dan perkembangan teknologi.\n2. Mengembangkan pembelajaran berbasis praktik lapangan dan kemitraan bersama masyarakat, desa wisata, serta pelaku industri pariwisata.\n3. Melakukan penelitian terapan dan pengabdian kepada masyarakat untuk mendukung pariwisata berkelanjutan di lahan basah dan pegunungan Meratus.\n4. Memperkuat karakter mahasiswa yang menjunjung etika, keramahtamahan, dan pelestarian budaya Banjar.\n5. Membangun tata kelola kampus yang transparan, akuntabel, dan kolaboratif.",
                'image' => null,
            ],
        );
    }
}
