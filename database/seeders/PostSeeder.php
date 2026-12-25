<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBerita();
        $this->seedPengumuman();
    }

    private function seedBerita(): void
    {
        $posts = [
            [
                'title' => 'Mahasiswa Polpar Banua Raih Juara Kuliner Nusantara 2026',
                'slug' => 'mahasiswa-polpar-banua-raih-juara-kuliner-nusantara-2026',
                'category' => 'Prestasi Mahasiswa',
                'author' => 'Redaksi Humas',
                'image' => 'images/news_campus_culinary.jpg',
                'image_alt' => 'Tim mahasiswa seni kuliner Politeknik Pariwisata Banua',
                'image_caption' => 'Tim D3 Seni Kuliner saat sesi penataan hidangan di laboratorium boga kampus Banjarbaru.',
                'excerpt' => 'Tim D3 Seni Kuliner mengangkat gastronomi Soto Banjar dan kue tradisional berbahan pangan lokal lahan basah.',
                'body' => "Tim mahasiswa Program Studi D3 Seni Kuliner Politeknik Pariwisata Banua berhasil meraih juara pertama dalam Kompetisi Gastronomi Nusantara 2026 yang diselenggarakan di Jakarta. Mereka membawakan interpretasi modern hidangan pesisir dan sungai khas Kalimantan Selatan.\n\nDewan juri mengapresiasi ketepatan teknik pengolahan bahan lokal seperti ikan gabus haruan, daun kastuba, dan rempah Banjar tanpa meninggalkan karakter rasa otentik. Keberhasilan ini sekaligus memperkuat posisi laboratorium boga kampus sebagai pusat riset kuliner daerah.\n\nKetua tim menyampaikan bahwa proses latihan dilakukan selama tiga bulan bersama dosen pembimbing dan pelaku usaha kuliner lokal. Hasilnya, sajian yang dihidangkan tidak hanya memikat dari segi rasa, tetapi juga membawa cerita tentang ekosistem lahan basah dan tradisi masyarakat Banjar.",
                'published_at' => '2026-12-20',
            ],
            [
                'title' => 'Kuliah Lapangan Ekowisata Loksado Bersama Masyarakat Adat',
                'slug' => 'kuliah-lapangan-ekowisata-loksado-bersama-masyarakat-adat',
                'category' => 'Akademik',
                'author' => 'Redaksi Humas',
                'image' => 'images/paket_loksado.jpg',
                'image_alt' => 'Kuliah lapangan ekowisata Loksado',
                'image_caption' => 'Mahasiswa dan pemandu lokal menyusuri Sungai Amandit di Loksado.',
                'excerpt' => 'Mahasiswa semester lima merancang jalur interpretasi alam dan dokumentasi wisata budaya di lereng Meratus.',
                'body' => "Mahasiswa semester lima Program Studi D4 Usaha Perjalanan Wisata mengikuti kuliah lapangan ekowisata di Loksado, Kabupaten Hulu Sungai Selatan. Kegiatan ini dirancang untuk menghubungkan teori perancangan perjalanan dengan praktik langsung di lapangan.\n\nSelama tiga hari, mahasiswa mempelajari tata kelola desa wisata, menyusun narasi interpretasi jalur, serta mendokumentasikan kearifan lokal masyarakat adat Dayak Meratus. Para mahasiswa juga berlatih melakukan asesmen keselamatan aktivitas wisata alam bersama pemandu setempat.\n\nHasil kuliah lapangan akan diolah menjadi portofolio rancangan paket wisata edukasi yang dapat digunakan mitra sekolah dan komunitas. Dosen pembimbing menekankan pentingnya prinsip pariwisata berkelanjutan dalam setiap keputusan perancangan.",
                'published_at' => '2026-12-14',
            ],
            [
                'title' => 'Pembukaan Laboratorium Hotel Terapan & Galeri Budaya',
                'slug' => 'pembukaan-laboratorium-hotel-terapan-galeri-budaya',
                'category' => 'Kampus',
                'author' => 'Redaksi Humas',
                'image' => 'images/facility_hotel_lab.jpg',
                'image_alt' => 'Pembukaan hotel praktik terapan',
                'image_caption' => 'Lobi Hotel Praktik Terapan dengan sentuhan arsitektur Banjar.',
                'excerpt' => 'Fasilitas baru ini menjadi pusat simulasi operasional perhotelan butik dengan sentuhan arsitektur Banjar.',
                'body' => "Politeknik Pariwisata Banua resmi membuka Laboratorium Hotel Terapan dan Galeri Budaya. Fasilitas ini dirancang sebagai pusat simulasi operasional perhotelan butik yang memadukan standar industri dengan sentuhan arsitektur Banjar.\n\nLaboratorium dilengkapi 24 kamar simulasi, lobi resepsionis, ruang housekeeping, serta dapur gastronomi berstandar industri. Sementara itu, Galeri Budaya menjadi ruang pamer kain Sasirangan, kriya Banjar, dan dokumentasi wisata budaya daerah.\n\nKe depan, kedua fasilitas ini akan digunakan untuk praktikum mahasiswa, pelatihan masyarakat mitra, serta kegiatan kunjungan sekolah. Pengelolaan dijalankan melalui kolaborasi program studi Perhotelan, Seni Kuliner, dan Usaha Perjalanan Wisata.",
                'published_at' => '2026-12-08',
            ],
            [
                'title' => 'Ekspedisi Konservasi Bekantan Pulau Bakut Dimulai',
                'slug' => 'ekspedisi-konservasi-bekantan-pulau-bakut-dimulai',
                'category' => 'Riset Terapan',
                'author' => 'Redaksi Humas',
                'image' => 'images/paket_bekantan.jpg',
                'image_alt' => 'Bekantan di hutan bakau Pulau Bakut',
                'image_caption' => 'Pengamatan bekantan di kawasan mangrove Pulau Bakut.',
                'excerpt' => 'Tim dosen dan mahasiswa memetakan jalur interpretasi mangrove serta kebiasaan satwa endemik di kawasan Pulau Bakut.',
                'body' => "Tim dosen dan mahasiswa Politeknik Pariwisata Banua memulai ekspedisi konservasi bekantan di kawasan Pulau Bakut, Kabupaten Barito Kuala. Kegiatan ini menggabungkan riset terapan ekowisata dengan pemetaan potensi wisata edukasi.\n\nSelama ekspedisi, tim mencatat titik pengamatan satwa, memetakan jalur interpretasi mangrove, dan mewawancarai pengelola kawasan. Data tersebut akan digunakan untuk menyusun modul pemanduan yang ramah terhadap habitat bekantan.\n\nKegiatan ini melibatkan mahasiswa dari beberapa program studi sebagai bagian dari pembelajaran berbasis proyek. Hasil pemetaan diharapkan menjadi dasar pengembangan paket wisata edukasi yang menjaga jarak aman dan kelestarian ekosistem.",
                'published_at' => '2026-12-02',
            ],
            [
                'title' => 'Lokakarya Pewarnaan Sasirangan untuk Mahasiswa Baru',
                'slug' => 'lokakarya-pewarnaan-sasirangan-untuk-mahasiswa-baru',
                'category' => 'Kegiatan Kampus',
                'author' => 'Redaksi Humas',
                'image' => 'images/paket_sasirangan.jpg',
                'image_alt' => 'Kain Sasirangan khas Banjar',
                'image_caption' => 'Peserta lokakarya mempraktikkan teknik jelujur kain Sasirangan.',
                'excerpt' => 'Mahasiswa mengenal teknik jelujur dan pewarna alam bersama perajin kampung Sasirangan Banjarmasin.',
                'body' => "Mahasiswa baru Politeknik Pariwisata Banua mengikuti lokakarya pewarnaan kain Sasirangan bersama perajin dari kampung Sasirangan Banjarmasin. Kegiatan ini menjadi bagian dari pengenalan budaya lokal pada masa orientasi kampus.\n\nPeserta belajar tentang sejarah motif, teknik jelujur, proses pewarnaan alami, hingga cara mempresentasikan kain sebagai produk wisata budaya. Setiap kelompok berkesempatan membuat karya sederhana dengan bimbingan langsung dari perajin.\n\nLokakarya ini menjadi awal dari rangkaian pembelajaran budaya Banjar yang akan dilanjutkan dengan kunjungan ke sentra kriya dan desa wisata di sekitar Banjarmasin.",
                'published_at' => '2026-11-25',
            ],
            [
                'title' => 'Sertifikasi Kompetensi Pramuwisata Muda Gelombang II',
                'slug' => 'sertifikasi-kompetensi-pramuwisata-muda-gelombang-ii',
                'category' => 'Sertifikasi',
                'author' => 'Redaksi Humas',
                'image' => 'images/hero_banua_river.jpg',
                'image_alt' => 'Kegiatan pemanduan wisata di sungai Banua',
                'image_caption' => 'Peserta sertifikasi melakukan simulasi pemanduan di kawasan sungai Martapura.',
                'excerpt' => 'LSP Pariwisata kembali menggelar uji kompetensi bagi calon pemandu wisata edukasi.',
                'body' => "Lembaga Sertifikasi Profesi Pariwisata Politeknik Pariwisata Banua menggelar uji kompetensi Pramuwisata Muda Gelombang II. Kegiatan ini diikuti mahasiswa dan praktisi yang telah menyelesaikan pelatihan dasar pemanduan.\n\nAsesmen mencakup pemahaman destinasi, teknik interpretasi, komunikasi dengan tamu, serta penerapan prosedur keselamatan. Peserta mempraktikkan pemanduan di kawasan sungai Martapura dan destinasi budaya sekitar Banjarmasin.\n\nHasil uji kompetensi akan diumumkan melalui papan informasi kampus dan portal resmi. Peserta yang lulus berhak memperoleh sertifikat kompetensi sesuai standar yang berlaku.",
                'published_at' => '2026-11-18',
            ],
            [
                'title' => 'Forum Kemitraan Sekolah Mitra Bahas Wisata Edukasi Berkelanjutan',
                'slug' => 'forum-kemitraan-sekolah-mitra-bahas-wisata-edukasi-berkelanjutan',
                'category' => 'Kerja Sama',
                'author' => 'Redaksi Humas',
                'image' => 'images/paket_loksado.jpg',
                'image_alt' => 'Diskusi kemitraan wisata edukasi',
                'image_caption' => 'Forum kemitraan membahas kurikulum kunjungan wisata edukasi sekolah.',
                'excerpt' => 'Sekolah mitra dan dosen menyusun kerangka kunjungan edukatif yang selaras dengan pembelajaran kelas.',
                'body' => "Politeknik Pariwisata Banua menyelenggarakan Forum Kemitraan Sekolah Mitra untuk membahas pengembangan wisata edukasi berkelanjutan. Forum ini dihadiri perwakilan sekolah, dinas terkait, dan dosen dari berbagai program studi.\n\nDiskusi menyoroti pentingnya keselarasan antara tujuan pembelajaran sekolah dan aktivitas kunjungan kampus. Peserta bersama-sama menyusun kerangka kunjungan yang mencakup pengenalan budaya, praktik laboratorium, serta refleksi hasil belajar.\n\nForum ini juga menjadi wadah umpan balik bagi pengelolaan paket wisata edukasi ke depan. Sekolah mitra dapat mengajukan kebutuhan jadwal dan tema kunjungan melalui humas kampus.",
                'published_at' => '2026-11-10',
            ],
            [
                'title' => 'Simulasi Layanan Front Office di Hotel Praktik Terapan',
                'slug' => 'simulasi-layanan-front-office-di-hotel-praktik-terapan',
                'category' => 'Praktikum',
                'author' => 'Redaksi Humas',
                'image' => 'images/facility_hotel_lab.jpg',
                'image_alt' => 'Simulasi layanan front office',
                'image_caption' => 'Mahasiswa berlatih proses check-in di meja resepsionis simulasi.',
                'excerpt' => 'Mahasiswa D3 Perhotelan mempraktikkan check-in, penanganan keluhan, dan komunikasi layanan tamu.',
                'body' => "Mahasiswa Program Studi D3 Perhotelan & Tata Graha menjalani simulasi layanan front office di Hotel Praktik Terapan. Kegiatan ini menjadi bagian dari evaluasi tengah semester yang menekankan kesiapan kerja.\n\nDalam simulasi, mahasiswa berperan sebagai resepsionis dan tamu dengan skenario beragam, mulai dari proses check-in, permintaan informasi wisata, hingga penanganan keluhan. Dosen menilai ketepatan prosedur, keramahan, dan kemampuan komunikasi.\n\nEvaluasi dilakukan langsung setelah setiap sesi agar mahasiswa dapat memperbaiki detail layanan. Hasil simulasi juga menjadi bahan penyusunan portofolio praktikum yang akan digunakan pada masa magang.",
                'published_at' => '2026-11-03',
            ],
            [
                'title' => 'Pameran Gastronomi Lahan Basah Digelar di Banjarbaru',
                'slug' => 'pameran-gastronomi-lahan-basah-digelar-di-banjarbaru',
                'category' => 'Kuliner',
                'author' => 'Redaksi Humas',
                'image' => 'images/news_campus_culinary.jpg',
                'image_alt' => 'Pameran gastronomi lahan basah',
                'image_caption' => 'Hidangan olahan bahan lokal lahan basah dipamerkan mahasiswa.',
                'excerpt' => 'Hidangan berbahan ikan sungai, sayur rawa, dan rempah lokal menjadi daya tarik pameran.',
                'body' => "Program Studi Seni Kuliner & Gastronomi menggelar pameran gastronomi lahan basah di kampus Banjarbaru. Pameran menampilkan ragam hidangan yang diolah dari ikan sungai, sayur rawa, dan rempah lokal Kalimantan Selatan.\n\nSetiap stan dikelola mahasiswa yang menjelaskan asal bahan, teknik pengolahan, dan nilai budaya di balik hidangan. Pengunjung juga dapat mengikuti sesi demonstrasi memasak singkat bersama dosen dan mahasiswa.\n\nPameran ini bertujuan memperkenalkan kekayaan kuliner lahan basah sekaligus melatih mahasiswa dalam mengemas pengalaman kuliner sebagai bagian dari wisata edukasi.",
                'published_at' => '2026-10-27',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [...$post, 'type' => Post::TYPE_BERITA],
            );
        }
    }

    private function seedPengumuman(): void
    {
        $posts = [
            [
                'title' => 'Jadwal Ujian Akhir Semester Ganjil 2026/2027',
                'slug' => 'jadwal-ujian-akhir-semester-ganjil-2026-2027',
                'category' => 'Akademik',
                'author' => 'Bagian Akademik',
                'image' => 'images/news_campus_culinary.jpg',
                'image_alt' => 'Kegiatan akademik kampus',
                'image_caption' => 'Kegiatan pembelajaran di lingkungan Politeknik Pariwisata Banua.',
                'excerpt' => 'Pelaksanaan praktik laboratorium dimulai 5 Januari 2027.',
                'body' => "Diberitahukan kepada seluruh mahasiswa bahwa Ujian Akhir Semester Ganjil 2026/2027 akan dilaksanakan pada 5–16 Januari 2027. Jadwal rinci per mata kuliah dapat diakses melalui papan informasi program studi masing-masing.\n\nMahasiswa wajib membawa kartu ujian dan memastikan tidak memiliki tunggakan administrasi. Untuk ujian praktik laboratorium, peserta diminta hadir 15 menit sebelum jadwal dan memakai perlengkapan sesuai ketentuan.\n\nPerubahan jadwal karena kondisi tertentu akan diinformasikan melalui portal resmi dan pengumuman resmi kampus.",
                'published_at' => '2026-12-22',
            ],
            [
                'title' => 'Pendaftaran Kunjungan Wisata Edukasi Sekolah Mitra',
                'slug' => 'pendaftaran-kunjungan-wisata-edukasi-sekolah-mitra',
                'category' => 'Kemitraan',
                'author' => 'Humas Kampus',
                'image' => 'images/hero_banua_river.jpg',
                'image_alt' => 'Kegiatan wisata edukasi',
                'image_caption' => 'Kegiatan kunjungan wisata edukasi bersama sekolah mitra.',
                'excerpt' => 'Kuota periode Februari–Maret 2027 telah dibuka melalui humas kampus.',
                'body' => "Pendaftaran kunjungan wisata edukasi bagi sekolah mitra untuk periode Februari–Maret 2027 telah dibuka. Kuota kunjungan dibatasi untuk menjaga kualitas pendampingan dan kenyamanan laboratorium.\n\nSekolah dapat mengajukan permohonan melalui humas kampus dengan mencantumkan jumlah peserta, jenjang, dan pilihan tema kunjungan. Tim humas akan menghubungi sekolah untuk konfirmasi jadwal serta rincian kegiatan.\n\nPrioritas diberikan kepada sekolah yang telah memiliki kerja sama aktif dan mengikuti ketentuan kunjungan kampus.",
                'published_at' => '2026-12-18',
            ],
            [
                'title' => 'Sertifikasi Kompetensi Pramuwisata Muda Gelombang II',
                'slug' => 'sertifikasi-kompetensi-pramuwisata-muda-gelombang-ii-pengumuman',
                'category' => 'Sertifikasi',
                'author' => 'LSP Pariwisata',
                'image' => 'images/hero_banua_river.jpg',
                'image_alt' => 'Sertifikasi pramuwisata',
                'image_caption' => 'Kegiatan asesmen pramuwisata muda.',
                'excerpt' => 'Daftar peserta uji kompetensi LSP Pariwisata telah diterbitkan.',
                'body' => "Daftar peserta Sertifikasi Kompetensi Pramuwisata Muda Gelombang II telah diterbitkan. Peserta dapat melihat daftar nama dan jadwal asesmen di papan informasi LSP Pariwisata.\n\nPeserta diharapkan hadir tepat waktu dengan membawa dokumen identitas dan mengenakan pakaian yang rapi. Asesmen akan dilaksanakan di kampus Banjarbaru dan kawasan praktik di sekitar Banjarmasin.\n\nPeserta yang berhalangan hadir wajib menyampaikan pemberitahuan tertulis kepada panitia paling lambat satu hari sebelum jadwal.",
                'published_at' => '2026-12-12',
            ],
            [
                'title' => 'Pembagian Jadwal Praktik Laboratorium Perhotelan',
                'slug' => 'pembagian-jadwal-praktik-laboratorium-perhotelan',
                'category' => 'Praktikum',
                'author' => 'Program Studi Perhotelan',
                'image' => 'images/facility_hotel_lab.jpg',
                'image_alt' => 'Praktik laboratorium perhotelan',
                'image_caption' => 'Mahasiswa mengikuti praktik di Hotel Praktik Terapan.',
                'excerpt' => 'Mahasiswa D3 Perhotelan & Tata Graha dapat melihat jadwal rotasi terbaru di papan informasi prodi.',
                'body' => "Jadwal rotasi praktik laboratorium perhotelan semester ganjil telah ditempel di papan informasi Program Studi D3 Perhotelan & Tata Graha. Mahasiswa diminta mencermati kelompok dan jam praktik masing-masing.\n\nPraktik dilaksanakan di Hotel Praktik Terapan dengan pembagian area front office, housekeeping, dan food and beverage service. Mahasiswa wajib mengenakan seragam praktik lengkap.\n\nPertanyaan mengenai jadwal dapat disampaikan kepada koordinator praktikum program studi.",
                'published_at' => '2026-12-05',
            ],
            [
                'title' => 'Pembukaan Pendaftaran Organisasi Kemahasiswaan',
                'slug' => 'pembukaan-pendaftaran-organisasi-kemahasiswaan',
                'category' => 'Kemahasiswaan',
                'author' => 'Bagian Kemahasiswaan',
                'image' => 'images/paket_sasirangan.jpg',
                'image_alt' => 'Kegiatan kemahasiswaan',
                'image_caption' => 'Kegiatan mahasiswa bersama perajin Sasirangan.',
                'excerpt' => 'Pendaftaran pengurus baru Himpunan Mahasiswa Pariwisata dibuka hingga 10 Desember 2026.',
                'body' => "Pendaftaran pengurus baru Himpunan Mahasiswa Pariwisata dan komunitas minat mahasiswa dibuka hingga 10 Desember 2026. Kesempatan ini terbuka bagi seluruh mahasiswa aktif Politeknik Pariwisata Banua.\n\nCalon pengurus dapat mendaftar melalui sekretariat kemahasiswaan dengan mengisi formulir dan menyampaikan motivasi singkat. Seleksi akan dilakukan melalui wawancara singkat dan diskusi kelompok.\n\nKegiatan ini diharapkan melahirkan pengurus yang mampu mengembangkan program kerja berbasis kepariwisataan dan pelestarian budaya.",
                'published_at' => '2026-11-28',
            ],
            [
                'title' => 'Pemeliharaan Jaringan dan Sistem Informasi Kampus',
                'slug' => 'pemeliharaan-jaringan-dan-sistem-informasi-kampus',
                'category' => 'Layanan',
                'author' => 'Unit Teknologi Informasi',
                'image' => 'images/facility_hotel_lab.jpg',
                'image_alt' => 'Layanan sistem informasi kampus',
                'image_caption' => 'Layanan sistem informasi kampus akan dilakukan pemeliharaan.',
                'excerpt' => 'Layanan jaringan kampus akan dilakukan pemeliharaan pada Sabtu, 21 November 2026.',
                'body' => "Dalam rangka meningkatkan keandalan layanan, Unit Teknologi Informasi akan melakukan pemeliharaan jaringan dan sistem informasi kampus pada Sabtu, 21 November 2026 pukul 08.00–14.00 WITA.\n\nSelama proses berlangsung, akses ke beberapa layanan internal kampus mungkin tidak tersedia sementara. Layanan publik portal tetap dapat diakses setelah pemeliharaan selesai.\n\nKami menyampaikan permohonan maaf atas ketidaknyamanan yang mungkin timbul dan terima kasih atas perhatiannya.",
                'published_at' => '2026-11-20',
            ],
            [
                'title' => 'Pengumuman Beasiswa Prestasi Semester Genap 2026/2027',
                'slug' => 'pengumuman-beasiswa-prestasi-semester-genap-2026-2027',
                'category' => 'Beasiswa',
                'author' => 'Bagian Kemahasiswaan',
                'image' => 'images/news_campus_culinary.jpg',
                'image_alt' => 'Mahasiswa berprestasi',
                'image_caption' => 'Mahasiswa berprestasi akademik dan non-akademik.',
                'excerpt' => 'Pendaftaran beasiswa prestasi semester genap dibuka hingga 15 Desember 2026.',
                'body' => "Beasiswa prestasi bagi mahasiswa aktif semester genap 2026/2027 dibuka hingga 15 Desember 2026. Beasiswa diberikan kepada mahasiswa dengan prestasi akademik dan non-akademik yang baik.\n\nBerkas yang perlu disiapkan meliputi transkrip nilai terakhir, surat keterangan aktif kuliah, sertifikat prestasi, serta surat rekomendasi dari program studi. Berkas diserahkan ke bagian kemahasiswaan melalui koordinat prodi.\n\nSeleksi dilakukan berdasarkan penilaian prestasi, kemampuan akademik, dan motivasi yang disampaikan calon penerima.",
                'published_at' => '2026-11-12',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [...$post, 'type' => Post::TYPE_PENGUMUMAN],
            );
        }
    }
}
