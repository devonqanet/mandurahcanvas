@extends('frontend.layouts.main')

@section('content')

<!-- ================= HERO SLIDER ================= -->
<section class="hero" id="home">
    <div class="hero-slider">
        @if($banners)
        @foreach($banners as $banner)
        @php
            $bannerImage = asset('images/banners/' . $banner->image);
        @endphp
        <div class="hero-slide" style="background-image: url('{{ $bannerImage }}')">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-xl-7">
                        <div class="hero-content">
                            <span class="hero-tag">{{ html_entity_decode($banner->title) }}</span>
                            {!! html_entity_decode($banner->description) !!}
                            <div class="hero-btns">
                                <a href="{{ $banner->button_url_one }}" target="_blank" rel="noopener" class="btn-main">{{ $banner->button_text_one }}</a>
                                <a href="{{ $banner->button_url_two }}" class="btn-outline"><i class="fa-solid fa-phone"></i> {{ $banner->button_text_two }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        <!-- <div class="hero-slide" style="background-image:url('img/Caravans-and-Annexes-Image-4.jpg')">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-xl-7">
                        <div class="hero-content">
                            <span class="hero-tag">Caravans &amp; Annexes</span>
                            <h2>Outstanding Caravan Annexes</h2>
                            <p>Mandurah Canvas is renowned around our great state and country for our outstanding Caravan Annexes.</p>
                            <div class="hero-btns">
                                <a href="caravans-and-annexes.html" class="btn-main">Learn More</a>
                                <a href="https://book.servicem8.com/request_booking?uuid=a10052f8-b114-46b8-9791-2082883a9d0b" target="_blank" rel="noopener" class="btn-outline">Online Quote</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-slide" style="background-image:url('img/work/Boats-and-Marine-Trimming-Image-2.jpg')">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-xl-7">
                        <div class="hero-content">
                            <span class="hero-tag">Boats &amp; Marine</span>
                            <h2>Your Marine Trimmer of Choice</h2>
                            <p>Do you own a boat? If so, then Mandurah Canvas are your marine trimmer of choice.</p>
                            <div class="hero-btns">
                                <a href="boat-and-marine-trimming.html" class="btn-main">Learn More</a>
                                <a href="https://book.servicem8.com/request_booking?uuid=a10052f8-b114-46b8-9791-2082883a9d0b" target="_blank" rel="noopener" class="btn-outline">Online Quote</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-slide" style="background-image:url('img/Blinds-and-Awnings-image-1.jpg')">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-xl-7">
                        <div class="hero-content">
                            <span class="hero-tag">Blinds &amp; Awnings</span>
                            <h2>Patio Blinds &amp; Window Awnings</h2>
                            <p>Mandurah Canvas can manufacture a patio blind or window awning to meet your specific requirements.</p>
                            <div class="hero-btns">
                                <a href="patio-blinds.html" class="btn-main">Learn More</a>
                                <a href="https://book.servicem8.com/request_booking?uuid=a10052f8-b114-46b8-9791-2082883a9d0b" target="_blank" rel="noopener" class="btn-outline">Online Quote</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        @endif
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>
</section>

<!-- ================= FEATURE STRIP ================= -->
<section class="feature-strip">
    <div class="container">
        <div class="row g-4">
            @if($features)
            @foreach($features as $feature)
            <div class="col-lg-3 col-sm-6">
                <div class="feature-box">
                    <div class="feature-icon"><i class="{{ $feature->icon }}"></i></div>
                    <div>
                        <h3>{{ html_entity_decode($feature->title) }}</h3>
                        {!! html_entity_decode($feature->description) !!}
                    </div>
                </div>
            </div>
            @endforeach
            @endif
            <!-- <div class="col-lg-3 col-sm-6">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fa-solid fa-ruler-combined"></i></div>
                    <div>
                        <h3>Free Measure &amp; Quote</h3>
                        <p>Mandurah location only – 15km from office</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fa-solid fa-layer-group"></i></div>
                    <div>
                        <h3>Huge Range</h3>
                        <p>Of products and materials</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fa-solid fa-medal"></i></div>
                    <div>
                        <h3>Best Quality</h3>
                        <p>For the best possible price</p>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- ================= WELCOME ================= -->
<section class="about section-pad" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-media">
                    <img src="{{ asset('images/homewelcomes').'/'.$homewelcome->image }}" alt="Mandurah Canvas" class="about-img">
                    <div class="about-badge">
                        {!! $homewelcome->imagecontent !!}
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                {!! $homewelcome->maincontent !!}
                <div class="about-cta">
                    <a href="{{ $homewelcome->button_url_one }}" target="_blank" rel="noopener" class="btn-main">{{ $homewelcome->button_text_one }}</a>
                    <a href="tel:{{ $homewelcome->button_text_two }}" class="call-inline">
                        <span class="call-icon"><i class="fa-solid fa-phone-volume"></i></span>
                        <span>
                            <small>{{ $homewelcome->button_text_two }}</small>
                            <strong>{{ $homewelcome->button_url_two }}</strong>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ================= NO JOB IS TOO HARD ================= -->
<section class="no-job section-pad">
    <div class="container">
        <div class="row align-items-center g-5 flex-lg-row-reverse">
            <div class="col-lg-6">
                <div class="img-stack">
                    <img src="{{ asset('images/homecustdesign').'/'.$homecustdsgn->mainimage }}" alt="Custom PVC machine cover made by Mandurah Canvas" class="img-main" loading="lazy">
                    <img src="{{ asset('images/homecustdesign').'/'.$homecustdsgn->smallimage }}" alt="Custom grey PVC cover against a brick wall" class="img-small" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6">
                {!! html_entity_decode($homecustdsgn->content) !!}
                <a href="{{ $homecustdsgn->button_url }}" class="local-link"><i class="fa-solid fa-wand-magic-sparkles"></i> {{ $homecustdsgn->button_text }} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ================= WHY LOCALS CHOOSE US ================= -->
<section class="why-locals section-pad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @php
                    $whychs = \App\Models\Whychooseus::where('status', 1)->first();
                @endphp
                <div class="section-title">
                    <span class="sub-title">{{ $whychs->title }}</span>
                    {!! html_entity_decode($whychs->subtitle) !!}
                </div>
            </div>
        </div>
        <div class="row g-4">
            @if($whychooseus)
            @foreach($whychooseus as $whychoose)
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <span class="why-icon"><i class="{{ $whychoose->icon }}"></i></span>
                    {!! html_entity_decode($whychoose->content) !!}
                </div>
            </div>
            @endforeach
            @endif
            <!-- <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-sun"></i></span>
                    <h3>Built for WA Conditions</h3>
                    <p>Marine-grade, UV-resistant materials and UV-stabilised thread made to handle salt, sand and harsh Australian sun.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-ruler-combined"></i></span>
                    <h3>Made to Measure</h3>
                    <p>Every frame and cover is designed to your exact layout – no flapping gaps, weak stress points or off-the-shelf compromises.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-location-dot"></i></span>
                    <h3>We Come to You</h3>
                    <p>Free on-site measure and quote locally, and for permanently moored boats we can travel to the vessel.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                    <h3>Repairs Too</h3>
                    <p>We repair torn vinyl, replace worn zippers, re-foam marine cushions and resew tonneau covers.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-award"></i></span>
                    <h3>Award-Winning Team</h3>
                    <p>Finalist in the 2015 Alcoa Peel Business Excellence Awards, with award-winning motor trimmers on staff.</p>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="services section-pad" id="services">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title">
                    <span class="sub-title">What We Do</span>
                    <h2>Our Services</h2>
                </div>
            </div>
        </div>
        <div class="row g-4">
            @if($services)
            @foreach($services as $service)
            <div class="col-lg-4 col-md-8">
                <div class="service-card">
                    <div class="service-img">
                        <img src="{{ asset('images/' . Str::slug($service->title).'/'.$service->banner_image) }}" alt="{{ $service->title }}" loading="lazy">
                        <span class="service-icon"><i class="{{ $service->icon }}"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>{{ $service->title }}</h3>
                        <p>
                            {!! \Illuminate\Support\Str::limit(
                                strip_tags(app(\App\Services\HtmlSanitizer::class)->sanitize($service->description)),
                                120,
                                '...'
                            ) ?: 'No description available.' !!}
                        </p>
                        <a href="{{ route('gallerypage', ['category' => Str::slug($service->title)]) }}" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
            <!-- <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Caravans-and-Annexes-Image-4.jpg" alt="Caravans and Annexes" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-caravan"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Caravans and Annexes</h3>
                        <p>Mandurah Canvas is renowned around our great state and country for our outstanding Caravan Annexes.</p>
                        <a href="caravans-and-annexes.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Boats-and-Marine-Trimming-Image-8.jpg" alt="Boats and Marine" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-sailboat"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Boats and Marine</h3>
                        <p>Do you own a boat? If so, then Mandurah Canvas are your marine trimmer of choice.</p>
                        <a href="boat-and-marine-trimming.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Camper-Trailers-Image-4.jpg" alt="Camper Trailers" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-campground"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Camper Trailers</h3>
                        <p>Mandurah Canvas can custom make you a camper trailer from your own design or our friendly staff can assist with the design phase.</p>
                        <a href="camper-trailers.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Motor-Trimming-Image-16.jpg" alt="Motor Trimming" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-car"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Motor Trimming</h3>
                        <p>Mandurah Canvas has qualified Motor Trimmers that can transform the look of your cars’ interior.</p>
                        <a href="motor-trimming.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Ute-and-Truck-Canopies-Image-8.jpg" alt="Ute and Truck Canopies" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-truck-pickup"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Ute and Truck Canopies</h3>
                        <p>Mandurah Canvas can custom make a Ute or Truck Canopy manufactured from either canvas or PVC material.</p>
                        <a href="ute-and-truck-canopies.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Hot-Rods-Image-0.jpg" alt="Hot Rod Trimming" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-gauge-high"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Hot Rod Trimming</h3>
                        <p>At Mandurah Canvas we can custom design the interior of your Hot Rod or Streetcar.</p>
                        <a href="hot-rod-trimming.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-img">
                        <img src="img/Shadesails-Image-5.jpg" alt="Shadesails" loading="lazy">
                        <span class="service-icon"><i class="fa-solid fa-umbrella-beach"></i></span>
                    </div>
                    <div class="service-body">
                        <h3>Shadesails</h3>
                        <p>Mandurah Canvas can solve your heat and shade problems with a custom made shade sail.</p>
                        <a href="shadesails-mandurah.html" class="read-more stretched-link">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- ================= GALLERY ================= -->
<section class="gallery section-pad" id="gallery">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title">
                    <span class="sub-title">Our Work</span>
                    <h2>It’s All in the Small Details</h2>
                    <p>Browse the types and caliber of work performed by Mandurah Canvas.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="gallery-slider" data-gallery>
        @forelse($galleryImages as $gallery)

            @php
                $imagePath = asset('images/'.$gallery->category->name.' gallery'.'/'.$gallery->image);
                $categoryName = $gallery->category->name ?? 'Our Work';
                $caption = $gallery->title ?: $categoryName;
            @endphp

            <a href="{{ $imagePath }}"
               class="gallery-item"
               data-caption="{{ $caption }}">

                <img
                    src="{{ $imagePath }}"
                    alt="{{ $caption }}"
                    loading="lazy">

                <span class="gallery-overlay">

                    <i class="fa-solid fa-magnifying-glass-plus"></i>

                    <em>{{ $caption }}</em>

                </span>

            </a>

        @empty

            <div class="text-center w-100">
                <p>No gallery images available.</p>
            </div>

        @endforelse
    </div>
</section>

<!-- ================= CONTACT + AWARD ================= -->
<section class="home-contact section-pad">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-4 col-md-6">
                <div class="contact-box">
                    <h2>Contact Details:</h2>
                    <ul class="contact-details">

                        <!-- Address -->
                        @if($siteSetting?->full_address)
                            <li>
                                <i class="fa-solid fa-building"></i>

                                <span>
                                    <strong>
                                        {{ $siteSetting->company_name }}
                                    </strong>

                                    <br>

                                    {{ $siteSetting->address_line_1 }}

                                    @if($siteSetting->address_line_2)
                                        <br>{{ $siteSetting->address_line_2 }}
                                    @endif

                                    @if($siteSetting->city)
                                        <br>{{ $siteSetting->city }}
                                    @endif

                                    @if($siteSetting->state)
                                        {{ $siteSetting->state }}
                                    @endif

                                    @if($siteSetting->postcode)
                                        {{ $siteSetting->postcode }}
                                    @endif

                                    @if($siteSetting->country)
                                        <br>{{ $siteSetting->country }}
                                    @endif
                                </span>
                            </li>
                        @endif

                        <!-- Phone -->
                        @if($siteSetting?->phone)
                            <li>
                                <i class="fa-solid fa-phone"></i>

                                <span>
                                    <strong>P:</strong>

                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSetting->phone) }}">
                                        {{ $siteSetting->phone }}
                                    </a>
                                </span>
                            </li>
                        @endif

                        <!-- Email -->
                        @if($siteSetting?->email)
                            <li>
                                <i class="fa-solid fa-envelope"></i>

                                <span>
                                    <strong>E:</strong>

                                    <a href="mailto:{{ $siteSetting->email }}">
                                        Click here
                                    </a>
                                </span>
                            </li>
                        @endif

                        <!-- Website -->
                        @if($siteSetting?->website)
                            <li>
                                <i class="fa-solid fa-globe"></i>

                                <span>
                                    <strong>W:</strong>

                                    <a href="{{ $siteSetting->website }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        Click Here
                                    </a>
                                </span>
                            </li>
                        @endif

                    </ul>
                    <ul class="footer-social">

                        @if($siteSetting?->facebook_url)
                            <li>
                                <a href="{{ $siteSetting->facebook_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Facebook">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                        @endif

                        @if($siteSetting?->instagram_url)
                            <li>
                                <a href="{{ $siteSetting->instagram_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Instagram">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                        @endif

                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="award-card">
                    <img src="{{ asset('images/certificate/'.$siteSetting->certificate_image) }}" alt="2015 Alcoa Peel Business Excellence Awards Finalist">
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="map-wrap home-map">
                    @if(!empty($siteSetting?->google_map_url))

                        <div class="map-wrap map-tall">
                            <iframe
                                src="{{ trim($siteSetting->google_map_url) }}"
                                title="{{ $siteSetting->company_name ?? 'Business' }} location"
                                width="100%"
                                height="450"
                                style="border:0; min-height:450px;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen>
                            </iframe>
                        </div>

                    @else
                        <p>Map location is currently unavailable.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')



@endsection