<meta charset="utf-8" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="description" content="" />
<meta name="author" content="" />
<title>{{ $title ?? 'Dashboard' }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo/'.$siteSetting->header_logo) }}">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
<!-- Bootstrap CSS from your local assets -->
<link href="{{ asset('mandurahassets/css/bootstrap.min.css') }}" rel="stylesheet" />
<!-- Alertify CSS -->
<link rel="stylesheet" href="{{ asset('mandurahassets/css/alertify.min.css') }}">
<link rel="stylesheet" href="{{ asset('mandurahassets/css/default.min.css') }}">

<!-- Sweet alert CSS -->
<link rel="stylesheet" href="{{ asset('mandurahassets/css/sweetalert2.min.css') }}">

<link rel="stylesheet" href="{{ asset('adminmandurahassets/css/styles.css') }}">
<!-- <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script> -->
<script src="{{ asset('adminmandurahassets/js/all.min.js') }}" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://jsdelivr.com">