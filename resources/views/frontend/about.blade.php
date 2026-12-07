@extends('frontend.layouts.main')

{{-- @section('title', $about->meta_title ?? 'About Us | Mandurah Canvas') --}}

@section('content')

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner"
    style="background-image:url('{{ $banner ? asset('images/banners/'.$banner->image) : asset('mandurahassets/img/mandurah-canvas-image-1.png') }}')">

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

                        <li><span>About Us</span></li>
                    </ul>

                    <h1>{{ $about->banner_title }}</h1>

                    <p>{!! html_entity_decode($about->banner_description) !!}</p>

                    <div class="banner-btns">

                        <a href="{{ $about->quote_url }}"
                           target="_blank"
                           rel="noopener"
                           class="btn-main">

                            {{ $about->quote_button_text ?? 'Online Quote' }}

                        </a>

                        <a href="tel:{{ $about->phone }}"
                           class="btn-outline">

                            <i class="fa-solid fa-phone"></i>
                            {{ $about->phone_display }}

                        </a>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <svg class="hero-wave"
         viewBox="0 0 1440 120"
         preserveAspectRatio="none"
         aria-hidden="true">

        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>

    </svg>

</section>


<!-- ================= WELCOME ================= -->
<section class="about section-pad">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="about-media">

                    <img
                        src="{{ $about->welcome_image ? asset('images/aboutpage/'.$about->welcome_image) : asset('img/mandurah-canvas-image-1.png') }}"
                        alt="Mandurah Canvas"
                        class="about-img">

                    <div class="about-badge">

                        <strong>{{ $about->established_year }}</strong>

                        <span>
                            Servicing the<br>Peel Region
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="section-title text-start">

                    <span class="sub-title">
                        {{ $about->welcome_subtitle }}
                    </span>

                    <h2>{{ $about->welcome_heading }}</h2>

                </div>


                <div class="about-text">

                    @foreach($about->welcome_paragraphs ?? [] as $paragraph)

                        <p>{!! html_entity_decode($paragraph) !!}</p>

                    @endforeach

                </div>


                <div class="about-cta">

                    <a href="{{ $about->quote_url }}"
                       target="_blank"
                       rel="noopener"
                       class="btn-main">

                        {{ $about->quote_button_text ?? 'Online Quote' }}

                    </a>


                    <a href="tel:{{ $about->phone }}"
                       class="call-inline">

                        <span class="call-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </span>

                        <span>

                            <small>Call us today</small>

                            <strong>
                                {{ $about->phone_display }}
                            </strong>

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

                    <img
                        src="{{ $about->custom_image ? asset('images/aboutpage/'.$about->custom_image) : asset('img/work/Machinecover-Mandurah-Canvas.jpg') }}"
                        alt="Custom PVC machine cover made by Mandurah Canvas"
                        class="img-main"
                        loading="lazy">

                    <img
                        src="{{ $about->custom_small_image ? asset('images/aboutpage/'.$about->custom_small_image) : asset('img/work/Job-Photos-Mandurah-Canvas.jpg') }}"
                        alt="Custom grey PVC cover"
                        class="img-small"
                        loading="lazy">

                </div>

            </div>


            <div class="col-lg-6">

                <div class="section-title text-start">

                    <span class="sub-title">
                        {{ $about->custom_subtitle }}
                    </span>

                    <h2>{{ $about->custom_heading }}</h2>

                </div>


                <div class="about-text">

                    <p>{!! html_entity_decode($about->custom_description) !!}</p>

                </div>


                <strong class="list-intro">
                    For example, do you need:
                </strong>


                <ul class="check-list single">

                    @foreach($about->custom_bullet_points ?? [] as $point)

                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            {!! html_entity_decode($point) !!}
                        </li>

                    @endforeach

                </ul>


                <div class="about-text">

                    <p>
                        Whatever you need, call Mandurah Canvas,
                        explain your thoughts and requirements
                        and let us create a solution.
                    </p>

                </div>


                <a href="{{ $about->custom_link_url }}"
                   class="local-link">

                    <i class="fa-solid fa-wand-magic-sparkles"></i>

                    {{ $about->custom_link_text }}

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= WHY LOCALS CHOOSE US ================= -->
<section class="why-locals section-pad">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="section-title">

                    <span class="sub-title">
                        {{ $about->why_subtitle }}
                    </span>

                    <h2>{{ $about->why_heading }}</h2>

                    <p>{!! html_entity_decode($about->why_description) !!}</p>

                </div>

            </div>

        </div>


        <div class="row g-4">

            @foreach($features as $feature)

                <div class="col-md-6 col-lg-4">

                    <div class="why-card">

                        <span class="why-icon">

                            <i class="{{ $feature->icon }}"></i>

                        </span>

                        <h3>{{ $feature->heading }}</h3>

                        <p>{!! html_entity_decode($feature->description) !!}</p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection

@section('script')



@endsection