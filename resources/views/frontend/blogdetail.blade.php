@extends('frontend.layouts.main')

@section('title', $blog->meta_title ?: $blog->title)

@section('meta_description', $blog->meta_description ?: $blog->short_description)

@section('content')

<!-- ================= PAGE BANNER ================= -->

<section class="page-banner"
    style="background-image:url('{{ $blog->image ? asset('images/blogs/'.$blog->image) : asset('img/work/Boats-and-Marine-Trimming-Image-1.jpg') }}')">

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
                            <a href="{{ route('blogpage') }}">
                                Blog
                            </a>
                        </li>

                        <li>
                            <span>{{ $blog->title }}</span>
                        </li>

                    </ul>

                    <h1>{{ $blog->title }}</h1>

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


<!-- ================= BLOG DETAILS ================= -->

<section class="blog-post section-pad">

    <div class="container">

        <div class="row g-5">


            <!-- ================= BLOG CONTENT ================= -->

            <div class="col-lg-8">

                <article class="post-article">


                    <!-- Featured Image -->

                    <img
                        src="{{ $blog->image ? asset('images/blogs/'.$blog->image) : asset('img/work/Boats-and-Marine-Trimming-Image-1.jpg') }}"
                        alt="{{ $blog->alt_text ?? $blog->title }}"
                        class="post-hero-img">


                    <!-- Blog Meta -->

                    <span class="post-meta">

                        <i class="fa-regular fa-calendar"></i>

                        {{ $blog->published_at->format('F d, Y') }}

                        &nbsp;|&nbsp;

                        <i class="fa-regular fa-folder"></i>

                        <a href="{{ route('blogs.index') }}">
                            {{ $blog->category }}
                        </a>

                    </span>


                    <!-- Full Blog Content -->

                    <div class="service-text">
                        
                        {!! $blog->short_description !!}
                        
                        <div class="mt-3">
                            {!! $blog->content !!}
                        </div>

                    </div>


                </article>

            </div>



            <!-- ================= SIDEBAR ================= -->

            <div class="col-lg-4">

                <aside class="sidebar">


                    <!-- RELATED POSTS -->

                    <div class="sidebar-widget">

                        <h3 class="widget-title">
                            Related Posts
                        </h3>

                        <ul class="recent-posts">

                            @forelse($relatedBlogs as $related)

                                <li>

                                    <a href="{{ route('blogdetailpage', $related->slug) }}">

                                        <img
                                            src="{{ $related->image ? asset('images/blogs/'.$related->image) : asset('img/work/Boats-and-Marine-Trimming-Image-1.jpg') }}"
                                            alt="{{ $related->alt_text ?? $related->title }}"
                                            loading="lazy">

                                        <span>

                                            <strong>
                                                {{ $related->title }}
                                            </strong>

                                            <em>
                                                {{ $related->published_at->format('F d, Y') }}
                                            </em>

                                        </span>

                                    </a>

                                </li>

                            @empty

                                <li>
                                    <p>No related posts available.</p>
                                </li>

                            @endforelse

                        </ul>

                    </div>



                    <!-- CONTACT DETAILS -->

                    <div class="sidebar-widget contact-widget">

                        <h3 class="widget-title">
                            Contact Details:
                        </h3>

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


                        <!-- Social Links -->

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



                    <!-- CALL WIDGET -->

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


                </aside>

            </div>


        </div>

    </div>

</section>

@endsection
