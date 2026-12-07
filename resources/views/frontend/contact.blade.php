@extends('frontend.layouts.main')

@section('content')

<!-- PAGE BANNER -->
<section class="page-banner"
    style="background-image:url('{{ $siteSetting?->contact_banner
        ? asset('images/contactpage/'.$siteSetting->contact_banner)
        : asset('img/Ute-and-Truck-Canopies-Image-8.jpg') }}')">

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
                            <span>{{ $siteSetting?->contact_heading ?: 'Contact Us' }}</span>
                        </li>
                    </ul>

                    <h1>
                        {{ $siteSetting?->contact_heading ?: 'Contact Us' }}
                    </h1>

                    <p>
                        {!! html_entity_decode($siteSetting?->contact_description) !!}
                    </p>

                    <div class="banner-btns">

                        @if($siteSetting?->booking_url)
                            <a href="{{ $siteSetting->booking_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-main">
                                Online Quote
                            </a>
                        @endif

                        @if($siteSetting?->phone)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSetting->phone) }}"
                               class="btn-outline">
                                <i class="fa-solid fa-phone"></i>
                                {{ $siteSetting->phone }}
                            </a>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>

    <svg class="hero-wave" viewBox="0 0 1440 120"
         preserveAspectRatio="none" aria-hidden="true">

        <path d="M0,64 C240,120 480,0 720,48 C960,96 1200,24 1440,64 L1440,120 L0,120 Z"></path>

    </svg>
</section>


<!-- CONTACT SECTION -->
<section class="contact-page section-pad">

    <div class="container">

        <div class="row g-5 align-items-stretch">

            <!-- CONTACT DETAILS -->
            <div class="col-lg-5">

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


                    <!-- SOCIAL LINKS -->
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


                    <!-- CTA -->
                    <div class="contact-box-cta">

                        <p>
                            {!! html_entity_decode($siteSetting?->contact_description) !!}
                        </p>

                        @if($siteSetting?->booking_url)
                            <a href="{{ $siteSetting->booking_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-main">
                                Online Quote
                            </a>
                        @endif

                    </div>

                </div>

            </div>


            <!-- GOOGLE MAP -->
            <div class="col-lg-7">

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

</section>

@endsection

@section('script')



@endsection