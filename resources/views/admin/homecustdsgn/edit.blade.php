@extends('admin.layouts.main')

@section('content')

<style>
    .custdsgn-page {
        background: #f4f7fb;
        min-height: 100vh;
        padding: 40px 15px;
    }

    .custdsgn-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0,0,0,0.06);
    }

    .custdsgn-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        padding: 22px 28px;
    }

    .custdsgn-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .custdsgn-header p {
        font-size: 13px;
        margin: 5px 0 0;
        opacity: .85;
    }

    .custdsgn-body {
        padding: 30px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #344054;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        min-height: 45px;
        border: 1px solid #dce2ea;
        border-radius: 8px;
        font-size: 14px;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #4f46e5;
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .section-heading {
        font-size: 15px;
        font-weight: 700;
        color: #344054;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f4;
    }

    .required {
        color: #dc3545;
    }

    .image-upload {
        background: #f8faff;
        border: 1px dashed #aab8cc;
        border-radius: 10px;
        padding: 20px;
    }

    .image-preview {
        max-width: 100%;
        max-height: 180px;
        display: none;
        margin-top: 15px;
        border-radius: 8px;
        object-fit: contain;
    }

    .form-actions {
        border-top: 1px solid #edf0f4;
        padding-top: 22px;
        margin-top: 25px;
    }

    .btn-update {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 11px 25px;
        font-weight: 600;
    }

    .btn-update:hover {
        color: #fff;
        opacity: .9;
    }

    .btn-cancel {
        border: 1px solid #dce2ea;
        border-radius: 8px;
        padding: 11px 25px;
        font-weight: 600;
        color: #475467;
    }

    .btn-cancel:hover {
        background: #f3f4f6;
    }

    @media(max-width: 576px) {
        .custdsgn-body {
            padding: 20px 16px;
        }

        .custdsgn-header {
            padding: 20px;
        }
    }
</style>

<section class="custdsgn-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="card custdsgn-card">

                    <div class="custdsgn-header">
                        <h5><i class="fas fa-image me-2"></i>Edit New Home Custom Design</h5>
                        <p>Edit Home Custom Design information, upload an image and configure action buttons.</p>

                        <a href="{{ route('homecustdsgn.index') }}" class="btn btn-warning btn-sm float-end">Back</a>
                    </div>

                    <div class="card-body custdsgn-body">

                        <form action=""
                              method=""
                              enctype="multipart/form-data"
                              id="updatehomecustdsgnForm">

                            @csrf

                            <!-- Basic Information -->
                            <h6 class="section-heading">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Basic Information
                            </h6>

                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label" for="homecustdsgnmainimage">
                                        Home Custom Design Main Image <span class="required">*</span>
                                    </label>

                                    <div class="image-upload">
                                        <input type="file"
                                               name="homecustdsgnmainimage"
                                               id="homecustdsgnmainimage"
                                               class="form-control"
                                               accept="image/*">

                                        <small class="text-muted d-block mt-2">
                                            <i class="fas fa-cloud-upload-alt me-1"></i>
                                            Select an image to upload.
                                        </small>

                                        <img id="imagePreview"
                                            class="image-preview {{ $homecustdsgn->mainimage ? '' : 'd-none' }}"
                                            src="{{ $homecustdsgn->mainimage ? asset('images/homecustdesign/'.$homecustdsgn->mainimage) : '' }}"
                                            alt="Home custdsgn Main Image preview"
                                            style="width: 150px; height: 100px; object-fit: cover; display: block;">
                                    </div>

                                    <span class="text-danger small" id="error-homecustdsgnmainimage"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="homecustdsgnsmallimage">
                                        Home Custom Design Small Image <span class="required">*</span>
                                    </label>

                                    <div class="image-upload">
                                        <input type="file"
                                               name="homecustdsgnsmallimage"
                                               id="homecustdsgnsmallimage"
                                               class="form-control"
                                               accept="image/*">

                                        <small class="text-muted d-block mt-2">
                                            <i class="fas fa-cloud-upload-alt me-1"></i>
                                            Select an image to upload.
                                        </small>

                                        <img id="imagePreview"
                                            class="image-preview {{ $homecustdsgn->smallimage ? '' : 'd-none' }}"
                                            src="{{ $homecustdsgn->smallimage ? asset('images/homecustdesign/'.$homecustdsgn->smallimage) : '' }}"
                                            alt="Home custdsgn Small Image preview"
                                            style="width: 150px; height: 100px; object-fit: cover; display: block;">
                                        
                                    </div>

                                    <span class="text-danger small" id="error-homecustdsgnsmallimage"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="hmcstdsgncnt">
                                        Home Custom Design Main Content <span class="required">*</span>
                                    </label>

                                    <textarea name="hmcstdsgncnt"
                                              id="content-editor"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Enter Home Custom Design Main Content">{{ $homecustdsgn->content }}</textarea>

                                    <span class="text-danger small" id="error-hmcstdsgncnt"></span>
                                </div>

                            </div>

                            <!-- Button Configuration -->
                            <h6 class="section-heading mt-4">
                                <i class="fas fa-mouse-pointer me-2 text-primary"></i>
                                Button Configuration
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="buttontxt">
                                        Button Text
                                    </label>

                                    <input type="text"
                                           name="buttontxt"
                                           id="buttontxt"
                                           class="form-control"
                                           placeholder="e.g. Learn More"
                                           value="{{ $homecustdsgn->button_text }}">

                                    <span class="text-danger small" id="error-buttontxt"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="buttonurl">
                                        Button URL
                                    </label>

                                    <input type="text"
                                           name="buttonurl"
                                           id="buttonurl"
                                           class="form-control"
                                           placeholder="https://example.com"
                                           value="{{ $homecustdsgn->button_url }}">

                                    <span class="text-danger small" id="error-buttonurl"></span>
                                </div>

                            </div>

                            <!-- Display Settings -->
                            <h6 class="section-heading mt-4">
                                <i class="fas fa-sliders-h me-2 text-primary"></i>
                                Display Settings
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label" for="homecustdsgnstatus">
                                        Home Custom Design Status <span class="required">*</span>
                                    </label>

                                    <select name="homecustdsgnstatus"
                                            id="homecustdsgnstatus"
                                            class="form-select">
                                        <option value="1" {{ $homecustdsgn->status === 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $homecustdsgn->status === 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>

                                    <span class="text-danger small" id="error-homecustdsgnstatus"></span>
                                </div>

                            </div>

                            <!-- Actions -->
                            <div class="form-actions d-flex flex-column flex-sm-row justify-content-end gap-2">

                                <a href="{{ url()->previous() }}"
                                   class="btn btn-cancel text-center">
                                    <i class="fas fa-arrow-left me-1"></i> Cancel
                                </a>

                                <button type="submit"
                                        class="btn btn-update"
                                        id="updatehomecustdsgnBtn">
                                    <i class="fas fa-plus me-1"></i>
                                    Update Home Custom Design
                                </button>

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
    $(function() {
        alertify.set('notifier', 'position', 'top-right');
        // alertify.success(@json(session('success')));
    });
</script>
@endif

<script>

$(document).ready(function() {

    // home custdsgn image preview
    $('#homecustdsgnmainimage').on('change', function() {
        let file = this.files[0];

        if (file) {
            let reader = new FileReader();

            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).show();
            };

            reader.readAsDataURL(file);
        } else {
            $('#imagePreview').hide();
        }
    });

    $('#homecustdsgnsmallimage').on('change', function() {
        let file = this.files[0];

        if (file) {
            let reader = new FileReader();

            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).show();
            };

            reader.readAsDataURL(file);
        } else {
            $('#imagePreview').hide();
        }
    });

    // AJAX form submission
    $('#updatehomecustdsgnForm').on('submit', function(e) {

        e.preventDefault();
    
        // Update CKEditor content
        for (let instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }
    
        let form = this;
        let formData = new FormData(form);
    
        // Laravel PUT method spoofing
        formData.set('_method', 'PUT');
    
        let submitBtn = $('#updatehomecustdsgnBtn');
    
        $.ajax({
            url: "{{ route('homecustdsgn.update', $homecustdsgn->id) }}",
            type: "POST",
            data: formData,
    
            processData: false,
            contentType: false,
            cache: false,
    
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
    
            beforeSend: function() {
                submitBtn.prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');
            },
    
            success: function(response) {
    
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message);
    
                setTimeout(function() {
                    window.location.href = response.redirect_url;
                }, 1200);
            },
    
            error: function(xhr) {
    
                submitBtn.prop('disabled', false)
                    .html('Update Home Custom Design');
    
                console.log(xhr.responseJSON || xhr.responseText);
    
                if (xhr.status === 422) {
    
                    let errors = xhr.responseJSON.errors;
    
                    $.each(errors, function(field, messages) {
                        $('#error-' + field).text(messages[0]);
                    });
    
                    alertify.error('Please fix the errors below.');
                } else {
                    alertify.error('Something went wrong.');
                }
            }
        });
    });

    // Clear individual validation error
    $(document).on('input change', '#updatehomecustdsgnForm input, #updatehomecustdsgnForm textarea, #updatehomecustdsgnForm select', function() {
        let fieldName = $(this).attr('name');
        $('#error-' + fieldName).text('');
    });

});
</script>

@endsection