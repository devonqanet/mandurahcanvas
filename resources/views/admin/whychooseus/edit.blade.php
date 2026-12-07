@extends('admin.layouts.main')

@section('content')

<style>
    .whychoose-page {
        background: #f4f7fb;
        min-height: 100vh;
        padding: 40px 15px;
    }

    .whychoose-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0,0,0,0.06);
    }

    .whychoose-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        padding: 22px 28px;
    }

    .whychoose-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .whychoose-header p {
        font-size: 13px;
        margin: 5px 0 0;
        opacity: .85;
    }

    .whychoose-body {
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
        .whychoose-body {
            padding: 20px 16px;
        }

        .whychoose-header {
            padding: 20px;
        }
    }
</style>

<section class="whychoose-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="card whychoose-card">

                    <div class="whychoose-header">
                        <h5><i class="fas fa-image me-2"></i>Edit Why Choose Content</h5>
                        <p>Edit Why Choose information, upload an image and configure action buttons.</p>

                        <a href="{{ route('whychoose.index') }}" class="btn btn-warning btn-sm float-end">Back</a>
                    </div>

                    <div class="card-body whychoose-body">

                        <form action=""
                              method=""
                              enctype="multipart/form-data"
                              id="updatewhychooseForm">

                            @csrf

                            <!-- Basic Information -->
                            <h6 class="section-heading">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Basic Information
                            </h6>

                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label" for="whychoosetitle">
                                        Why Choose Title <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="whychoosetitle"
                                           id="whychoosetitle"
                                           class="form-control"
                                           placeholder="Enter Why Choose title"
                                           value="{{ $whychooseus->title }}">

                                    <span class="text-danger small" id="error-whychoosetitle"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="whychoosesubtitle">
                                        Why Choose Subtitle <span class="required">*</span>
                                    </label>

                                    <textarea name="whychoosesubtitle"
                                              id="content-editor"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Enter Why Choose Sub Title">{{ $whychooseus->subtitle }}</textarea>

                                    <span class="text-danger small" id="error-whychoosesubtitle"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="whychooseicon">
                                        Why Choose Icon <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="whychooseicon"
                                           id="whychooseicon"
                                           class="form-control"
                                           placeholder="Enter whychoose Icon"
                                           value="{{ $whychooseus->icon }}">

                                    <span class="text-danger small" id="error-whychooseicon"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="whychoosecontent">
                                        Why Choose Content <span class="required">*</span>
                                    </label>

                                    <textarea name="whychoosecontent"
                                              id="content-editor-whychoosecontent"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Enter Why Choose Content">{{ $whychooseus->content }}</textarea>

                                    <span class="text-danger small" id="error-whychoosecontent"></span>
                                </div>

                            </div>

                            <!-- Display Settings -->
                            <h6 class="section-heading mt-4">
                                <i class="fas fa-sliders-h me-2 text-primary"></i>
                                Display Settings
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label" for="whychoosestatus">
                                        Why Choose Status <span class="required">*</span>
                                    </label>

                                    <select name="whychoosestatus"
                                            id="whychoosestatus"
                                            class="form-select">
                                        <option value="1" {{ $whychooseus->status === 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $whychooseus->status === 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>

                                    <span class="text-danger small" id="error-whychoosestatus"></span>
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
                                        id="updatewhychooseBtn">
                                    <i class="fas fa-plus me-1"></i>
                                    Update Whychoose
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
CKEDITOR.replace('content-editor-whychoosecontent', {
        allowedContent: true,
        autoParagraph: false,
        enterMode: CKEDITOR.ENTER_BR,
        shiftEnterMode: CKEDITOR.ENTER_P,
        fillEmptyBlocks: false,
        entities: false,
        basicEntities: false,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4'
    });

$(document).ready(function() {

    // AJAX form submission
    $('#updatewhychooseForm').on('submit', function(e) {
        e.preventDefault();

        let form = this;
        let formData = new FormData(form);
        let submitBtn = $('#updatewhychooseBtn');

        $('.text-danger.small').text('');

        $.ajax({
            url: "{{ route('whychoose.update', $whychooseus->id) }}",
            type: "PUT",
            data: formData,

            // Important for image upload
            processData: false,
            contentType: false,

            // Optional: let browser handle multipart boundary
            cache: false,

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
                    .html('<i class="fas fa-plus me-1"></i> Update Whychoose');

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function(field, messages) {
                        $('#error-' + field).text(messages[0]);
                    });

                    alertify.set('notifier', 'position', 'top-right');
                    alertify.error('Please fix the errors below.');
                }
                else {
                    console.log(xhr.responseJSON || xhr.responseText);
                    alertify.error('Something went wrong. Please try again.');
                }
            }
        });
    });

    // Clear individual validation error
    $(document).on('input change', '#updatewhychooseForm input, #updatewhychooseForm textarea, #updatewhychooseForm select', function() {
        let fieldName = $(this).attr('name');
        $('#error-' + fieldName).text('');
    });

});
</script>

@endsection
