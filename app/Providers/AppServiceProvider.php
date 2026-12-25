<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TourGallery;
use App\Models\TourPackage;
use App\Models\User;
use App\Policies\FacilityPolicy;
use App\Policies\HeroSlidePolicy;
use App\Policies\PagePolicy;
use App\Policies\PostPolicy;
use App\Policies\StudyProgramPolicy;
use App\Policies\TourGalleryPolicy;
use App\Policies\TourPackagePolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(HeroSlide::class, HeroSlidePolicy::class);
        Gate::policy(StudyProgram::class, StudyProgramPolicy::class);
        Gate::policy(Facility::class, FacilityPolicy::class);
        Gate::policy(TourPackage::class, TourPackagePolicy::class);
        Gate::policy(TourGallery::class, TourGalleryPolicy::class);
    }
}
