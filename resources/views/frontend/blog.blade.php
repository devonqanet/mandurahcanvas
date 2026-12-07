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
                    <h1>{!! html_entity_decode($banner->description) !!}</h1>
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>
</section>

<section class="blog-list section-pad">
    <div class="container">
        <div class="row g-4">
            @if($blogs)
            @foreach($blogs as $blog)
            <div class="col-md-6">
                <article class="post-card">
                    <a href="{{ route('blogdetailpage', $blog->slug) }}" class="post-img"><img src="{{ asset('images/blogs/'.$blog->image) }}" alt="What Does a Marine Trimmer Do? A Complete Guide for Boat Owners in Mandurah WA" loading="lazy"></a>
                    <div class="post-body">
                        <span class="post-meta"><i class="fa-regular fa-calendar"></i> {{ $blog->published_at->format('d M Y') }} &nbsp;|&nbsp; <i class="fa-regular fa-folder"></i> {{ $blog->category }}</span>
                        <h2><a href="{{ route('blogdetailpage', $blog->slug) }}">{!! html_entity_decode($blog->title) !!}</a></h2>
                        {!! \Illuminate\Support\Str::limit(
                                strip_tags(app(\App\Services\HtmlSanitizer::class)->sanitize($blog->short_description)),
                                250,
                                '...'
                            ) ?: 'No description available.' !!}
                        <a href="{{ route('blogdetailpage', $blog->slug) }}" class="read-more">Read More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            @endforeach
            @endif
            <!--<div class="col-md-6">-->
            <!--    <article class="post-card">-->
            <!--        <a href="signs-your-need-a-professional-marine-trimmer-in-dawesville.html" class="post-img"><img src="img/work/Boats-and-Marine-Trimming-Image-3.jpg" alt="5 Signs Your Boat’s Interior Needs Professional Marine Trimmers in Dawesville" loading="lazy"></a>-->
            <!--        <div class="post-body">-->
            <!--            <span class="post-meta"><i class="fa-regular fa-calendar"></i> May 21, 2026 &nbsp;|&nbsp; <i class="fa-regular fa-folder"></i> Blog</span>-->
            <!--            <h2><a href="signs-your-need-a-professional-marine-trimmer-in-dawesville.html">5 Signs Your Boat’s Interior Needs Professional Marine Trimmers in Dawesville</a></h2>-->
            <!--            <p>Boats used in coastal environments are constantly exposed to salt, moisture, sunlight, and regular wear, all of which can gradually affect their interior condition and protective materials. Over time, issues such as cracked upholstery, worn covers, and cloudy clears can impact both comfort and safety while out on the water. [...]</p>-->
            <!--            <a href="signs-your-need-a-professional-marine-trimmer-in-dawesville.html" class="read-more">Read More <i class="fa-solid fa-arrow-right"></i></a>-->
            <!--        </div>-->
            <!--    </article>-->
            <!--</div>-->
        </div>
    </div>
</section>

@endsection

@section('script')



@endsection