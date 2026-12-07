@extends('admin.layouts.main')

@section('content')

<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <!-- col-md-6 makes it a "normal" medium width -->
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Create New Ticket</h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- Ensure action and method are set for Laravel -->
                        <form action="" method="POST" class="row g-3" id="createTicketForm">
                            @csrf
                            
                            <div class="col-12">
                                <label for="name" class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" id="name" placeholder="Enter Full Name" />
                                <span class="text-danger small" id="error-name"></span>
                            </div>

                            <div class="col-12">
                                <label for="mobile" class="form-label fw-bold">Mobile No. <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile" class="form-control" id="mobile" placeholder="Enter mobile number" />
                                <span class="text-danger small" id="error-mobile"></span>
                            </div>

                            <div class="col-md-6">
                                <label for="startdate" class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="startdate" class="form-control" id="startdate" />
                                <span class="text-danger small" id="error-startdate"></span>
                            </div>

                            <div class="col-md-6">
                                <label for="enddate" class="form-label fw-bold">End Date <span class="text-danger">*</span></label>
                                <input type="date" name="enddate" class="form-control" id="enddate" />
                                <span class="text-danger small" id="error-enddate"></span>
                            </div>

                            <div class="col-12">
                                <label for="ticketprice" class="form-label fw-bold">Ticket Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="ticketprice" class="form-control" id="ticketprice" placeholder="0.00" step="0.01" />
                                </div>
                                <span class="text-danger small" id="error-ticketprice"></span>
                            </div>
                            
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary w-100 py-2" id="createTicketBtn">Create Ticket</button>
                                <a href="{{ url()->previous() }}" class="btn btn-link w-100 text-muted mt-2 text-decoration-none">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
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

<script>
    $(document).ready(function() {
    
        $('#createTicketForm').on('submit', function(e) {
            e.preventDefault();
         
            let formData = $(this).serialize();
            let createTicketBtn = $('#createTicketBtn');

            $.ajax({
                url: "{{ route('ticket.store') }}",
                type: "POST",
                data: formData,
                beforeSend: function() {
                    createTicketBtn.prop('disabled', true).text('Processing...');
                },
                success: function(response) {
                    alertify.set('notifier','position', 'top-right');
                    alertify.success(response.message);
                    
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 1200);
                },
                error: function(xhr) {
                    createTicketBtn.prop('disabled', false).text('Create Ticket');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        
                        // Clear old errors first
                        $('.text-danger').text('');
                        
                        // Show new errors
                        if(errors.name) { $('#error-name').text(errors.name[0]); }
                        if(errors.mobile) { $('#error-mobile').text(errors.mobile[0]); }
                        if(errors.startdate) { $('#error-startdate').text(errors.startdate[0]); }
                        if(errors.enddate) { $('#error-enddate').text(errors.enddate[0]); }
                        if(errors.ticketprice) { $('#error-ticketprice').text(errors.ticketprice[0]); }
                        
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
