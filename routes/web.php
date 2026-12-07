<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AboutFeatureController;
use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ServiceFaqController;
use App\Http\Controllers\Admin\ServiceImageController;
use App\Http\Controllers\Admin\ServiceBeforeAfterController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SiteSettingController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [FrontController::class, 'index'])->name('homepage');
Route::get('/about-us', [FrontController::class, 'about'])->name('aboutpage');
Route::get('/services', [FrontController::class, 'services'])->name('servicespage');
Route::get('/services/{area}', [FrontController::class, 'service_area_detail'])->name('serviceareadetailpage');
Route::get('/services/{area}/{slug}', [FrontController::class, 'service_detail'])->name('servicedetailpage');
// Route::get('/services/{slug}', [FrontController::class, 'service_detail'])->name('servicedetailpage');
Route::get('/gallery/{category?}', [FrontController::class, 'gallery'])->name('gallerypage');
Route::get('/blog', [FrontController::class, 'blog'])->name('blogpage');
Route::get('/blog/{slug}', [FrontController::class, 'blog_detail'])->name('blogdetailpage');
Route::get('/faq', [FrontController::class, 'faq'])->name('faqpage');
Route::get('/contact-us', [FrontController::class, 'contact'])->name('contactpage');

Route::get('/register', [AuthController::class, 'showRegister'])->name('show.register');
Route::post('/register-store', [AuthController::class, 'storeRegister'])->name('store.register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('show.login');
Route::post('/login-handle', [AuthController::class, 'handleLogin'])->name('handle.login');

Route::middleware(['auth'])->group(function () {

    // Route::get('/dashboard', [TicketController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/tickets', [TicketController::class, 'index'])->name('ticket.index');
    Route::get('/ticket-create', [TicketController::class, 'create'])->name('ticket.create');
    Route::post('/ticket-store', [TicketController::class, 'store'])->name('ticket.store');
    Route::get('/ticket-edit/{id}', [TicketController::class, 'edit'])->name('ticket.edit');
    Route::put('/ticket-update/{id}', [TicketController::class, 'update'])->name('ticket.update');
    Route::delete('/ticket-delete/{id}', [TicketController::class, 'delete'])->name('ticket.delete');

    // Admin Only Routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {

        Route::get('/permissions', [RolePermissionController::class, 'index'])->name('roles.index');
        Route::put('/permissions/{role}', [RolePermissionController::class, 'update'])->name('roles.update');
        Route::put('/role-update/{id}', [RolePermissionController::class, 'editRole'])->name('role.edit');
        Route::delete('/permissions/{role}', [RolePermissionController::class, 'destroy'])->name('roles.destroy');

        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::get('/user-create', [UserController::class, 'create'])->name('user.create');
        Route::post('/user-store', [UserController::class, 'store'])->name('user.store');
        Route::get('/user-edit/{id}', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/user-update/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user-delete/{id}', [UserController::class, 'delete'])->name('user.delete');


        Route::get('/banners', [BannerController::class, 'index'])->name('banner.index');
        Route::get('/banners-create', [BannerController::class, 'create'])->name('banner.create');
        Route::post('/banners-store', [BannerController::class, 'store'])->name('banner.store');
        Route::get('/banners-edit/{id}', [BannerController::class, 'edit'])->name('banner.edit');
        Route::put('/banners-update/{id}', [BannerController::class, 'update'])->name('banner.update');
        Route::delete('/banners-delete/{id}', [BannerController::class, 'delete'])->name('banner.delete');

        Route::get('/features', [HomeController::class, 'feature_index'])->name('feature.index');
        Route::get('/features-create', [HomeController::class, 'feature_create'])->name('feature.create');
        Route::post('/features-store', [HomeController::class, 'feature_store'])->name('feature.store');
        Route::get('/features-edit/{id}', [HomeController::class, 'feature_edit'])->name('feature.edit');
        Route::put('/features-update/{id}', [HomeController::class, 'feature_update'])->name('feature.update');
        Route::delete('/features-delete/{id}', [HomeController::class, 'feature_delete'])->name('feature.delete');

        Route::get('/homewelcome', [HomeController::class, 'homewelcome_index'])->name('homewelcome.index');
        Route::get('/homewelcome-create', [HomeController::class, 'homewelcome_create'])->name('homewelcome.create');
        Route::post('/homewelcome-store', [HomeController::class, 'homewelcome_store'])->name('homewelcome.store');
        Route::get('/homewelcome-edit/{id}', [HomeController::class, 'homewelcome_edit'])->name('homewelcome.edit');
        Route::put('/homewelcome-update/{id}', [HomeController::class, 'homewelcome_update'])->name('homewelcome.update');
        Route::delete('/homewelcome-delete/{id}', [HomeController::class, 'homewelcome_delete'])->name('homewelcome.delete');

        Route::get('/homecustdsgn', [HomeController::class, 'homecustdsgn_index'])->name('homecustdsgn.index');
        Route::get('/homecustdsgn-create', [HomeController::class, 'homecustdsgn_create'])->name('homecustdsgn.create');
        Route::post('/homecustdsgn-store', [HomeController::class, 'homecustdsgn_store'])->name('homecustdsgn.store');
        Route::get('/homecustdsgn-edit/{id}', [HomeController::class, 'homecustdsgn_edit'])->name('homecustdsgn.edit');
        Route::put('/homecustdsgn-update/{id}', [HomeController::class, 'homecustdsgn_update'])->name('homecustdsgn.update');
        Route::delete('/homecustdsgn-delete/{id}', [HomeController::class, 'homecustdsgn_delete'])->name('homecustdsgn.delete');

        Route::get('/whychoose', [HomeController::class, 'whychoose_index'])->name('whychoose.index');
        Route::get('/whychoose-create', [HomeController::class, 'whychoose_create'])->name('whychoose.create');
        Route::post('/whychoose-store', [HomeController::class, 'whychoose_store'])->name('whychoose.store');
        Route::get('/whychoose-edit/{id}', [HomeController::class, 'whychoose_edit'])->name('whychoose.edit');
        Route::put('/whychoose-update/{id}', [HomeController::class, 'whychoose_update'])->name('whychoose.update');
        Route::delete('/whychoose-delete/{id}', [HomeController::class, 'whychoose_delete'])->name('whychoose.delete');

        Route::resource('service-areas', AdminServiceController::class)->names('service.area');
        Route::resource('services', AdminServiceController::class)->names('services');

        // Service FAQs
        Route::post('services/{service}/faqs', [ServiceFaqController::class, 'store'])->name('faqs.store');
        Route::put('service-faqs/{faq}', [ServiceFaqController::class, 'update'])->name('faqs.update');
        Route::delete('service-faqs/{faq}', [ServiceFaqController::class, 'destroy'])->name('faqs.destroy');
        
        // Before & After
        Route::post('services/{service}/before-after', [ServiceBeforeAfterController::class, 'store'])->name('before-after.store');
        Route::delete('before-after/{beforeAfter}', [ServiceBeforeAfterController::class, 'destroy'])->name('before-after.destroy');
        
        // Gallery images
        Route::delete('service-images/{image}', [ServiceImageController::class, 'destroy'])->name('images.destroy');


        // Website settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');

        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Gallery 
        Route::resource('gallery-categories', GalleryCategoryController::class);

        Route::patch('gallery-categories/{gallery_category}/status', [GalleryCategoryController::class, 'toggleStatus'])->name('gallery-categories.status');

        Route::resource('gallery-images', GalleryImageController::class);

        Route::post('gallery-images/upload-multiple', [GalleryImageController::class, 'uploadMultiple'])->name('gallery-images.uploadMultiple');

        Route::patch('gallery-images/{gallery_image}/status', [GalleryImageController::class, 'toggleStatus'])->name('gallery-images.status');

        Route::post('gallery-images/sort', [GalleryImageController::class, 'sort'])->name('gallery-images.sort');

        // About Page
        Route::get('/about-us', [AboutController::class, 'index'])->name('about.index');

        Route::put('/about-us', [AboutController::class, 'update'])->name('about.update');

        Route::get('/about-features', [AboutFeatureController::class, 'index'])->name('about-features.index');

        Route::post('/about-features', [AboutFeatureController::class, 'store'])->name('about-features.store');

        Route::put('/about-features/{about_feature}', [AboutFeatureController::class, 'update'])->name('about-features.update');

        Route::delete('/about-features/{about_feature}', [AboutFeatureController::class, 'destroy'])->name('about-features.destroy');

        // Site Settings
        Route::get('/site-settings', [SiteSettingController::class, 'edit'])->name('site-settings.edit');

        Route::put('/site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');


        Route::resource('/pages', PageController::class)->except(['show']);

        Route::resource('/navigations', NavigationController::class)->except(['show']);
        
        Route::resource('/faqs', FaqController::class)
                ->except(['show'])
                ->names([
                    'index' => 'admin.faqs.index',
                    'create' => 'admin.faqs.create',
                    'store' => 'admin.faqs.store',
                    'edit' => 'admin.faqs.edit',
                    'update' => 'admin.faqs.update',
                    'destroy' => 'admin.faqs.destroy',
                ]);
                
        Route::resource('/blogs', BlogController::class)->except(['show']);
    });

    // Driver Only Routes
    Route::middleware(['role:driver'])->prefix('driver')->group(function () {
        Route::get('/dashboard', function () {
            return view('driver.dashboard');
        })->name('driver.dashboard');
    });

    // Customer Only Routes
    Route::middleware(['role:customer'])->prefix('customer')->group(function () {

        // Add more customer routes here...
    });


    // For Logout
    Route::get('/logout', function () {
        Auth::logout();
        return redirect()->route('show.login')->with('success', 'You have been logged out successfully.');
    })->name('logout');
});
