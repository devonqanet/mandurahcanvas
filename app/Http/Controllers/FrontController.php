<?php

namespace App\Http\Controllers;

use App\Models\AboutCustomJob;
use App\Models\AboutFeature;
use App\Models\AboutPage;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Feature;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\Homecustdesign;
use App\Models\Homewelcome;
use App\Models\Service;
use App\Models\Servicearea;
use App\Models\Setting;
use App\Models\Whychooseus;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $banners = Banner::where('page', 'home')->where('status', 1)->orderBy('sort_order')->get();
        $features = Feature::where('status', 1)->get();
        $homewelcome = Homewelcome::where('status', 1)->first();
        $homecustdsgn = Homecustdesign::where('status', 1)->first();
        $whychooseus = Whychooseus::where('status', 1)->get();
        $services = Service::with(['images', 'faqs', 'beforeAfters', 'serviceArea'])->where('status', true)->get();
        $galleryImages = GalleryImage::with('category')
                                    ->where('status', 1)
                                    ->latest()
                                    ->take(12)
                                    ->get();
    
        return view('frontend.index', compact('banners', 'features', 'homewelcome', 'homecustdsgn', 'whychooseus', 'services', 'galleryImages'));
    }

    public function about()
    {
        $banner = Banner::where('page', 'about')->where('status', 1)->orderBy('sort_order')->first();
        
        $about = AboutPage::where('is_published', true)->firstOrFail();

        $features = AboutFeature::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.about', compact('about', 'banner', 'features'));
        // return view('frontend.about');
    }

    public function services()
    {
        $banner = Banner::where('page', 'service')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->first();

        $serviceareas = Servicearea::where('status', true)
            ->withCount([
                'services' => fn ($query) => $query->where('status', true),
            ])
            ->orderBy('sort_order')
            ->get();

        $more = Service::with('serviceArea')
            ->where('slug', 'more')
            ->where('status', true)
            ->first();

        return view('frontend.services', compact('banner', 'serviceareas', 'more'));
    }


    /**
     * /services/{area}
     * All services assigned to the selected area, plus global services.
     */
    public function service_area_detail(string $area)
    {
        $serviceArea = Servicearea::where('slug', $area)
            ->where('status', true)
            ->firstOrFail();

        $services = Service::where('status', true)
            ->where(fn ($q) => $q->where('service_area_id', $serviceArea->id)
                                 ->orWhereNull('service_area_id'))
            ->orderBy('sort_order')
            ->get();

        return view('frontend.service-area-detail', [
            'area'     => $serviceArea,   // the view expects the model as $area
            'services' => $services,
        ]);
    }


    /**
     * /services/{area}/{slug}
     * Global or area-specific service detail.
     */
    public function service_detail(string $area, string $slug)
    {
        $serviceArea = Servicearea::where('slug', $area)
            ->where('status', true)
            ->firstOrFail();

        $service = Service::with(['images', 'faqs', 'beforeAfters', 'serviceArea'])
            ->where('slug', $slug)
            ->where('status', true)
            ->where(fn ($q) => $q->where('service_area_id', $serviceArea->id)
                                 ->orWhereNull('service_area_id'))
            ->orderByRaw('service_area_id IS NULL') // area-specific wins if slugs collide
            ->firstOrFail();

        return $this->renderServiceDetail($service, $serviceArea);
    }


    private function renderServiceDetail(Service $service, Servicearea $serviceArea)
    {
        $settings = Setting::pluck('value', 'key');

        $relatedServices = Service::with('images')
            ->where('status', true)
            ->where('id', '!=', $service->id)
            ->where(fn ($q) => $q->whereNull('service_area_id')
                                 ->orWhere('service_area_id', $serviceArea->id))
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        // Sidebar "Our Services": every service in this area plus global ones,
        // with "More" always last.
        $sidebarServices = Service::where('status', true)
            ->where(fn ($q) => $q->whereNull('service_area_id')
                                 ->orWhere('service_area_id', $serviceArea->id))
            ->orderByRaw("slug = 'more'")
            ->orderBy('sort_order')
            ->get(['id', 'title', 'slug', 'icon', 'service_area_id', 'sort_order'])
            // If a global and an area-specific service share a title, keep the area one.
            ->sortBy(fn ($s) => $s->service_area_id ? 0 : 1)
            ->unique(fn ($s) => \Illuminate\Support\Str::lower(trim($s->title)))
            ->sortBy(fn ($s) => [$s->slug === 'more' ? 1 : 0, $s->sort_order])
            ->values();

        return view('frontend.servicedetail', compact(
            'service',
            'serviceArea',
            'settings',
            'relatedServices',
            'sidebarServices'
        ));
    }

    public function gallery($category = null)
    {
        $banner = Banner::where('page', 'gallery')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->first();
    
        $categories = GalleryCategory::where('status', 1)
            ->orderBy('id')
            ->get();
    
        // Load all gallery images
        $images = GalleryImage::with('category')
            ->whereHas('category', function ($q) {
                $q->where('status', 1);
            })
            ->get();
    
        return view('frontend.gallery', compact(
            'categories',
            'images',
            'banner',
            'category'
        ));
    }

    public function blog()
    {
        $banner = Banner::where('page', 'blog')->where('status', 1)->orderBy('sort_order')->first();
        
        $blogs = Blog::where('status', 1)
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now())
                        ->latest('published_at')
                        ->paginate(6); 
        
        return view('frontend.blog', compact('blogs', 'banner'));
    }
    
    public function blog_detail($slug)
    {
        // $banner = Banner::where('page', 'blogdetail')->where('status', 1)->orderBy('sort_order')->first();
        
        // Get current blog
        $blog = Blog::where('slug', $slug)
            ->where('status', 1)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();
    
    
        // Get related blogs from same category
        $relatedBlogs = Blog::where('status', 1)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(5)
            ->get();
    
    
        return view('frontend.blogdetail', compact(
            'blog',
            'relatedBlogs'
        ));
    }

    public function faq()
    {
        $banner = Banner::where('page', 'faq')->where('status', 1)->orderBy('sort_order')->first();
        
        $servicess = Service::with([
            'images',
            'faqs',
            'beforeAfters',
            'serviceArea'
        ])
        ->where('status', true)
        ->get();
        
        return view('frontend.faq', compact('servicess', 'banner'));
    }

    public function contact()
    {
        $contact = Banner::where('page', 'contact')->where('status', 1)->orderBy('sort_order')->first();
        
        return view('frontend.contact', compact('contact'));
    }
}
