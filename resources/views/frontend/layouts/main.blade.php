<!DOCTYPE html>
<html lang="en">

<head>
    @include('frontend.layouts.header')
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar (Optional) -->
    <!-- <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">TicketSys</a>
        </div>
    </nav> -->

    <!-- ================= TOP BAR ================= -->
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-9">
                    <ul class="topbar-info">
                        <li><i class="fa-solid fa-location-dot"></i> {{ $siteSetting->address_line_2 }},{{ $siteSetting->city }} {{ $siteSetting->state }} {{ $siteSetting->postcode }}</li>
                        <li><i class="fa-solid fa-phone"></i> <a href="tel:{{ $siteSetting->phone }}">{{ $siteSetting->phone }}</a></li>
                        <li class="d-none d-lg-inline-flex"><i class="fa-solid fa-award"></i> Servicing the Peel Region since 1982</li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-3 d-none d-md-block">
                    <ul class="topbar-social">
                        <li class="topbar-link"><a href="{{ route('contactpage') }}">Contact</a></li>
                        <li><a href="{{ $siteSetting->facebook_url }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="{{ $siteSetting->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= HEADER ================= -->
    <header class="site-header" id="siteHeader">
        <div class="container">
            <nav class="navbar navbar-expand-lg" aria-label="Main menu">
                <a class="navbar-brand" href="{{ route('homepage') }}">
                    <img src="{{ asset('images/logo/'.$siteSetting->header_logo) }}" alt="Mandurah Canvas">
                </a>
                <button class="navbar-toggler" id="navToggle" type="button" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span></span><span></span><span></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <div class="mobile-nav-head d-lg-none">
                        <img src="{{ asset('images/logo/'.$siteSetting->header_logo) }}" alt="Mandurah Canvas">
                        <button type="button" class="nav-close" id="navClose" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    
                    {{--
    Header navigation (3 levels: Main › Area › Service).
    $navigationItems comes from App\View\Composers\MenuComposer.
    Links and active state come from the Navigation model ($item->link, $item->isActive()).
--}}

<ul class="navbar-nav ms-auto">

    @foreach($navigationItems as $menu)

        @php
            $hasChildren = $menu->children->isNotEmpty();
            $active      = $menu->isActive();
        @endphp

        {{-- Level 1: Parent Menu --}}
        <li class="nav-item {{ $hasChildren ? 'dropdown' : '' }}">

            <a class="nav-link {{ $active ? 'active' : '' }}"
               href="{{ $menu->link }}"
               @if($menu->isCurrent()) aria-current="page" @endif
               @if($menu->open_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                {{ $menu->title }}
            </a>

            @if($hasChildren)

                <button class="submenu-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Show {{ $menu->title }} submenu">
                    <i class="fa-solid fa-chevron-down"></i>
                </button>

                {{-- Level 2: Child Menus --}}
                <ul class="dropdown-menu">

                    @foreach($menu->children as $child)

                        @php
                            $hasSubChildren = $child->children->isNotEmpty();
                            $childActive    = $child->isActive();
                        @endphp

                        <li class="{{ $hasSubChildren ? 'dropdown-submenu' : '' }}">

                            <a class="dropdown-item {{ $childActive ? 'active' : '' }} {{ $hasSubChildren ? 'dropdown-toggle' : '' }}"
                               href="{{ $child->link }}"
                               @if($child->isCurrent()) aria-current="page" @endif
                               @if($child->open_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                {{ $child->title }}
                            </a>

                            {{-- Level 3: Sub Child Menus --}}
                            @if($hasSubChildren)

                                <ul class="dropdown-menu">

                                    @foreach($child->children as $subchild)

                                        <li>
                                            <a class="dropdown-item {{ $subchild->isActive() ? 'active' : '' }}"
                                               href="{{ $subchild->link }}"
                                               @if($subchild->isCurrent()) aria-current="page" @endif
                                               @if($subchild->open_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                                {{ $subchild->title }}
                                            </a>
                                        </li>

                                    @endforeach

                                </ul>

                            @endif

                        </li>

                    @endforeach

                </ul>

            @endif

        </li>

    @endforeach

</ul>


                    {{-- <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}" href="{{ route('homepage') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('aboutpage') ? 'active' : '' }}" href="{{ route('aboutpage') }}">About</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link {{ request()->routeIs('servicespage') ? 'active' : '' }}" href="{{ route('servicespage') }}">Services</a>
                            <button class="submenu-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Show services submenu"><i class="fa-solid fa-chevron-down"></i></button>
                            @php
                                $services = \App\Models\Service::where('status', 1)->orderBy('sort_order')->get();
                            @endphp
                            <ul class="dropdown-menu">
                                @foreach($services as $service)
                                    <li><a class="dropdown-item {{ request()->is('services/*') ? 'active' : '' }}" href="{{ route('servicespage') }}/{{ $service->slug }}">{{ $service->title }}</a></li>
                                @endforeach
                                <!--<li><a class="dropdown-item" href="caravans-and-annexes.html">Caravans &amp; Annexes</a></li>-->
                                <!--<li><a class="dropdown-item" href="boat-and-marine-trimming.html">Boats &amp; Marine</a></li>-->
                                <!--<li><a class="dropdown-item" href="camper-trailers.html">Camper Trailers</a></li>-->
                                <!--<li><a class="dropdown-item" href="motor-trimming.html">Motor Trimming</a></li>-->
                                <!--<li><a class="dropdown-item" href="ute-and-truck-canopies.html">Ute &amp; Truck Canopies</a></li>-->
                                <!--<li><a class="dropdown-item" href="hot-rod-trimming.html">Hot Rods</a></li>-->
                                <!--<li><a class="dropdown-item" href="upholstery-mandurah.html">Upholstery</a></li>-->
                                <!--<li><a class="dropdown-item" href="shadesails-mandurah.html">Shadesails</a></li>-->
                                <!--<li><a class="dropdown-item" href="more.html">More</a></li>-->
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallerypage') ? 'active' : '' }}" href="{{ route('gallerypage') }}">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('contactpage') ? 'active' : '' }}" href="{{ route('contactpage') }}">Contact Us</a></li>
                    </ul> --}}
                    <a href="https://book.servicem8.com/request_booking?uuid=a10052f8-b114-46b8-9791-2082883a9d0b" target="_blank" rel="noopener" class="btn-main ms-lg-4">Online Quote</a>
                    <ul class="mobile-nav-contact d-lg-none">
                        <li><i class="fa-solid fa-phone"></i> <a href="tel:0895357000">(08) 9535 7000</a></li>
                        <li><i class="fa-solid fa-location-dot"></i> 2 Rafferty Close, Mandurah WA 6210</li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="nav-overlay" id="navOverlay"></div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-shrink-0">
        @yield('content')
    </main>

    @include('frontend.layouts.footer')

    @yield('script')
</body>

</html>