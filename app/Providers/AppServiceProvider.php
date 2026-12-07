<?php

namespace App\Providers;

use App\Models\Navigation;
use App\Models\Page;
use App\Models\SiteSetting;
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
        View::composer('*', function ($view) {

            $siteSetting = SiteSetting::first();

            $navigationItems = Navigation::with([
                    'children' => function ($query) {
                        $query->where('status', 1)->orderBy('sort_order');
                    },
                    'children.children' => function ($query) {
                        $query->where('status', 1)->orderBy('sort_order');
                    }
                ])
                ->whereNull('parent_id')
                ->where('status', 1)
                ->whereNotIn('route_name', ['blogpage', 'faqpage'])
                ->orderBy('sort_order')
                ->get();
                
            // Footer menus (include everything)
            $footerNavigationItems = Navigation::with('children')
                ->whereNull('parent_id')
                ->where('status', 1)
                ->orderBy('sort_order')
                ->get();

            $routeName = request()->route()?->getName();

            $seoPage = Page::where('slug', $routeName)
                ->where('status', 1)
                ->first();

            $view->with(compact(
                'siteSetting',
                'navigationItems',
                'footerNavigationItems',
                'seoPage'
            ));
        });
    }
}
