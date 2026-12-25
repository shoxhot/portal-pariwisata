<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        $news = $this->news();
        $publishedPackages = $this->tourPackages()->where('is_published', true)->values();
        $featuredPackage = $publishedPackages->firstWhere('slug', 'ekspedisi-rakit-bambu-hutan-meratus')
            ?? $publishedPackages->first();

        $otherPackages = collect([
            'jejak-konservasi-bekantan-pulau-bakut',
            'lokakarya-pewarnaan-kain-sasirangan',
        ])
            ->map(fn (string $slug) => $publishedPackages->firstWhere('slug', $slug))
            ->filter()
            ->reject(fn (array $package) => $featuredPackage && $package['slug'] === $featuredPackage['slug'])
            ->values();

        if ($otherPackages->count() < 2) {
            $otherPackages = $publishedPackages
                ->reject(fn (array $package) => $featuredPackage && $package['slug'] === $featuredPackage['slug'])
                ->take(2)
                ->values();
        }

        $facilities = $this->facilities();

        return view('public.home', [
            'slides' => $this->heroSlides(),
            'sambutan' => $this->sambutan(),
            'programs' => $this->studyPrograms(),
            'featuredFacility' => $facilities[0] ?? null,
            'otherFacilities' => array_slice($facilities, 1),
            'latestNews' => $news->take(3)->values(),
            'latestAnnouncements' => $this->announcements()->take(4)->values(),
            'featuredPackage' => $featuredPackage,
            'otherPackages' => $otherPackages,
        ]);
    }

    public function visiMisi(): View
    {
        return view('public.visi-misi', [
            'page' => $this->visiMisiContent(),
        ]);
    }

    public function programStudi(): View
    {
        return view('public.program-studi', [
            'programs' => $this->studyPrograms(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'facilities' => $this->facilities(),
        ]);
    }

    public function beritaIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = $this->news();

        if ($search !== '') {
            $needle = Str::lower($search);
            $items = $items->filter(function (array $post) use ($needle) {
                return Str::contains(Str::lower($post['title']), $needle)
                    || Str::contains(Str::lower($post['excerpt']), $needle)
                    || Str::contains(Str::lower($post['category']), $needle);
            })->values();
        }

        return view('public.berita.index', [
            'berita' => $this->paginate($items, 6, $request),
            'search' => $search,
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $berita = $this->news()->firstWhere('slug', $slug);
        abort_if(! $berita, 404);

        return view('public.berita.show', [
            'berita' => $berita,
        ]);
    }

    public function pengumumanIndex(Request $request): View
    {
        return view('public.pengumuman.index', [
            'pengumuman' => $this->paginate($this->announcements(), 6, $request),
        ]);
    }

    public function pengumumanShow(string $slug): View
    {
        $pengumuman = $this->announcements()->firstWhere('slug', $slug);
        abort_if(! $pengumuman, 404);

        return view('public.pengumuman.show', [
            'pengumuman' => $pengumuman,
        ]);
    }

    public function paketIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $items = $this->tourPackages()->where('is_published', true)->values();

        if ($search !== '') {
            $needle = Str::lower($search);
            $items = $items->filter(function (array $package) use ($needle) {
                return Str::contains(Str::lower($package['title']), $needle)
                    || Str::contains(Str::lower($package['destination']), $needle)
                    || Str::contains(Str::lower($package['summary']), $needle);
            })->values();
        }

        return view('public.paket-wisata.index', [
            'paket' => $this->paginate($items, 6, $request),
            'search' => $search,
        ]);
    }

    public function paketShow(string $slug): View
    {
        $paket = $this->tourPackages()->firstWhere('slug', $slug);
        abort_if(! $paket || ! $paket['is_published'], 404);

        return view('public.paket-wisata.show', [
            'paket' => $paket,
        ]);
    }

    private function paginate(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $lastPage = max(1, (int) ceil($items->count() / $perPage));
        $page = min(max(1, (int) $request->query('page', 1)), $lastPage);

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );
    }

    private function heroSlides(): array
    {
        return collect([
            [
                'title' => 'Merawat Pesona Sungai dan Budaya Banua',
                'subtitle' => 'Politeknik Pariwisata Banua mempertemukan pendidikan vokasi perhotelan dengan kurasi paket wisata edukasi berakar pada kearifan lokal Kalimantan Selatan.',
                'image' => 'images/hero_banua_river.jpg',
                'caption' => 'Pasar Terapung Lok Baintan — Laboratorium Alam Mahasiswa',
                'alt' => 'Perahu jukung di Pasar Terapung Lok Baintan saat matahari terbit',
            ],
            [
                'title' => 'Belajar Langsung dari Hutan dan Sungai Meratus',
                'subtitle' => 'Ekspedisi lapangan mahasiswa memadukan interpretasi ekowisata, konservasi hutan tropis basah, dan pendampingan masyarakat adat Dayak Meratus.',
                'image' => 'images/paket_loksado.jpg',
                'caption' => 'Rakit Bambu Sungai Amandit, Loksado',
                'alt' => 'Rakit bambu menyusuri Sungai Amandit di Loksado',
            ],
            [
                'title' => 'Kuliner Banjar sebagai Bahasa Budaya',
                'subtitle' => 'Laboratorium boga dan gastronomi kampus mengangkat bahan pangan lokal lahan basah menjadi sajian yang bercerita tentang tanah Banjar.',
                'image' => 'images/news_campus_culinary.jpg',
                'caption' => 'Laboratorium Boga & Gastronomi Kampus',
                'alt' => 'Mahasiswa tata boga menyajikan kuliner Banjar',
            ],
        ])->values()->map(function (array $slide, int $index) {
            $slide['image_url'] = asset($slide['image']);
            $slide['number'] = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);

            return $slide;
        })->all();
    }

    private function sambutan(): array
    {
        return [
            'eyebrow' => 'Sambutan Direktur',
            'quote' => 'Pariwisata bukan sekadar perjalanan, melainkan ruang belajar hidup untuk menjaga martabat budaya dan ekosistem sungai kita.',
            'body' => 'Selamat datang di portal resmi Politeknik Pariwisata Banua. Melalui pembelajaran terapan di kampus dan praktik lapangan langsung bersama komunitas desa wisata, kami menyiapkan lulusan yang tangguh, ramah, dan berwawasan lestari.',
            'name' => 'Dr. Hj. Ratna Kusumawardhani, M.Par.',
            'role' => 'Direktur Politeknik Pariwisata Banua',
            'image' => 'images/director_portrait.jpg',
            'image_url' => asset('images/director_portrait.jpg'),
            'alt' => 'Potret Direktur Politeknik Pariwisata Banua',
        ];
    }

    private function visiMisiContent(): array
    {
        return [
            'eyebrow' => 'Arah Kampus',
            'title' => 'Visi & Misi',
            'intro' => 'Politeknik Pariwisata Banua menegaskan arah pendidikan vokasi pariwisata yang berakar pada kearifan lokal dan berdaya saing global.',
            'vision' => 'Menjadi perguruan tinggi vokasi pariwisata unggul yang melahirkan SDM profesional, berbudaya, dan peduli terhadap kelestarian alam serta kehidupan masyarakat Kalimantan Selatan.',
            'missions' => [
                'Menyelenggarakan pendidikan vokasi pariwisata yang adaptif terhadap kebutuhan industri dan perkembangan teknologi.',
                'Mengembangkan pembelajaran berbasis praktik lapangan dan kemitraan bersama masyarakat, desa wisata, serta pelaku industri pariwisata.',
                'Melakukan penelitian terapan dan pengabdian kepada masyarakat untuk mendukung pariwisata berkelanjutan di lahan basah dan pegunungan Meratus.',
                'Memperkuat karakter mahasiswa yang menjunjung etika, keramahtamahan, dan pelestarian budaya Banjar.',
                'Membangun tata kelola kampus yang transparan, akuntabel, dan kolaboratif.',
            ],
        ];
    }

    private function studyPrograms(): array
    {
        return array_map(fn (array $program) => [
            ...$program,
            'image_url' => asset($program['image']),
        ], [
            [
                'name' => 'Usaha Perjalanan Wisata',
                'slug' => 'usaha-perjalanan-wisata',
                'level' => 'Sarjana Terapan (D4)',
                'description' => 'Perancangan tur, manajemen destinasi, dan pemanduan ekowisata berkelanjutan.',
                'image' => 'images/paket_loksado.jpg',
                'icon' => 'map',
                'alt' => 'Rakit bambu menyusuri Sungai Amandit Loksado',
            ],
            [
                'name' => 'Perhotelan & Tata Graha',
                'slug' => 'perhotelan-tata-graha',
                'level' => 'Diploma Tiga (D3)',
                'description' => 'Operasional kantor depan, layanan kamar, dan keramahtamahan berstandar global.',
                'image' => 'images/facility_hotel_lab.jpg',
                'icon' => 'hotel',
                'alt' => 'Lobi Hotel Praktik Terapan Politeknik Pariwisata Banua',
            ],
            [
                'name' => 'Seni Kuliner & Gastronomi',
                'slug' => 'seni-kuliner-gastronomi',
                'level' => 'Diploma Tiga (D3)',
                'description' => 'Pengolahan boga Nusantara, pastri modern, dan manajemen dapur komersial.',
                'image' => 'images/news_campus_culinary.jpg',
                'icon' => 'restaurant',
                'alt' => 'Mahasiswa Seni Kuliner menyajikan hidangan Banjar',
            ],
        ]);
    }

    private function facilities(): array
    {
        return array_map(fn (array $facility) => [
            ...$facility,
            'image_url' => asset($facility['image']),
        ], [
            [
                'name' => 'Hotel Praktik Terapan & Dapur Gastronomi',
                'description' => 'Dilengkapi 24 kamar simulasi, lobi resepsionis, studio perjalanan digital, serta laboratorium boga berstandar industri.',
                'image' => 'images/facility_hotel_lab.jpg',
                'alt' => 'Lobi Hotel Praktik Terapan Politeknik Pariwisata Banua',
            ],
            [
                'name' => 'Laboratorium Ekowisata & Pemanduan',
                'description' => 'Ruang belajar interpretasi alam, pemetaan jalur, dan simulasi pemanduan wisata edukasi berbasis masyarakat.',
                'image' => 'images/hero_banua_river.jpg',
                'alt' => 'Perahu jukung di Pasar Terapung Lok Baintan',
            ],
            [
                'name' => 'Galeri Budaya & Studio Kriya',
                'description' => 'Ruang pamer kain Sasirangan, kriya Banjar, dan dokumentasi wisata budaya untuk pembelajaran lintas disiplin.',
                'image' => 'images/paket_sasirangan.jpg',
                'alt' => 'Kain Sasirangan khas Banjarmasin',
            ],
        ]);
    }

    private function news(): Collection
    {
        return collect([
            [
                'title' => 'Mahasiswa Polpar Banua Raih Juara Kuliner Nusantara 2026',
                'slug' => 'mahasiswa-polpar-banua-raih-juara-kuliner-nusantara-2026',
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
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
                'type' => 'berita',
                'category' => 'Kuliner',
                'author' => 'Redaksi Humas',
                'image' => 'images/news_campus_culinary.jpg',
                'image_alt' => 'Pameran gastronomi lahan basah',
                'image_caption' => 'Hidangan olahan bahan lokal lahan basah dipamerkan mahasiswa.',
                'excerpt' => 'Hidangan berbahan ikan sungai, sayur rawa, dan rempah lokal menjadi daya tarik pameran.',
                'body' => "Program Studi Seni Kuliner & Gastronomi menggelar pameran gastronomi lahan basah di kampus Banjarbaru. Pameran menampilkan ragam hidangan yang diolah dari ikan sungai, sayur rawa, dan rempah lokal Kalimantan Selatan.\n\nSetiap stan dikelola mahasiswa yang menjelaskan asal bahan, teknik pengolahan, dan nilai budaya di balik hidangan. Pengunjung juga dapat mengikuti sesi demonstrasi memasak singkat bersama dosen dan mahasiswa.\n\nPameran ini bertujuan memperkenalkan kekayaan kuliner lahan basah sekaligus melatih mahasiswa dalam mengemas pengalaman kuliner sebagai bagian dari wisata edukasi.",
                'published_at' => '2026-10-27',
            ],
        ])->map(fn (array $post) => $this->formatPost($post))
            ->sortByDesc('published_at')
            ->values();
    }

    private function announcements(): Collection
    {
        return collect([
            [
                'title' => 'Jadwal Ujian Akhir Semester Ganjil 2026/2027',
                'slug' => 'jadwal-ujian-akhir-semester-ganjil-2026-2027',
                'type' => 'pengumuman',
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
                'type' => 'pengumuman',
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
                'slug' => 'sertifikasi-kompetensi-pramuwisata-muda-gelombang-ii',
                'type' => 'pengumuman',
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
                'type' => 'pengumuman',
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
                'type' => 'pengumuman',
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
                'type' => 'pengumuman',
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
                'type' => 'pengumuman',
                'category' => 'Beasiswa',
                'author' => 'Bagian Kemahasiswaan',
                'image' => 'images/news_campus_culinary.jpg',
                'image_alt' => 'Mahasiswa berprestasi',
                'image_caption' => 'Mahasiswa berprestasi akademik dan non-akademik.',
                'excerpt' => 'Pendaftaran beasiswa prestasi semester genap dibuka hingga 15 Desember 2026.',
                'body' => "Beasiswa prestasi bagi mahasiswa aktif semester genap 2026/2027 dibuka hingga 15 Desember 2026. Beasiswa diberikan kepada mahasiswa dengan prestasi akademik dan non-akademik yang baik.\n\nBerkas yang perlu disiapkan meliputi transkrip nilai terakhir, surat keterangan aktif kuliah, sertifikat prestasi, serta surat rekomendasi dari program studi. Berkas diserahkan ke bagian kemahasiswaan melalui koordinat prodi.\n\nSeleksi dilakukan berdasarkan penilaian prestasi, kemampuan akademik, dan motivasi yang disampaikan calon penerima.",
                'published_at' => '2026-11-12',
            ],
        ])->map(fn (array $post) => $this->formatPost($post))
            ->sortByDesc('published_at')
            ->values();
    }

    private function tourPackages(): Collection
    {
        return collect([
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
                'description' => "Paket rintisan ini masih dalam tahap penyusunan kurikulum dan belum diterbitkan ke publik. Paket akan menggabungkan pengenalan geologi, ekologi hutan Meratus, dan wisata berbasis masyarakat.",
                'galleries' => [
                    ['image' => 'images/paket_loksado.jpg', 'caption' => 'Lanskap Pegunungan Meratus.'],
                ],
            ],
        ])->map(fn (array $package) => $this->formatPackage($package))->values();
    }

    private function formatPost(array $post): array
    {
        $date = Carbon::parse($post['published_at'])->locale('id');

        $post['image_url'] = asset($post['image']);
        $post['published_date'] = $date->translatedFormat('j F Y');
        $post['published_date_short'] = $date->translatedFormat('j M Y');
        $post['published_day'] = $date->format('j');
        $post['published_month_year'] = $date->translatedFormat('M Y');
        $post['published_month_short'] = $date->translatedFormat('M y');
        $post['paragraphs'] = $this->paragraphs($post['body']);

        return $post;
    }

    private function formatPackage(array $package): array
    {
        $package['cover_image_url'] = asset($package['cover_image']);
        $package['price_formatted'] = 'Rp '.number_format($package['price'], 0, ',', '.');
        $package['duration_label'] = $this->durationLabel($package['duration_days']);
        $package['paragraphs'] = $this->paragraphs($package['description']);
        $package['galleries'] = array_map(fn (array $gallery) => [
            ...$gallery,
            'image_url' => asset($gallery['image']),
            'alt' => $gallery['caption'],
        ], $package['galleries']);

        return $package;
    }

    private function durationLabel(int $days): string
    {
        if ($days <= 1) {
            return '1 Hari';
        }

        $nights = $days - 1;

        return $days.' Hari '.$nights.' Malam';
    }

    private function paragraphs(string $text): array
    {
        return array_values(array_filter(
            preg_split('/\R{2,}/', trim($text)) ?: [],
            fn (string $paragraph) => trim($paragraph) !== '',
        ));
    }
}
