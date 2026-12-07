@extends('frontend.layouts.main')

@section('content')

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner" style="background-image:url('{{ $banner ? asset('images/banners/'.$banner->image) : asset('mandurahassets/img/mandurah-canvas-image-1.png') }}')">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="page-banner-content">
                    <ul class="breadcrumb-list">
                        <li><a href="{{ url('/') }}"><i class="fa-solid fa-house"></i> Home</a></li>

                        <li><span>{{ html_entity_decode($banner->title) }}</span></li>
                    </ul>
                    {!! html_entity_decode($banner->description) !!}
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>
</section>

<section class="service-detail section-pad">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="service-content">
                    <div class="service-text">
                        <p>At Mandurah Canvas, we specialise in high‑quality marine trimmers, custom canopies, and annexes for locals in Mandurah, Dawesville, and across the Peel region. Below are the most common questions we receive from boat owners, caravanners, and motor restorers. Contact us now on <a href="tel:0895357000">(08) 9535 7000</a> to discuss your custom boat, vehicle, or caravan project.</p>
                    </div>
                    <h2>Frequently Asked Questions About Marine Trimmers in Mandurah, WA</h2>
                    
                    <div class="accordion" id="faqPage">

                        @foreach(
                            \App\Models\Faq::where('status', 1)
                                ->orderBy('sort_order')
                                ->orderBy('id')
                                ->get() as $index => $faq
                        )
                    
                            <div class="accordion-item">
                    
                                <h3 class="accordion-header">
                    
                                    <button
                                        class="accordion-button {{ $index != 0 ? 'collapsed' : '' }}"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faqPage-{{ $faq->id }}"
                                        aria-expanded="{{ $index == 0 ? 'true' : 'false' }}">
                    
                                        {!! html_entity_decode($faq->question) !!}
                    
                                    </button>
                    
                                </h3>
                    
                                <div
                                    id="faqPage-{{ $faq->id }}"
                                    class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                    data-bs-parent="#faqPage">
                    
                                    <div class="accordion-body">
                    
                                        {!! html_entity_decode($faq->answer) !!}
                    
                                    </div>
                    
                                </div>
                    
                            </div>
                    
                        @endforeach
                    
                    </div>

                    <div class="service-text">
                        <h2>Why Mandurah Canvas Leads Among Marine Trimmers in WA</h2>
                        <p>As dedicated marine trimmers, we build every product to withstand salt, sand, and UV exposure. Our workshop in Mandurah services boats from Falcon to Dawesville and beyond. Whether you need a full cockpit enclosure, and UV‑stabilised acrylic canvas.</p>
                        <p>For boat canopies, we design each frame and cover to your deck layout, ensuring easy access to rod holders, cleats, and outboards. No one‑size‑fits‑all solutions here. We also offer caravan annexes that fold compactly and deploy in minutes, perfect for road trips to Esperance or the Kimberley. Our caravan awnings come with anti‑flap kits.</p>
                        <p>Additionally, our team includes experienced motor trimmers specializing in classic car upholstery, ute canopy linings, and vintage boat seat restorations. Every stitch is done in-house, so quality never leaves our control. We also repair torn vinyl, replace worn zippers, and re-foam marine cushions.</p>
                        <h2>Ready to Upgrade Your Boat, Caravan, or Vehicle?</h2>
                        <p><a href="https://book.servicem8.com/request_booking?uuid=a10052f8-b114-46b8-9791-2082883a9d0b" target="_blank" rel="noopener">Contact us now</a> for a free on‑site measure and quote. We proudly serve Mandurah, Dawesville, Halls Head, Erskine, and all surrounding suburbs. From custom boat canopies to full caravan annexes, we make your gear stronger, smarter, and better looking.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <aside class="sidebar">
                    <div class="sidebar-widget contact-widget">
                        <h3 class="widget-title">Contact Details:</h3>
                        <ul class="contact-details">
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
                    
                    @if($siteSetting?->phone)
                    <div class="sidebar-widget call-widget">

                        <span class="call-widget-icon">

                            <i class="fa-solid fa-headset"></i>

                        </span>

                        <h3>For All of Your Canvas Needs</h3>

                        <p>
                            Call us today on {{ $siteSetting->phone }} or complete our Online Form.
                        </p>

                        <a href="tel:{{ $siteSetting->phone ?? '' }}"
                           class="call-widget-phone">

                            {{ $siteSetting->phone ?? '' }}

                        </a>

                        <a href="{{ $settings['quote_url'] ?? '#' }}"
                           target="_blank"
                           rel="noopener"
                           class="btn-main w-100">

                            Online Quote

                        </a>

                    </div>
                    @endif
                    
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Our Services</h3>
                        <ul class="service-list">
                            @foreach($servicess as $services)

                                <li>

                                    <a href="{{ route('gallerypage', ['category' => Str::slug($services->title)]) }}"
                                       class="">

                                        {{ $services->title }}

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>

                                </li>

                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')



@endsection