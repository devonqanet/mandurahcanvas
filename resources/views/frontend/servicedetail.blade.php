@extends('frontend.layouts.main')

@section('title', $service->meta_title ?: $service->title)

@section('meta_description', $service->meta_description)

@php
    $folder     = Str::slug($service->title);
    $sanitizer  = app(\App\Services\HtmlSanitizer::class);
    $fallback   = asset('mandurahassets/img/mandurah-canvas-image-1.png');
    $areaUrl    = url('services/' . $serviceArea->slug);

    // Canonical: area-specific services live under their own area;
    // global services use the area the visitor is browsing.
    $canonicalArea = $service->serviceArea ?? $serviceArea;
    $canonicalUrl  = url('services/' . $canonicalArea->slug . '/' . $service->slug);

    $siteSetting = $siteSetting ?? null;
    $phone       = $siteSetting?->phone ?: ($settings['phone'] ?? null);
    $phoneHref   = $phone ? preg_replace('/[^0-9+]/', '', $phone) : null;
    $quoteUrl    = $settings['quote_url'] ?? null;
@endphp

@push('head')
    <link rel="canonical" href="{{ $canonicalUrl }}">
@endpush

@section('content')

{{-- ================= PAGE BANNER ================= --}}

<section class="page-banner"
    style="background-image:url('{{ $service->banner_image ? asset('images/' . $folder . '/' . $service->banner_image) : $fallback }}')">

    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="page-banner-content">

                    <ul class="breadcrumb-list">
                        <li>
                            <a href="{{ url('/') }}">
                                <i class="fa-solid fa-house"></i> Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('servicespage') }}">Services</a>
                        </li>
                        <li>
                            <a href="{{ $areaUrl }}">{{ $serviceArea->title }}</a>
                        </li>
                        <li>
                            <span>{{ $service->title }}</span>
                        </li>
                    </ul>

                    <h1>{{ $service->title }}</h1>

                    @if($service->banner_subtitle)
                        <p>{{ $service->banner_subtitle }}</p>
                    @endif

                    @if($quoteUrl || $phone)
                        <div class="banner-btns">
                            @if($quoteUrl)
                                <a href="{{ $quoteUrl }}" target="_blank" rel="noopener" class="btn-main">
                                    Online Quote
                                </a>
                            @endif

                            @if($phone)
                                <a href="tel:{{ $phoneHref }}" class="btn-outline">
                                    <i class="fa-solid fa-phone"></i> {{ $phone }}
                                </a>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>

</section>


{{-- ================= SERVICE DETAILS ================= --}}

<section class="service-detail section-pad">
    <div class="container">
        <div class="row g-5">

            {{-- LEFT CONTENT --}}
            <div class="col-lg-8">

                {{-- GALLERY --}}
                @if($service->show_gallery && $service->images->isNotEmpty())
                    <div class="service-gallery" data-gallery>

                        <div class="service-slider-main">
                            @foreach($service->images as $image)
                                @php
                                    $imgUrl = asset('images/' . $folder . '/' . $image->image);
                                    $imgAlt = $image->alt_text ?: $service->title;
                                @endphp
                                <div>
                                    <a href="{{ $imgUrl }}" class="gallery-item" data-caption="{{ $imgAlt }}">
                                        <img src="{{ $imgUrl }}"
                                             alt="{{ $imgAlt }}"
                                             loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        @if($service->images->count() > 1)
                            <div class="service-slider-thumbs">
                                @foreach($service->images as $image)
                                    <div>
                                        <img src="{{ asset('images/' . $folder . '/' . $image->image) }}"
                                             alt="{{ $image->alt_text ?: $service->title }}"
                                             loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                @endif

                {{-- MAIN CONTENT --}}
                <div class="service-content">

                    @if($service->heading)
                        <h2>{{ $service->heading }}</h2>
                    @endif

                    @if($service->description)
                        <div class="service-text">
                            {!! $sanitizer->sanitize($service->description) !!}
                        </div>
                    @endif

                    {{-- FAQ SECTION --}}
                    @if($service->show_faq && $service->faqs->isNotEmpty())

                        <h2 class="faq-heading">FAQs</h2>

                        <div class="accordion" id="serviceFaq">
                            @foreach($service->faqs as $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#serviceFaq-{{ $faq->id }}"
                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                aria-controls="serviceFaq-{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h3>

                                    <div id="serviceFaq-{{ $faq->id }}"
                                         class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                         data-bs-parent="#serviceFaq">
                                        <div class="accordion-body">
                                            {!! nl2br(e($faq->answer)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    @endif

                </div>
            </div>


            {{-- RIGHT SIDEBAR --}}
            <div class="col-lg-4">
                <aside class="sidebar">

                    {{-- CONTACT DETAILS --}}
                    @if($siteSetting)
                        <div class="sidebar-widget contact-widget">

                            <h3 class="widget-title">Contact Details:</h3>

                            <ul class="contact-details">

                                @if($siteSetting->full_address)
                                    <li>
                                        <i class="fa-solid fa-building"></i>
                                        <span>
                                            @if($siteSetting->company_name)
                                                <strong>{{ $siteSetting->company_name }}</strong><br>
                                            @endif

                                            {{ $siteSetting->address_line_1 }}

                                            @if($siteSetting->address_line_2)
                                                <br>{{ $siteSetting->address_line_2 }}
                                            @endif

                                            @if($siteSetting->city || $siteSetting->state || $siteSetting->postcode)
                                                <br>{{ collect([$siteSetting->city, $siteSetting->state, $siteSetting->postcode])->filter()->implode(' ') }}
                                            @endif

                                            @if($siteSetting->country)
                                                <br>{{ $siteSetting->country }}
                                            @endif
                                        </span>
                                    </li>
                                @endif

                                @if($phone)
                                    <li>
                                        <i class="fa-solid fa-phone"></i>
                                        <span>
                                            <strong>P:</strong>
                                            <a href="tel:{{ $phoneHref }}">{{ $phone }}</a>
                                        </span>
                                    </li>
                                @endif

                                @if($siteSetting->email)
                                    <li>
                                        <i class="fa-solid fa-envelope"></i>
                                        <span>
                                            <strong>E:</strong>
                                            <a href="mailto:{{ $siteSetting->email }}">Click here</a>
                                        </span>
                                    </li>
                                @endif

                            </ul>

                            @if($siteSetting->facebook_url || $siteSetting->instagram_url)
                                <ul class="footer-social">
                                    @if($siteSetting->facebook_url)
                                        <li>
                                            <a href="{{ $siteSetting->facebook_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               aria-label="Facebook">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @if($siteSetting->instagram_url)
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
                            @endif

                        </div>
                    @endif

                    {{-- CALL WIDGET --}}
                    @if($phone)
                        <div class="sidebar-widget call-widget">

                            <span class="call-widget-icon">
                                <i class="fa-solid fa-headset"></i>
                            </span>

                            <h3>For All of Your Canvas Needs</h3>

                            <p>Call us today on {{ $phone }}{{ $quoteUrl ? ' or complete our Online Form' : '' }}.</p>

                            <a href="tel:{{ $phoneHref }}" class="call-widget-phone">
                                {{ $phone }}
                            </a>

                            @if($quoteUrl)
                                <a href="{{ $quoteUrl }}" target="_blank" rel="noopener" class="btn-main w-100">
                                    Online Quote
                                </a>
                            @endif

                        </div>
                    @endif

                    {{-- OUR SERVICES --}}
                    @if($sidebarServices->isNotEmpty())
                        <div class="sidebar-widget">

                            <h3 class="widget-title">Our Services</h3>

                            <ul class="service-list">
                                @foreach($sidebarServices as $item)
                                    @php
                                        $itemIcon = $item->icon
                                            ?: ($item->slug === 'more' ? 'fa-solid fa-plus' : 'fa-solid fa-layer-group');
                                        $isCurrent = $item->id === $service->id;
                                    @endphp

                                    <li>
                                        <a href="{{ route('servicedetailpage', [$serviceArea->slug, $item->slug]) }}"
                                           class="{{ $isCurrent ? 'active' : '' }}"
                                           @if($isCurrent) aria-current="page" @endif>
                                            <i class="{{ $itemIcon }}"></i> {{ $item->title }}<i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                </aside>
            </div>

        </div>
    </div>
</section>


{{-- ================= BEFORE AFTER ================= --}}

@if($service->show_before_after && $service->beforeAfters->isNotEmpty())
<section class="before-after section-pad">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title">
                    <span class="sub-title">Before &amp; After</span>
                    <h2>See the Difference</h2>
                    <p>Compare our {{ $service->title }} projects.</p>
                </div>
            </div>
        </div>

        <div class="ba-slider">
            @foreach($service->beforeAfters as $item)
                @continue(! $item->before_image || ! $item->after_image)

                <div class="ba-slide">
                    <div class="ba-compare">

                        <img src="{{ asset('images/' . $folder . '/' . $item->after_image) }}"
                             alt="{{ $item->title ?: $service->title }} after"
                             class="ba-after"
                             loading="lazy">

                        <div class="ba-before">
                            <img src="{{ asset('images/' . $folder . '/' . $item->before_image) }}"
                                 alt="{{ $item->title ?: $service->title }} before"
                                 loading="lazy">
                        </div>

                        <span class="ba-label ba-label-before">Before</span>
                        <span class="ba-label ba-label-after">After</span>

                        <span class="ba-handle" aria-hidden="true">
                            <i class="fa-solid fa-arrows-left-right"></i>
                        </span>

                        <input type="range"
                               min="0"
                               max="100"
                               value="50"
                               class="ba-range"
                               aria-label="Compare before and after">

                    </div>

                    @if($item->title)
                        <h4 class="text-center mt-3">{{ $item->title }}</h4>
                    @endif
                </div>
            @endforeach
        </div>

    </div>
</section>
@endif


{{-- ================= RELATED SERVICES ================= --}}

@if($service->show_related && $relatedServices->isNotEmpty())
<section class="related section-pad">
    <div class="container">

        <div class="section-title">
            <span class="sub-title">Our Services</span>
            <h2>Browse Our Other Services</h2>
        </div>

        <div class="row g-4">
            @foreach($relatedServices as $related)
                @php
                    $relatedFolder = Str::slug($related->title);
                    $relatedImage  = $related->banner_image
                        ? asset('images/' . $relatedFolder . '/' . $related->banner_image)
                        : ($related->images->first()
                            ? asset('images/' . $relatedFolder . '/' . $related->images->first()->image)
                            : $fallback);
                @endphp

                <div class="col-lg-4 col-md-6">
                    <a href="{{ url('services/' . $serviceArea->slug . '/' . $related->slug) }}" class="related-card">

                        <img src="{{ $relatedImage }}"
                             alt="{{ $related->title }}"
                             loading="lazy">

                        <span class="related-body">
                            <strong>{{ $related->title }}</strong>
                            <em>
                                Learn more <i class="fa-solid fa-arrow-right"></i>
                            </em>
                        </span>

                    </a>
                </div>
            @endforeach
        </div>

    </div>
</section>
@endif

@endsection

@section('script')

@endsection