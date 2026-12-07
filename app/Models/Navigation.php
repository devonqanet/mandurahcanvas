<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Table: navigations
 * Columns: id, title, url, route_name, parent_id, sort_order, open_new_tab, status
 *
 * Use $item->link in Blade (NOT $item->url).
 * `url` is only a fallback for custom links; the link is built from route_name
 * so it never depends on a hard-coded domain or a stale slug.
 */
class Navigation extends Model
{
    protected $table = 'navigations';

    protected $fillable = [
        'title', 'url', 'route_name', 'parent_id',
        'sort_order', 'open_new_tab', 'status',
    ];

    protected $casts = [
        'open_new_tab' => 'boolean',
        'status'       => 'boolean',
    ];

    /** Lookups, loaded once per request. */
    protected static ?array $areasByTitle = null;   // [lower title => Servicearea]
    protected static ?array $areasBySlug  = null;   // [slug        => Servicearea]
    protected static $services            = null;   // Collection

    /* ---------------------------------------------------------------- */
    /* Relations                                                         */
    /* ---------------------------------------------------------------- */

    public function parent()
    {
        return $this->belongsTo(Navigation::class, 'parent_id');
    }

    /** Active children only — used by the front-end menu. */
    public function children()
    {
        return $this->hasMany(Navigation::class, 'parent_id')
            ->where('status', 1)
            ->orderBy('sort_order');
    }

    /** All children, active or not — used by the admin. */
    public function allChildren()
    {
        return $this->hasMany(Navigation::class, 'parent_id')
            ->orderBy('sort_order');
    }

    /* ---------------------------------------------------------------- */
    /* Link                                                              */
    /* ---------------------------------------------------------------- */

    public function getLinkAttribute(): string
    {
        $route = trim((string) $this->route_name);

        $link = match ($route) {
            ''                      => null,
            'serviceareadetailpage' => $this->serviceAreaLink(),
            'servicedetailpage'     => $this->serviceDetailLink(),
            default                 => Route::has($route) ? route($route) : null,
        };

        return $link ?? $this->customUrl();
    }

    /**
     * Routes whose menu item should also light up on pages below them,
     * e.g. "Services" on /services/mandurah/anything,
     *      "Mandurah" on /services/mandurah/anything,
     *      "Blog" on /blog/some-post.
     */
    protected const SECTION_ROUTES = ['servicespage', 'serviceareadetailpage', 'blogpage'];

    /** True when this item is the current page itself. */
    public function isCurrent(): bool
    {
        $link = rtrim($this->link, '/');

        return $link !== '#' && $link === rtrim(url()->current(), '/');
    }

    /** True when this item, a page below it, or any child is the current page. */
    public function isActive(): bool
    {
        $current = rtrim(url()->current(), '/');
        $link    = rtrim($this->link, '/');

        if ($link === '#') {
            return false;
        }

        if ($link === $current) {
            return true;
        }

        if (in_array($this->route_name, self::SECTION_ROUTES, true)
            && str_starts_with($current, $link . '/')) {
            return true;
        }

        if ($this->relationLoaded('children')) {
            foreach ($this->children as $child) {
                if ($child->isActive()) {
                    return true;
                }
            }
        }

        return false;
    }

    /* ---------------------------------------------------------------- */

    protected function serviceAreaLink(): ?string
    {
        $area = static::findArea($this->title, $this->url);

        return $area ? route('serviceareadetailpage', [$area->slug]) : null;
    }

    protected function serviceDetailLink(): ?string
    {
        // Service items sit under their area item (Mandurah / Dawesville / Rockingham).
        $area = $this->parent
            ? static::findArea($this->parent->title, $this->parent->url)
            : null;

        if (! $area) {
            return null;
        }

        $service = static::findService($this->title, $area->id, $this->url);

        return $service ? route('servicedetailpage', [$area->slug, $service->slug]) : null;
    }

    /**
     * Stored url as a last resort. Full links pointing at this site are made
     * relative to the current APP_URL so they survive a domain move.
     */
    protected function customUrl(): string
    {
        $url = trim((string) $this->url);

        if ($url === '') {
            return '#';
        }

        if (Str::startsWith($url, ['#', 'tel:', 'mailto:'])) {
            return $url;
        }

        if (Str::startsWith($url, ['http://', 'https://'])) {
            $path = parse_url($url, PHP_URL_PATH) ?? '/';

            // Strip an old sub-folder (e.g. /dev_kumaresh01/mandurahcanvas) if present.
            $base = parse_url(config('app.url'), PHP_URL_PATH) ?: '';
            if (Str::contains($path, '/mandurahcanvas')) {
                $path = Str::after($path, '/mandurahcanvas');
            } elseif ($base && Str::startsWith($path, $base)) {
                $path = Str::after($path, $base);
            }

            // External site → keep as is.
            $host = parse_url($url, PHP_URL_HOST);
            if ($host && $host !== parse_url(config('app.url'), PHP_URL_HOST)
                && ! Str::contains($url, '/mandurahcanvas')) {
                return $url;
            }

            return url($path ?: '/');
        }

        return url($url);
    }

    /* ---------------------------------------------------------------- */
    /* Lookups                                                           */
    /* ---------------------------------------------------------------- */

    protected static function loadLookups(): void
    {
        if (static::$areasByTitle !== null) {
            return;
        }

        $areas = Servicearea::where('status', true)->get(['id', 'title', 'slug']);

        static::$areasByTitle = $areas->keyBy(fn ($a) => Str::lower(trim($a->title)))->all();
        static::$areasBySlug  = $areas->keyBy('slug')->all();

        static::$services = Service::where('status', true)
            ->get(['id', 'title', 'slug', 'service_area_id']);
    }

    /** Last path segments of a stored url, e.g. ['mandurah', 'camper-trailers-mandurah']. */
    protected static function urlSegments(?string $url): array
    {
        $path = trim((string) parse_url((string) $url, PHP_URL_PATH), '/');

        return $path === '' ? [] : explode('/', $path);
    }

    protected static function findArea(string $title, ?string $url = null): ?Servicearea
    {
        static::loadLookups();

        // 1. Exact title match
        if ($area = static::$areasByTitle[Str::lower(trim($title))] ?? null) {
            return $area;
        }

        // 2. Slug of the title
        if ($area = static::$areasBySlug[Str::slug($title)] ?? null) {
            return $area;
        }

        // 3. Slug taken from the stored url (…/services/{area})
        $segments = static::urlSegments($url);
        $i = array_search('services', $segments, true);
        if ($i !== false && isset($segments[$i + 1])) {
            return static::$areasBySlug[$segments[$i + 1]] ?? null;
        }

        return null;
    }

    protected static function findService(string $title, int $areaId, ?string $url = null): ?Service
    {
        static::loadLookups();

        // Cast: some MySQL drivers return ids as strings, which would break ===.
        $inScope = static::$services->filter(
            fn ($s) => $s->service_area_id === null || (int) $s->service_area_id === $areaId
        );

        // Area-specific service wins over a global one.
        $pick = fn ($matches) => $matches->firstWhere('service_area_id', $areaId)
            ?? $matches->first();

        // 1. Slug from the stored url (e.g. camper-trailers-mandurah)
        $segments = static::urlSegments($url);
        if ($segments) {
            $urlSlug = end($segments);
            if ($found = $pick($inScope->where('slug', $urlSlug))) {
                return $found;
            }
        }

        // 2. Title match (case-insensitive)
        $byTitle = $inScope->filter(
            fn ($s) => Str::lower(trim($s->title)) === Str::lower(trim($title))
        );
        if ($found = $pick($byTitle)) {
            return $found;
        }

        // 3. Slug match: "camper-trailers" or "camper-trailers-{area}"
        $base = Str::slug($title);
        $area = collect(static::$areasBySlug)->firstWhere('id', $areaId);
        $candidates = array_filter([$base, $area ? $base . '-' . $area->slug : null]);

        return $pick($inScope->whereIn('slug', $candidates));
    }
}