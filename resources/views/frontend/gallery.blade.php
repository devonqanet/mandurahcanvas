@extends('frontend.layouts.main')

@section('content')

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner" style="background-image:url({{ $banner ? asset('images/banners/'.$banner->image) : asset('mandurahassets/img/mandurah-canvas-image-1.png') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="page-banner-content">
                    <ul class="breadcrumb-list">
                        <li><a href="{{ url('/') }}"><i class="fa-solid fa-house"></i> Home</a></li>

                        <li><span>{{ $banner->title }}</span></li>
                    </ul>
                    <h1>{{ $banner->title }}</h1>
                    {!! html_entity_decode($banner->description) !!}
                    <div class="banner-btns">
                        <a href="{{ $banner->button_url_one }}" target="_blank" rel="noopener" class="btn-main">{{ $banner->button_text_one }}</a>
                        <a href="tel:{{ $banner->button_url_two }}" class="btn-outline"><i class="fa-solid fa-phone"></i> {{ $banner->button_text_two }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>
    </svg>
</section>

<!-- ================= GALLERY GRID ================= -->
<section class="gallery-page section-pad">

    <div class="container">

        <div class="section-title">
            <span class="sub-title">Our Work</span>

            <h2>It’s All in the Small Details</h2>

            <p>
                Browse through our gallery to view the types
                and caliber of work performed by Mandurah Canvas.
            </p>
        </div>

        <!-- GALLERY FILTERS -->
        <div class="gallery-filters">

            <button type="button"
                class="filter-btn active"
                data-filter="all">
                All
            </button>

            @foreach($categories as $category)

                <button type="button"
                    class="filter-btn"
                    data-filter="{{ $category->slug }}">

                    {{ $category->name }}

                </button>

            @endforeach

        </div>


        <!-- GALLERY IMAGES -->
        <div class="row g-4 gallery-grid" data-gallery>

            @foreach($images as $image)

                <div class="col-lg-4 col-sm-6 grid-item"
                    data-category="{{ $image->category->slug }}">

                    <a href="{{ asset('images/'.$image->category->name.' '.'gallery'.'/'.$image->image) }}"
                        class="gallery-item"
                        data-caption="{{ $image->category->name }}">

                        <img
                            src="{{ asset('images/'.$image->category->name.' '.'gallery'.'/'.$image->image) }}"
                            alt="{{ $image->alt_text ?? $image->category->name }}"
                            loading="lazy"
                        >

                        <span class="gallery-overlay">

                            <i class="fa-solid fa-magnifying-glass-plus"></i>

                            <em>{{ $image->category->name }}</em>

                        </span>

                    </a>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection

@section('script')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.grid-item');

    function filterGallery(filter) {

        filterButtons.forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.filter === filter
            );
        });

        galleryItems.forEach(item => {

            const category = item.dataset.category;

            if (filter === 'all' || category === filter) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }

        });
    }

    // Filter button click
    filterButtons.forEach(button => {

        button.addEventListener('click', function () {
            filterGallery(this.dataset.filter);
        });

    });

    // Automatically filter using URL category
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category');

    // Also support /gallery/category-slug URLs
    const pathParts = window.location.pathname.split('/').filter(Boolean);
    const urlCategory = category || pathParts[1];

    if (urlCategory && [...filterButtons].some(
        button => button.dataset.filter === urlCategory
    )) {
        filterGallery(urlCategory);
    } else {
        filterGallery('all');
    }

});

</script>

@endsection