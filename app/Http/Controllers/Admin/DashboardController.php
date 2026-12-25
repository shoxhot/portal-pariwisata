<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Berita', 'total' => Post::berita()->count()],
                ['label' => 'Pengumuman', 'total' => Post::pengumuman()->count()],
                ['label' => 'Paket Wisata', 'total' => TourPackage::count()],
                ['label' => 'Program Studi', 'total' => StudyProgram::count()],
                ['label' => 'Fasilitas', 'total' => Facility::count()],
                ['label' => 'Hero Slide', 'total' => HeroSlide::count()],
                ['label' => 'Halaman', 'total' => Page::count()],
                ['label' => 'Pengguna', 'total' => User::count()],
            ],
        ]);
    }
}
