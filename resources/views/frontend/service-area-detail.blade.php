@extends('frontend.layouts.main')

@section('title', $area->meta_title ?? $area->title)

@section('content')

@php
    $folder    = Str::slug($area->title);
    $sanitizer = app(\App\Services\HtmlSanitizer::class);
    $fallback  = asset('mandurahassets/img/mandurah-canvas-image-1.png');
@endphp

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner" style="background-image:url('{{ $area->banner_image ? asset('images/' . $folder . '/' . $area->banner_image) : $fallback }}')">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="page-banner-content">
                    <ul class="breadcrumb-list">
                        <li><a href="{{ url('/') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                        <li><a href="{{ route('servicespage') }}">Services</a></li>
                        <li><span>{{ $area->title }}</span></li>
                    </ul>

                    <h1>{{ $area->title }}</h1>

                    @if($area->banner_subtitle)
                        <p>{{ $area->banner_subtitle }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>
</section>

<!-- ================= AREA INTRO ================= -->
@if($area->heading || $area->description || $area->area_image)
<section class="section-pad pb-0">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="{{ $area->area_image ? 'col-lg-6' : 'col-12' }}">
                @if($area->heading)
                    <h2>{{ $area->heading }}</h2>
                @endif

                @if($area->description)
                    {!! $sanitizer->sanitize($area->description) !!}
                @endif
            </div>

            @if($area->area_image)
                <div class="col-lg-6">
                    <img src="{{ asset('images/' . $folder . '/' . $area->area_image) }}"
                         alt="{{ $area->title }}"
                         class="img-fluid rounded"
                         loading="lazy">
                </div>
            @endif
        </div>
    </div>
</section>
@endif

<!-- ================= SERVICES IN THIS AREA ================= -->
<section class="services section-pad">
    <div class="container">
        <div class="row g-4">

            @forelse($services as $service)
                @php
                    $serviceFolder = Str::slug($service->title);
                    $serviceUrl    = url('services/' . $area->slug . '/' . $service->slug);
                    $serviceImage  = $service->banner_image
                        ? asset('images/' . $serviceFolder . '/' . $service->banner_image)
                        : $fallback;
                    $excerpt = \Illuminate\Support\Str::limit(
                        trim(strip_tags($sanitizer->sanitize($service->description ?? ''))),
                        120,
                        '...'
                    );
                @endphp

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-img">
                            <img src="{{ $serviceImage }}"
                                 alt="{{ $service->title }}"
                                 loading="lazy">
                            <span class="service-icon">
                                <i class="{{ $service->icon ?: 'fa-solid fa-layer-group' }}"></i>
                            </span>
                        </div>
                        <div class="service-body">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $excerpt ?: 'No description available.' }}</p>
                            <a href="{{ $serviceUrl }}" class="read-more stretched-link">
                                Learn More <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">No services listed in this area yet.</p>
                </div>
            @endforelse

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('servicespage') }}" class="btn-outline">
                <i class="fa-solid fa-arrow-left"></i> All Service Areas
            </a>
        </div>
    </div>
</section>

@endsection

@section('script')

@endsection