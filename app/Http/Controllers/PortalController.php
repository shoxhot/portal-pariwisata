<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TourPackage;
use App\Support\ImageStorage;
use Illuminate\Http\Request;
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

        $berita = Post::berita()
            ->published()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $term = "%{$search}%";
                $query->whereLike('title', $term)
                    ->orWhereLike('excerpt', $term)
                    ->orWhereLike('category', $term)
                    ->orWhereLike('body', $term);
            }))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Post $post) => $this->formatPost($post));

        return view('public.berita.index', [
            'berita' => $berita,
            'search' => $search,
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $berita = Post::berita()->published()->where('slug', $slug)->firstOrFail();

        return view('public.berita.show', [
            'berita' => $this->formatPost($berita),
        ]);
    }

    public function pengumumanIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $pengumuman = Post::pengumuman()
            ->published()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $term = "%{$search}%";
                $query->whereLike('title', $term)->orWhereLike('excerpt', $term)->orWhereLike('body', $term);
            }))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Post $post) => $this->formatPost($post));

        return view('public.pengumuman.index', [
            'pengumuman' => $pengumuman,
        ]);
    }

    public function pengumumanShow(string $slug): View
    {
        $pengumuman = Post::pengumuman()->published()->where('slug', $slug)->firstOrFail();

        return view('public.pengumuman.show', [
            'pengumuman' => $this->formatPost($pengumuman),
        ]);
    }

    public function paketIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $paket = TourPackage::published()
            ->with('galleries')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $term = "%{$search}%";
                $query->whereLike('title', $term)
                    ->orWhereLike('destination', $term)
                    ->orWhereLike('summary', $term)
                    ->orWhereLike('description', $term);
            }))
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (TourPackage $package) => $this->formatPackage($package));

        return view('public.paket-wisata.index', [
            'paket' => $paket,
            'search' => $search,
        ]);
    }

    public function paketShow(string $slug): View
    {
        $paket = TourPackage::published()
            ->with('galleries')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.paket-wisata.show', [
            'paket' => $this->formatPackage($paket),
        ]);
    }

    private function heroSlides(): array
    {
        $slides = HeroSlide::query()->orderBy('order')->orderBy('id')->get();

        if ($slides->isEmpty()) {
            $slides = collect([new HeroSlide([
                'title' => 'Merawat Pesona Sungai dan Budaya Banua',
                'subtitle' => 'Politeknik Pariwisata Banua mempertemukan pendidikan vokasi perhotelan dengan kurasi paket wisata edukasi berakar pada kearifan lokal Kalimantan Selatan.',
                'image' => 'images/hero_banua_river.jpg',
                'order' => 1,
            ])]);
        }

        return $slides->values()->map(function (HeroSlide $slide, int $index) {
            $subtitle = (string) ($slide->subtitle ?? '');

            return [
                'title' => $slide->title,
                'subtitle' => $subtitle,
                'image' => $slide->image,
                'image_url' => ImageStorage::url($slide->image),
                'caption' => Str::limit(strip_tags($subtitle), 90),
                'alt' => $slide->title,
                'number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
            ];
        })->all();
    }

    private function sambutan(): array
    {
        $page = Page::where('key', Page::KEY_SAMBUTAN)->first();
        $meta = is_array($page?->meta) ? $page->meta : [];

        return [
            'eyebrow' => $meta['eyebrow'] ?? 'Sambutan Direktur',
            'quote' => $meta['quote'] ?? 'Pariwisata bukan sekadar perjalanan, melainkan ruang belajar hidup untuk menjaga martabat budaya dan ekosistem sungai kita.',
            'body' => $page?->body ?? 'Selamat datang di portal resmi Politeknik Pariwisata Banua. Melalui pembelajaran terapan di kampus dan praktik lapangan langsung bersama komunitas desa wisata, kami menyiapkan lulusan yang tangguh, ramah, dan berwawasan lestari.',
            'name' => $meta['person_name'] ?? 'Dr. Hj. Ratna Kusumawardhani, M.Par.',
            'role' => $meta['person_role'] ?? 'Direktur Politeknik Pariwisata Banua',
            'image' => $page?->image,
            'image_url' => ImageStorage::url($page?->image, 'images/director_portrait.jpg'),
            'alt' => $meta['image_alt'] ?? 'Potret Direktur Politeknik Pariwisata Banua',
        ];
    }

    private function visiMisiContent(): array
    {
        $page = Page::where('key', Page::KEY_VISI_MISI)->first();
        $meta = is_array($page?->meta) ? $page->meta : [];
        $missions = $meta['missions'] ?? null;

        if (is_string($missions)) {
            $missions = preg_split('/\R/', $missions) ?: [];
        }

        return [
            'eyebrow' => $meta['eyebrow'] ?? 'Arah Kampus',
            'title' => $page?->title ?? 'Visi & Misi',
            'intro' => $meta['intro'] ?? $page?->body ?? 'Politeknik Pariwisata Banua menegaskan arah pendidikan vokasi pariwisata yang berakar pada kearifan lokal dan berdaya saing global.',
            'vision' => $meta['vision'] ?? 'Menjadi perguruan tinggi vokasi pariwisata unggul yang melahirkan SDM profesional, berbudaya, dan peduli terhadap kelestarian alam serta kehidupan masyarakat Kalimantan Selatan.',
            'missions' => is_array($missions) && count($missions) > 0
                ? array_values(array_filter($missions))
                : [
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
        return StudyProgram::query()->orderBy('id')->get()->map(fn (StudyProgram $program) => [
            'name' => $program->name,
            'slug' => $program->slug,
            'level' => $program->level,
            'description' => $program->description,
            'image' => $program->image,
            'image_url' => ImageStorage::url($program->image, 'images/paket_loksado.jpg'),
            'icon' => $this->programIcon($program->slug, $program->name),
            'alt' => $program->name,
        ])->all();
    }

    private function facilities(): array
    {
        return Facility::query()->orderBy('id')->get()->map(fn (Facility $facility) => [
            'name' => $facility->name,
            'description' => $facility->description,
            'image' => $facility->image,
            'image_url' => ImageStorage::url($facility->image, 'images/facility_hotel_lab.jpg'),
            'alt' => $facility->name,
        ])->all();
    }

    private function news(): Collection
    {
        return Post::berita()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Post $post) => $this->formatPost($post))
            ->values();
    }

    private function announcements(): Collection
    {
        return Post::pengumuman()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Post $post) => $this->formatPost($post))
            ->values();
    }

    private function tourPackages(): Collection
    {
        return TourPackage::query()
            ->with('galleries')
            ->orderBy('id')
            ->get()
            ->map(fn (TourPackage $package) => $this->formatPackage($package))
            ->values();
    }

    private function formatPost(Post $post): array
    {
        $date = Carbon::parse($post->published_at ?? $post->created_at ?? now())->locale('id');
        $body = (string) $post->body;

        return [
            'title' => $post->title,
            'slug' => $post->slug,
            'type' => $post->type,
            'category' => $post->category ?: ($post->type === Post::TYPE_PENGUMUMAN ? 'Pengumuman' : 'Berita'),
            'author' => $post->author ?: 'Redaksi Humas',
            'image' => $post->image,
            'image_url' => ImageStorage::url($post->image),
            'image_alt' => $post->image_alt ?: $post->title,
            'image_caption' => $post->image_caption ?? '',
            'excerpt' => $post->excerpt ?: Str::limit(trim(strip_tags($body)), 160),
            'body' => $body,
            'published_at' => $date->toDateString(),
            'published_date' => $date->translatedFormat('j F Y'),
            'published_date_short' => $date->translatedFormat('j M Y'),
            'published_day' => $date->format('j'),
            'published_month_year' => $date->translatedFormat('M Y'),
            'published_month_short' => $date->translatedFormat('M y'),
            'paragraphs' => $this->paragraphs($body),
        ];
    }

    private function formatPackage(TourPackage $package): array
    {
        $galleries = $package->relationLoaded('galleries')
            ? $package->galleries
            : $package->galleries()->get();

        $price = (float) $package->price;

        return [
            'title' => $package->title,
            'slug' => $package->slug,
            'destination' => $package->destination,
            'duration_days' => (int) $package->duration_days,
            'price' => $price,
            'is_published' => (bool) $package->is_published,
            'academic_companion' => $package->academic_companion ?: '-',
            'cover_image' => $package->cover_image,
            'cover_image_url' => ImageStorage::url($package->cover_image, 'images/paket_loksado.jpg'),
            'cover_alt' => $package->cover_alt ?: $package->title,
            'summary' => $package->summary ?: Str::limit(trim(strip_tags((string) $package->description)), 160),
            'description' => (string) $package->description,
            'paragraphs' => $this->paragraphs((string) $package->description),
            'price_formatted' => 'Rp '.number_format($price, 0, ',', '.'),
            'duration_label' => $this->durationLabel((int) $package->duration_days),
            'galleries' => $galleries->map(fn ($gallery) => [
                'image' => $gallery->image,
                'caption' => $gallery->caption,
                'image_url' => ImageStorage::url($gallery->image, 'images/paket_loksado.jpg'),
                'alt' => $gallery->caption ?: $package->title,
            ])->values()->all(),
        ];
    }

    private function programIcon(string $slug, string $name): string
    {
        $key = Str::lower($slug.' '.$name);

        return match (true) {
            Str::contains($key, ['perjalanan', 'wisata', 'tour']) => 'map',
            Str::contains($key, ['hotel', 'perhotelan', 'graha']) => 'hotel',
            Str::contains($key, ['kuliner', 'gastronomi', 'boga']) => 'restaurant',
            default => 'school',
        };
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
