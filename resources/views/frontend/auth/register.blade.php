<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ $title ?? 'Mandurah Canvas - Register' }}</title>

    <meta name="description" content="Mandurah Canvas Industries has been servicing the Peel Region and beyond since 1982. Boats, caravans, blinds, awnings, ute canopies, motor trimming, upholstery and shadesails. Call 9535 7000.">
    <link rel="icon" type="image/png" href="{{ asset('mandurahassets/img/Mandurah-Logo.png') }}">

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
</head>

<body class="d-flex flex-column min-vh-100">

    <section class="vh-100 d-flex align-items-center bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom-0 pt-4">
                            <h4 class="text-center mb-0"><strong>Register</strong></h4>
                        </div>
                        <div class="card-body p-4">
                            
                            <form action="" method="POST" class="row g-3" id="rigisterForm">
                                @csrf
                                <div class="col-12">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" id="name">
                                    <span class="text-danger small" id="error-name"></span>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" id="email" >
                                    <span class="text-danger small" id="error-email"></span>
                                </div>
                                <div class="col-12">
                                    <label for="mobile" class="form-label">Mobile No. <span class="text-danger">*</span></label>
                                    <input type="number" name="phone" class="form-control" id="mobile" >
                                    <span class="text-danger small" id="error-mobile"></span>
                                </div>
                                <div class="col-12">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" id="password" >
                                    <span class="text-danger small" id="error-password"></span>
                                </div>
                                
                                <div class="col-12 d-grid mt-3">
                                    <button type="submit" class="btn btn-primary" id="registerBtn">Sign up</button>
                                </div>

                                <!-- Modern, small registration link -->
                                <div class="col-12 text-center mt-3">
                                    <p class="small mb-0 text-muted">
                                        Already have an account? 
                                        <a href="{{ route('show.login') }}" class="text-decoration-none fw-bold">Login</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Bootstrap JS Bundle -->
<script src="{{ asset('mandurahassets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/jquery.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/alertify.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/slick.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/main.js') }}"></script>

<script>
    $(document).ready(function() {
        alertify.set('notifier', 'position', 'top-right');

        let successMessage = @json(session('success'));
        let errorMessage = @json(session('error'));

        if (successMessage) {
            alertify.success(successMessage);
        }

        if (errorMessage) {
            alertify.error(errorMessage);
        }
    });
</script>

<script>
    $(document).ready(function() {
        
        $('#rigisterForm').on('submit', function(e) {
            e.preventDefault();
            
            let formData = $(this).serialize();
            let registerBtn = $('#registerBtn');
        
            $.ajax({
                url: "{{ route('store.register') }}",
                type: "POST",
                data: formData,
                beforeSend: function() {
                    registerBtn.prop('disabled', true).text('Processing...');
                },
                success: function(response) {
                    alertify.set('notifier','position', 'top-right');
                    alertify.success(response.message);
                    
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 1200);
                },
                error: function(xhr) {
                    registerBtn.prop('disabled', false).text('Sign up');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        
                        // Clear old errors first
                        $('.text-danger').text('');
                        
                        // Show new errors
                        if(errors.name) { $('#error-name').text(errors.name[0]); }
                        if(errors.email) { $('#error-email').text(errors.email[0]); }
                        if(errors.phone) { $('#error-mobile').text(errors.phone[0]); }
                        if(errors.password) { $('#error-password').text(errors.password[0]); }
                        
                        alertify.set('notifier','position', 'top-right');
                        alertify.error("Please fix the errors below.");

                        $(document).on('input change', 'input, select, textarea', function() {
                            
                            let fieldName = $(this).attr('name');
    
                            // 2. Clear only the error span that matches this name
                            $('#error-' + fieldName).text('');
                        });
                    }
                
                    if(xhr.status === 401)
                    {
                        let response = xhr.responseJSON;

                        alertify.set('notifier','position', 'top-right');
                        alertify.error(response.message);
                    }
                }
            });
        });
    });
</script>

</body>

</html>
