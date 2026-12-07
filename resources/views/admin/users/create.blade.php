@extends('admin.layouts.main')

@section('content')

<section>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Create User</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Create User</li>
        </ol>
        <div class="card mb-4">
            <!-- <div class="card-body">
                DataTables is a third party plugin that is used to generate the demo table below. For more information about DataTables, please visit the
                <a target="_blank" href="https://datatables.net/">official DataTables documentation</a>
                .
            </div> -->
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-plus me-1"></i>
                Create Users
            </div>
            <div class="card-body">
                <form action="" class="row g-3" method="POST" id="createUserForm">
                {{ csrf_field() }}
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name">
                        <span class="text-danger small" id="error-name"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email">
                        <span class="text-danger small" id="error-email"></span>
                    </div>
                    <div class="col-12">
                        <label for="mobile" class="form-label">Phone No. <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="mobile" id="mobile">
                        <span class="text-danger small" id="error-mobile"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" id="password">
                        <span class="text-danger small" id="error-password"></span>
                    </div>
                    <div class="col-md-6">
                        @php
                            $roles = \App\Models\Role::get();
                        @endphp
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select id="role" class="form-select" name="role">
                            <option selected>Choose Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small" id="error-role"></span>
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary float-end" id="createUserBtn">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection


@section('script')

@if(session('success'))
    <script>
        window.onload = function() {
            alertify.set('notifier','position', 'top-right');
            alertify.success("{{ session('success') }}");
        };
    </script>
@endif

@if(session('error'))
<script>
    window.onload = function() {
        Swal.fire({
            icon: 'error',
            title: 'Unauthorized',
            text: "{{ session('error') }}"
        });
    };
</script>
@endif

<script>
    $(document).ready(function() {
    
        $('#createTicketForm').on('submit', function(e) {
            e.preventDefault();
         
            let formData = $(this).serialize();
            let createUserBtn = $('#createUserBtn');

            $.ajax({
                url: "{{ route('user.store') }}",
                type: "POST",
                data: formData,
                beforeSend: function() {
                    createUserBtn.prop('disabled', true).text('Processing...');
                },
                success: function(response) {
                    alertify.set('notifier','position', 'top-right');
                    alertify.success(response.message);
                    
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 1200);
                },
                error: function(xhr) {
                    createUserBtn.prop('disabled', false).text('Create User');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        
                        // Clear old errors first
                        $('.text-danger').text('');
                        
                        // Show new errors
                        if(errors.name) { $('#error-name').text(errors.name[0]); }
                        if(errors.email) { $('#error-email').text(errors.email[0]); }
                        if(errors.mobile) { $('#error-mobile').text(errors.mobile[0]); }
                        if(errors.password) { $('#error-password').text(errors.password[0]); }
                        if(errors.role) { $('#error-role').text(errors.role[0]); }
                        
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
                        alertify.set('notifier','position', 'top-right');
                        alertify.error(xhr.message);
                    }
                }
            });
        });
    });
</script>

@endsection