@extends('frontend.layouts.main')

@section('content')

@php
    $sanitizer = app(\App\Services\HtmlSanitizer::class);
@endphp

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner" style="background-image:url('{{ $banner?->image ? asset('images/banners/' . $banner->image) : asset('mandurahassets/img/mandurah-canvas-image-1.png') }}')">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="page-banner-content">
                    <ul class="breadcrumb-list">
                        <li><a href="{{ url('/') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                        <li><span>{{ $banner?->title ?: 'Services' }}</span></li>
                    </ul>

                    <h1>{{ $banner?->title ?: 'Services' }}</h1>

                    @if($banner)
                        @if($banner->description)
                            {!! $sanitizer->sanitize(html_entity_decode($banner->description)) !!}
                        @endif

                        @if($banner->button_text_one || $banner->button_text_two)
                            <div class="banner-btns">
                                @if($banner->button_text_one && $banner->button_url_one)
                                    <a href="{{ $banner->button_url_one }}" target="_blank" rel="noopener" class="btn-main">
                                        {{ $banner->button_text_one }}
                                    </a>
                                @endif

                                @if($banner->button_text_two && $banner->button_url_two)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $banner->button_url_two) }}" class="btn-outline">
                                        <i class="fa-solid fa-phone"></i> {{ $banner->button_text_two }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>
</section>

<!-- ================= SERVICE AREAS ================= -->
<section class="services section-pad">
    <div class="container">
        <div class="row g-4">

            @forelse($serviceareas as $area)
                @php
                    $areaImage = $area->area_image ?: $area->banner_image;
                    $areaUrl   = url('services/' . $area->slug);
                    $excerpt   = \Illuminate\Support\Str::limit(
                        trim(strip_tags($sanitizer->sanitize($area->description ?? ''))),
                        120,
                        '...'
                    );
                @endphp

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="{{ $areaImage ? asset('images/' . Str::slug($area->title) . '/' . $areaImage) : asset('mandurahassets/img/mandurah-canvas-image-1.png') }}"
                                 alt="{{ $area->title }}"
                                 loading="lazy">
                            <span class="service-icon"><i class="fa-solid fa-layer-group"></i></span>
                        </div>
                        <div class="service-body">
                            <h3>{{ $area->title }}</h3>
                            {{-- <p>
                                {{ $excerpt ?: $area->services_count . ' ' . Str::plural('service', $area->services_count) }}
                            </p> --}}
                            <a href="{{ $areaUrl }}" class="read-more stretched-link">
                                View Services <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">No service areas available yet.</p>
                </div>
            @endforelse

        </div>

        <div class="more-box">
            <div>
                <h3>Need Something Different?</h3>
                <p>Custom design and manufacture are a specialty and no job is too hard. Whatever you need, call Mandurah Canvas, explain your thoughts and requirements and let us create a solution.</p>
            </div>

            @php
                $moreUrl = route('contactpage');

                if ($more) {
                    $moreUrl = $more->serviceArea
                        ? url('services/' . $more->serviceArea->slug . '/' . $more->slug)
                        : ($serviceareas->first()
                            ? url('services/' . $serviceareas->first()->slug . '/' . $more->slug)
                            : route('contactpage'));
                }
            @endphp

            <a href="{{ $moreUrl }}" class="btn-main">Learn More</a>
        </div>
    </div>
</section>

@endsection

@section('script')

@endsection