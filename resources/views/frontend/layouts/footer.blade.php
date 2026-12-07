<!-- ================= CTA BANNER ================= -->
<section class="cta-banner">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2>For All of Your Canvas Needs</h2>
                <p>Call us today on <a href="tel:0895357000">9535 7000</a> or complete our Online Form.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="https://book.servicem8.com/request_booking?uuid=a10052f8-b114-46b8-9791-2082883a9d0b" target="_blank" rel="noopener" class="btn-light-main"><i class="fa-solid fa-file-pen"></i> Online Quote</a>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-logo">
                        <img src="{{ asset('images/logo/'.$siteSetting->footer_logo) }}" alt="Mandurah Canvas">
                    </div>
                    {!! $siteSetting->footer_content !!}
                    <ul class="footer-social">
                        <li><a href="{{ $siteSetting->facebook_url }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="{{ $siteSetting->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <h4>Menu</h4>
                    <ul class="footer-links">

                        @foreach($footerNavigationItems as $menu)
                    
                            @php
                                $url = '#';
                    
                                if ($menu->route_name && Route::has($menu->route_name)) {
                    
                                    $route = app('router')->getRoutes()->getByName($menu->route_name);
                    
                                    if ($route && empty($route->parameterNames())) {
                                        $url = route($menu->route_name);
                                    } elseif ($menu->url) {
                                        $url = url($menu->url);
                                    }
                    
                                } elseif ($menu->url) {
                                    $url = url($menu->url);
                                }
                            @endphp
                    
                            <li>
                                <a href="{{ $url }}"
                                   @if($menu->open_new_tab)
                                       target="_blank" rel="noopener noreferrer"
                                   @endif>
                                    {{ $menu->title }}
                                </a>
                            </li>
                    
                        @endforeach
                    
                    </ul>
                    {{-- <ul class="footer-links">
                        <li><a href="{{ route('homepage') }}">Home</a></li>
                        <li><a href="{{ route('aboutpage') }}">About</a></li>
                        <li><a href="{{ route('servicespage') }}">Services</a></li>
                        <li><a href="{{ route('gallerypage') }}">Gallery</a></li>
                        <li><a href="{{ route('faqpage') }}">FAQ</a></li>
                        <li><a href="{{ route('blogpage') }}">Blog</a></li>
                        <li><a href="{{ route('contactpage') }}">Contact Us</a></li>
                    </ul> --}}
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                <h4>Our Services</h4>
            
                @php
                    // Main area for footer links: the first active area (Mandurah).
                    $footerArea = \App\Models\Servicearea::where('status', true)
                        ->orderBy('sort_order')
                        ->first();
            
                    $footerServices = $footerArea
                        ? \App\Models\Service::where('status', true)
                            ->where(fn ($q) => $q->where('service_area_id', $footerArea->id)
                                                 ->orWhereNull('service_area_id'))
                            ->orderBy('sort_order')
                            ->get(['id', 'title', 'slug'])
                        : collect();
                    
                   $services = \App\Models\Service::with(['serviceArea'])->where('status', true)->get();
                @endphp
            
                <ul class="footer-links">
                    @foreach($services as $service)
                        <li>
                            <a href="{{ route('gallerypage', ['category' => Str::slug($service->title)]) }}">
                                {{ $service->title }}
                            </a>
                        </li>
                    @endforeach
                    
                    {{-- @foreach($footerServices as $footerService)
                        <li>
                            <a href="{{ route('servicedetailpage', [$footerArea->slug, $footerService->slug]) }}">
                                {{ $footerService->title }}
                            </a>
                        </li>
                    @endforeach --}}
                        <!--<li><a href="patio-blinds.html">Blinds &amp; Awnings</a></li>-->
                        <!--<li><a href="caravans-and-annexes.html">Caravans &amp; Annexes</a></li>-->
                        <!--<li><a href="caravan-annexes-mandurah-dawesville.html">Mandurah, Dawesville</a></li>-->
                        <!--<li><a href="boat-and-marine-trimming.html">Boats &amp; Marine Trimming</a></li>-->
                        <!--<li><a href="camper-trailers.html">Camper Trailers</a></li>-->
                        <!--<li><a href="motor-trimming.html">Motor Trimming</a></li>-->
                        <!--<li><a href="ute-and-truck-canopies.html">Ute &amp; Truck Canopies</a></li>-->
                        <!--<li><a href="hot-rod-trimming.html">Hot Rods</a></li>-->
                        <!--<li><a href="upholstery-mandurah.html">Upholstery</a></li>-->
                        <!--<li><a href="shadesails-mandurah.html">Shadesails</a></li>-->
                        <!--<li><a href="more.html">More</a></li>-->
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4>Contact Details</h4>
                    <ul class="footer-contact">
                        <li><i class="fa-solid fa-building"></i> {{ $siteSetting->address_line_1 }} </li>
                        <li><i class="fa-solid fa-location-dot"></i> {{ $siteSetting->address_line_2 }}<br>{{ $siteSetting->city }} {{ $siteSetting->state }} {{ $siteSetting->postcode }}</li>
                        <li><i class="fa-solid fa-phone"></i> <a href="tel:{{ $siteSetting->phone }}">{{ $siteSetting->phone }}</a></li>
                        <li><i class="fa-solid fa-envelope"></i> <a href="mailto:{{ $siteSetting->email }}">Click here</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span>&copy; <span id="year">2026</span> Mandurah Canvas Industries. All rights reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="js-top">Back to top <i class="fa-solid fa-arrow-up"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Floating buttons -->
<a href="#" class="back-to-top js-top" id="backToTop" aria-label="Back to top"><i class="fa-solid fa-chevron-up"></i></a>
<a href="tel:0895357000" class="mobile-call" aria-label="Call Mandurah Canvas"><i class="fa-solid fa-phone"></i></a>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lb-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <button class="lb-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
    <figure>
        <img src="" alt="">
        <figcaption></figcaption>
    </figure>
    <button class="lb-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
</div>

<!-- Bootstrap JS Bundle -->
<script src="{{ asset('mandurahassets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/jquery.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/alertify.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/slick.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/main.js') }}"></script>

<script>
    /* ---------- Sticky header shadow + back to top ---------- */
    var $sticky = $("#siteHeader");
    var $backToTop = $("#backToTop");
    var isScrolled = false;
    var ticking = false;
    
    function onScroll() {
      var y = $(window).scrollTop();
    
      // দুটো threshold: 40px logo shrink হলেও class flip-flop করবে না
      if (!isScrolled && y > 150) {
        isScrolled = true;
        $sticky.addClass("scrolled");
      } else if (isScrolled && y < 20) {
        isScrolled = false;
        $sticky.removeClass("scrolled");
      }
    
      $backToTop.toggleClass("show", y > 500);
      ticking = false;
    }
    
    $(window).on("scroll", function () {
      if (!ticking) {
        window.requestAnimationFrame(onScroll);
        ticking = true;
      }
    });
    onScroll();
</script>