<?php

namespace App\Providers;

use App\Models\SiteLink;
use Illuminate\Support\Facades\View;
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
        View::composer('components.public.footer', function ($view): void {
            $view->with('siteLinkGroups', SiteLink::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('group_name'));
        });
    }
}
