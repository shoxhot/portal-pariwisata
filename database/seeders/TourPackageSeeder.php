<?php

namespace Database\Seeders;

use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class TourPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'title' => 'Eksplorasi Pasar Terapung Lok Baintan',
                'slug' => 'eksplorasi-pasar-terapung-lok-baintan',
                'destination' => 'Banjar, Kalsel',
                'duration_days' => 3,
                'price' => 1450000,
                'is_published' => true,
                'academic_companion' => 'Lab. Ekowisata & Pemanduan',
                'cover_image' => 'images/hero_banua_river.jpg',
                'cover_alt' => 'Pasar Terapung Lok Baintan di Sungai Martapura',
                'summary' => 'Menyusuri budaya perdagangan sungai Martapura di waktu fajar bersama pemandu mahasiswa.',
                'description' => "Program wisata edukasi ini mengajak peserta menyaksikan denyut Pasar Terapung Lok Baintan sejak matahari terbit. Peserta akan mendengar langsung cerita para pedagang, memahami pola transaksi jukung, dan mencatat perubahan sosial di kawasan sungai.\n\nKegiatan dipandu mahasiswa D4 Usaha Perjalanan Wisata bersama dosen dan pemandu lokal. Setiap sesi dilengkapi lembar observasi, diskusi kelompok, serta pengenalan etika kunjungan yang menghormati aktivitas masyarakat.",
                'galleries' => [
                    ['image' => 'images/hero_banua_river.jpg', 'caption' => 'Perahu jukung pedagang di Pasar Terapung Lok Baintan saat matahari terbit.'],
                    ['image' => 'images/paket_loksado.jpg', 'caption' => 'Persiapan peserta sebelum menuju jalur observasi sungai.'],
                    ['image' => 'images/paket_sasirangan.jpg', 'caption' => 'Sesi pengenalan kriya Banjar sebagai pelengkap perjalanan budaya.'],
                ],
            ],
            [
                'title' => 'Ekspedisi Rakit Bambu & Hutan Meratus',
                'slug' => 'ekspedisi-rakit-bambu-hutan-meratus',
                'destination' => 'Loksado, Hulu Sungai Selatan',
                'duration_days' => 4,
                'price' => 2150000,
                'is_published' => true,
                'academic_companion' => 'Lab. Ekowisata & Pemanduan',
                'cover_image' => 'images/paket_loksado.jpg',
                'cover_alt' => 'Rakit bambu di Sungai Amandit Loksado',
                'summary' => 'Menyusuri aliran Sungai Amandit dengan rakit bambu tradisional dan berdialog tentang konservasi adat bersama masyarakat Dayak Meratus.',
                'description' => "Program wisata edukasi ini mengajak peserta menelusuri jantung Pegunungan Meratus di Loksado. Selain menyusuri Sungai Amandit menggunakan lanting paring (rakit bambu tradisional), peserta akan mempelajari pengelolaan ekowisata berbasis komunitas bersama mahasiswa Program Studi D4 Usaha Perjalanan Wisata.\n\nSetiap sesi dilengkapi diskusi lapangan mengenai tata kelola balai adat, interpretasi flora endemik hutan tropis basah, serta kuliner lokal olahan rempah pegunungan.",
                'galleries' => [
                    ['image' => 'images/paket_loksado.jpg', 'caption' => 'Pengarahan keselamatan sebelum menyusuri Sungai Amandit.'],
                    ['image' => 'images/hero_banua_river.jpg', 'caption' => 'Persinggahan pagi bersama pemandu wisata lokal.'],
                    ['image' => 'images/paket_bekantan.jpg', 'caption' => 'Sesi interpretasi biodiversitas hutan tepian sungai.'],
                ],
            ],
            [
                'title' => 'Jejak Konservasi Bekantan Pulau Bakut',
                'slug' => 'jejak-konservasi-bekantan-pulau-bakut',
                'destination' => 'Barito Kuala',
                'duration_days' => 2,
                'price' => 980000,
                'is_published' => true,
                'academic_companion' => 'Lab. Ekowisata & Pemanduan',
                'cover_image' => 'images/paket_bekantan.jpg',
                'cover_alt' => 'Bekantan di hutan bakau Pulau Bakut',
                'summary' => 'Pengamatan satwa endemik dan ekosistem mangrove di kawasan Pulau Bakut.',
                'description' => "Paket ini mengajak peserta mengenal bekantan dan ekosistem mangrove Pulau Bakut melalui pengamatan yang tertib dan tidak mengganggu satwa. Peserta akan belajar membaca tanda-tanda alam dan memahami peran hutan bakau bagi kehidupan pesisir.\n\nKegiatan dipandu dosen dan mahasiswa dengan pendekatan wisata edukasi berkelanjutan. Peserta mendapatkan lembar catatan pengamatan dan sesi refleksi bersama pengelola kawasan.",
                'galleries' => [
                    ['image' => 'images/paket_bekantan.jpg', 'caption' => 'Pengamatan bekantan dari jarak aman di kawasan mangrove.'],
                    ['image' => 'images/hero_banua_river.jpg', 'caption' => 'Perjalanan menuju dermaga Pulau Bakut.'],
                    ['image' => 'images/paket_loksado.jpg', 'caption' => 'Diskusi kelompok mengenai peran hutan bakau.'],
                ],
            ],
            [
                'title' => 'Lokakarya Pewarnaan Kain Sasirangan',
                'slug' => 'lokakarya-pewarnaan-kain-sasirangan',
                'destination' => 'Banjarmasin',
                'duration_days' => 1,
                'price' => 550000,
                'is_published' => true,
                'academic_companion' => 'Studio Kriya & Budaya',
                'cover_image' => 'images/paket_sasirangan.jpg',
                'cover_alt' => 'Kain Sasirangan khas Banjarmasin',
                'summary' => 'Belajar teknik jelujur dan pewarna alam bersama perajin kampung Sasirangan.',
                'description' => "Lokakarya sehari ini mengajak peserta mengenal kain Sasirangan dari proses awal hingga menjadi karya siap pakai. Peserta mempraktikkan teknik jelujur, mengenal pewarna alami, dan berdiskusi tentang nilai budaya kain bagi masyarakat Banjar.\n\nKegiatan berlangsung di sentra kriya bersama perajin lokal dan didampingi mahasiswa Seni Kuliner & Gastronomi serta pengelola Galeri Budaya kampus.",
                'galleries' => [
                    ['image' => 'images/paket_sasirangan.jpg', 'caption' => 'Kain Sasirangan hasil karya peserta lokakarya.'],
                    ['image' => 'images/facility_hotel_lab.jpg', 'caption' => 'Ruang pembelajaran kriya di Galeri Budaya kampus.'],
                    ['image' => 'images/news_campus_culinary.jpg', 'caption' => 'Sesi berbagi bersama perajin dan mahasiswa.'],
                ],
            ],
            [
                'title' => 'Ekspedisi Kuliner Lahan Basah Banjar',
                'slug' => 'ekspedisi-kuliner-lahan-basah-banjar',
                'destination' => 'Banjarbaru & Banjarmasin',
                'duration_days' => 2,
                'price' => 1250000,
                'is_published' => true,
                'academic_companion' => 'Lab. Boga & Gastronomi',
                'cover_image' => 'images/news_campus_culinary.jpg',
                'cover_alt' => 'Mahasiswa seni kuliner menyajikan hidangan Banjar',
                'summary' => 'Menelusuri bahan pangan lokal lahan basah dan mengolahnya menjadi sajian khas Banjar.',
                'description' => "Ekspedisi ini mengajak peserta mengenal bahan pangan lokal lahan basah, mulai dari ikan sungai hingga sayur rawa. Peserta akan mengunjungi pasar tradisional dan berdiskusi dengan pelaku kuliner lokal sebelum memasak bersama di laboratorium boga kampus.\n\nRangkaian kegiatan mencakup pengenalan gastronomi Banjar, praktik pengolahan, serta sesi presentasi hidangan yang dikemas sebagai pengalaman wisata edukasi.",
                'galleries' => [
                    ['image' => 'images/news_campus_culinary.jpg', 'caption' => 'Praktik pengolahan hidangan lahan basah di laboratorium boga.'],
                    ['image' => 'images/facility_hotel_lab.jpg', 'caption' => 'Pengenalan standar penyajian di dapur gastronomi.'],
                    ['image' => 'images/paket_sasirangan.jpg', 'caption' => 'Kunjungan budaya sebagai pelengkap pengalaman kuliner.'],
                ],
            ],
            [
                'title' => 'Simulasi Perhotelan Butik & Layanan Tamu',
                'slug' => 'simulasi-perhotelan-butik-layanan-tamu',
                'destination' => 'Banjarbaru',
                'duration_days' => 3,
                'price' => 1750000,
                'is_published' => true,
                'academic_companion' => 'Hotel Praktik Terapan',
                'cover_image' => 'images/facility_hotel_lab.jpg',
                'cover_alt' => 'Lobi Hotel Praktik Terapan Politeknik Pariwisata Banua',
                'summary' => 'Mengenal operasional hotel butik melalui simulasi front office, housekeeping, dan layanan tamu.',
                'description' => "Peserta akan menjalani simulasi operasional hotel butik di Hotel Praktik Terapan Politeknik Pariwisata Banua. Kegiatan mencakup proses check-in, pengelolaan kamar, komunikasi dengan tamu, serta standar keramahtamahan industri perhotelan.\n\nSimulasi dipandu dosen dan mahasiswa D3 Perhotelan & Tata Graha. Peserta juga diajak memahami bagaimana layanan perhotelan mendukung pengalaman perjalanan wisata edukasi.",
                'galleries' => [
                    ['image' => 'images/facility_hotel_lab.jpg', 'caption' => 'Simulasi layanan resepsionis di lobi Hotel Praktik Terapan.'],
                    ['image' => 'images/news_campus_culinary.jpg', 'caption' => 'Pengenalan layanan makanan dan minuman di dapur gastronomi.'],
                    ['image' => 'images/hero_banua_river.jpg', 'caption' => 'Diskusi kaitan layanan tamu dengan wisata edukasi sungai.'],
                ],
            ],
            [
                'title' => 'Jelajah Budaya Sungai Martapura',
                'slug' => 'jelajah-budaya-sungai-martapura',
                'destination' => 'Martapura, Banjar',
                'duration_days' => 2,
                'price' => 1100000,
                'is_published' => true,
                'academic_companion' => 'Galeri Budaya & Studio Kriya',
                'cover_image' => 'images/paket_sasirangan.jpg',
                'cover_alt' => 'Kegiatan budaya kriya Banjar',
                'summary' => 'Menelusuri jejak budaya Banjar melalui kriya, kuliner tradisional, dan kehidupan tepi sungai.',
                'description' => "Paket dua hari ini mengajak peserta menjelajahi jejak budaya Banjar di sekitar Sungai Martapura. Peserta mengunjungi sentra kriya, mencicipi kuliner tradisional, dan berdialog dengan pelaku budaya setempat.\n\nKegiatan dirancang sebagai perjalanan belajar yang santai namun terstruktur. Setiap peserta mendapatkan buku catatan budaya untuk mendokumentasikan temuan selama kunjungan.",
                'galleries' => [
                    ['image' => 'images/paket_sasirangan.jpg', 'caption' => 'Mengenal motif dan makna kain Sasirangan.'],
                    ['image' => 'images/hero_banua_river.jpg', 'caption' => 'Menyusuri tepian Sungai Martapura di pagi hari.'],
                    ['image' => 'images/news_campus_culinary.jpg', 'caption' => 'Mencicipi kuliner tradisional bersama warga.'],
                ],
            ],
            [
                'title' => 'Rintisan Paket Wisata Geopark Meratus',
                'slug' => 'rintisan-paket-wisata-geopark-meratus',
                'destination' => 'Pegunungan Meratus',
                'duration_days' => 5,
                'price' => 3200000,
                'is_published' => false,
                'academic_companion' => 'Lab. Ekowisata & Pemanduan',
                'cover_image' => 'images/paket_loksado.jpg',
                'cover_alt' => 'Pegunungan Meratus',
                'summary' => 'Rintisan paket wisata edukasi geologi dan ekologi Pegunungan Meratus.',
                'description' => 'Paket rintisan ini masih dalam tahap penyusunan kurikulum dan belum diterbitkan ke publik. Paket akan menggabungkan pengenalan geologi, ekologi hutan Meratus, dan wisata berbasis masyarakat.',
                'galleries' => [
                    ['image' => 'images/paket_loksado.jpg', 'caption' => 'Lanskap Pegunungan Meratus.'],
                ],
            ],
        ];

        foreach ($packages as $package) {
            $galleries = $package['galleries'];
            unset($package['galleries']);

            $model = TourPackage::updateOrCreate(
                ['slug' => $package['slug']],
                $package,
            );

            $model->galleries()->delete();
            $model->galleries()->createMany($galleries);
        }
    }
}
