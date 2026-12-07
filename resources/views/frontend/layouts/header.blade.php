<!-- Meta Tags -->
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">

{{-- <title>{{ $title ?? 'Mandurah Canvas - 9535 7000 Upholstery, Caravans, Boats, Utes' }}</title> --}}

{{-- Dynamic Page Title --}}
<title>
    {{ $seoPage?->meta_title ?? 'Mandurah Canvas - 9535 7000 Upholstery, Caravans, Boats, Utes' }}
</title>

{{-- Meta Description --}}
<meta name="description"
        content="{{ $seoPage?->meta_description ?? 'Mandurah Canvas provides professional canvas, marine trimming, caravan and upholstery services.' }}">

{{-- Meta Keywords --}}
<meta name="keywords"
        content="{{ $seoPage?->meta_keywords ?? 'Mandurah Canvas, Canvas, Marine Trimming, Caravan, Upholstery' }}">

{{-- Robots --}}
<meta name="robots"
        content="{{ $seoPage ? 'index, follow' : 'index, follow' }}">

{{-- Canonical URL --}}
<link rel="canonical"
        href="{{ $seoPage?->canonical_url ?? url()->current() }}">

{{-- Open Graph --}}
<meta property="og:title"
        content="{{ $seoPage?->meta_title ?? 'Mandurah Canvas' }}">

<meta property="og:description"
        content="{{ $seoPage?->meta_description ?? 'Professional canvas services in Mandurah.' }}">

<meta property="og:type" content="website">

<meta property="og:url" content="{{ url()->current() }}">

@if($seoPage?->meta_image)
    <meta property="og:image"
            content="{{ asset('storage/'.$seoPage->meta_image) }}">
@endif

    
<link rel="icon" type="image/png" href="{{ asset('images/logo/'.$siteSetting->header_logo) }}">
<link rel="shortcut icon" href="{{ asset('images/logo/'.$siteSetting->header_logo) }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo/'.$siteSetting->header_logo) }}">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
<!-- Font Awesome -->
<!-- <link rel="stylesheet" href="{{ asset('mandurahassets/css/all.min.css') }}"> -->
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<!-- Slick Slider -->
<link rel="stylesheet" href="{{ asset('mandurahassets/css/slick.min.css') }}">
<link rel="stylesheet" href="{{ asset('mandurahassets/css/slick-theme.min.css') }}">

<link rel="stylesheet" href="{{ asset('mandurahassets/css/style.css') }}">

<!-- Bootstrap CSS from your local assets -->
<link rel="stylesheet" href="{{ asset('mandurahassets/css/bootstrap.min.css') }}">

<!-- Alertify CSS -->
<link rel="stylesheet" href="{{ asset('mandurahassets/css/alertify.min.css') }}">
<link rel="stylesheet" href="{{ asset('mandurahassets/css/default.min.css') }}">

<!-- Custom Styling -->
<style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
</style>
{{-- Existing CSS --}}
@stack('styles')
