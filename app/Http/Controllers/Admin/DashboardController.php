<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Userhelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use App\Models\Service;
use App\Models\Servicearea;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;


class DashboardController extends Controller
{
    public function dashboard()
    {
        // ---- Stat cards -------------------------------------------------
        // [label, model class, route name, icon, colour]
        $cards = collect([
            ['Services',       \App\Models\Service::class,      'services.index',       'fa-screwdriver-wrench', 'primary'],
            ['Service Areas',  \App\Models\Servicearea::class,  'service.area.index',   'fa-map-location-dot',   'success'],
            ['Blogs',          \App\Models\Blog::class,         'blogs.index',          'fa-newspaper',          'info'],
            ['Gallery Images', \App\Models\GalleryImage::class, 'gallery-images.index', 'fa-images',             'warning'],
            ['FAQs',           \App\Models\Faq::class,          'admin.faqs.index',     'fa-circle-question',    'secondary'],
            ['Pages',          \App\Models\Page::class,         'pages.index',          'fa-file-lines',         'dark'],
            ['Users',          \App\Models\User::class,         'user.index',           'fa-users',              'danger'],
            ['Tickets',        \App\Models\Ticket::class,       'ticket.index',         'fa-ticket',             'primary'],
        ])
        ->map(fn ($c) => $this->statCard(...$c))
        ->filter()
        ->values();

        // ---- Chart 1: content added per month (last 6 months) -----------
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $monthlySeries = [];
        foreach ([
            'Services'       => \App\Models\Service::class,
            'Blogs'          => \App\Models\Blog::class,
            'Gallery Images' => \App\Models\GalleryImage::class,
        ] as $label => $class) {
            if (! class_exists($class)) {
                continue;
            }

            $monthlySeries[$label] = $months->map(fn (Carbon $m) => $class::whereBetween('created_at', [
                $m->copy()->startOfMonth(),
                $m->copy()->endOfMonth(),
            ])->count())->all();
        }

        $monthLabels = $months->map(fn ($m) => $m->format('M Y'))->all();

        // ---- Chart 2: services per area ---------------------------------
        $areas = Servicearea::withCount('services')->orderBy('sort_order')->get();

        $areaLabels = $areas->pluck('title')->all();
        $areaCounts = $areas->pluck('services_count')->all();

        $unassigned = Service::whereNull('service_area_id')->count();
        if ($unassigned) {
            $areaLabels[] = 'No area';
            $areaCounts[] = $unassigned;
        }

        // ---- Table: recently updated services ---------------------------
        $recentServices = Service::with('serviceArea')
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'cards',
            'monthLabels',
            'monthlySeries',
            'areaLabels',
            'areaCounts',
            'recentServices'
        ));
    }

    /**
     * Builds one stat card. Returns null (card hidden) if the model doesn't exist,
     * so a wrong guess about a model name never breaks the dashboard.
     */
    private function statCard(string $label, string $class, string $route, string $icon, string $colour): ?array
    {
        if (! class_exists($class)) {
            return null;
        }

        $table     = (new $class)->getTable();
        $hasStatus = Schema::hasColumn($table, 'status');

        return [
            'label'  => $label,
            'total'  => $class::count(),
            'active' => $hasStatus ? $class::where('status', 1)->count() : null,
            'url'    => \Illuminate\Support\Facades\Route::has($route) ? route($route) : '#',
            'icon'   => $icon,
            'colour' => $colour,
        ];
    }
}
