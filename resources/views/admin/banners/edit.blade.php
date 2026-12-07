@extends('admin.layouts.main')

@section('content')

<style>
    .banner-page {
        background: #f4f7fb;
        min-height: 100vh;
        padding: 40px 15px;
    }

    .banner-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
    }

    .banner-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        padding: 22px 28px;
    }

    .banner-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .banner-header p {
        font-size: 13px;
        margin: 5px 0 0;
        opacity: .85;
    }

    .banner-body {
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

    .btn-create {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 11px 25px;
        font-weight: 600;
    }

    .btn-create:hover {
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
        .banner-body {
            padding: 20px 16px;
        }

        .banner-header {
            padding: 20px;
        }
    }
</style>

<section class="banner-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="card banner-card">

                    <div class="banner-header">
                        <h5><i class="fas fa-image me-2"></i>Update Banner</h5>
                        <p>Update banner information, upload an image and configure action buttons.</p>

                        <a href="{{ route('banner.index') }}" class="btn btn-warning btn-sm float-end">Back</a>
                    </div>

                    <div class="card-body banner-body">

                        <form action="{{ route('banner.update', $banner->id) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            id="updateBannerForm">
                            @method('PUT')
                            @csrf

                            <!-- Basic Information -->
                            <h6 class="section-heading">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Basic Information
                            </h6>

                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label" for="bannertitle">
                                        Banner Title <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                        name="bannertitle"
                                        id="bannertitle"
                                        class="form-control"
                                        value="{{ $banner->title }}"
                                        placeholder="Enter banner title">

                                    <span class="text-danger small" id="error-bannertitle"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="bannerdesc">
                                        Banner Description <span class="required">*</span>
                                    </label>

                                    <textarea name="bannerdesc"
                                        id="content-editor"
                                        class="form-control"
                                        rows="5"
                                        placeholder="Enter banner description">{{ $banner->description }}</textarea>

                                    <span class="text-danger small" id="error-bannerdesc"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="bannerimage">
                                        Banner Image <span class="required">*</span>
                                    </label>

                                    <div class="image-upload">
                                        <input type="file"
                                            name="bannerimage"
                                            id="bannerimage"
                                            class="form-control"
                                            accept="image/*">

                                        <small class="text-muted d-block mt-2">
                                            <i class="fas fa-cloud-upload-alt me-1"></i>
                                            Select an image to upload.
                                        </small>

                                        <img id="imagePreview"
                                            class="image-preview {{ $banner->image ? '' : 'd-none' }}"
                                            src="{{ $banner->image ? asset('images/banners/'.$banner->image) : '' }}"
                                            alt="Banner preview"
                                            style="width: 150px; height: 100px; object-fit: cover; display: block;">
                                    </div>

                                    <span class="text-danger small" id="error-bannerimage"></span>
                                </div>

                            </div>

                            <!-- Button Configuration -->
                            <h6 class="section-heading mt-4">
                                <i class="fas fa-mouse-pointer me-2 text-primary"></i>
                                Button Configuration
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="buttontxtone">
                                        Button Text One
                                    </label>

                                    <input type="text"
                                        name="buttontxtone"
                                        id="buttontxtone"
                                        class="form-control"
                                        value="{{ $banner->button_text_one }}"
                                        placeholder="e.g. Learn More">

                                    <span class="text-danger small" id="error-buttontxtone"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="buttonurlone">
                                        Button URL One
                                    </label>

                                    <input type="text"
                                        name="buttonurlone"
                                        id="buttonurlone"
                                        class="form-control"
                                        value="{{ $banner->button_url_one }}"
                                        placeholder="https://example.com">

                                    <span class="text-danger small" id="error-buttonurlone"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="buttontxttwo">
                                        Button Text Two
                                    </label>

                                    <input type="text"
                                        name="buttontxttwo"
                                        id="buttontxttwo"
                                        class="form-control"
                                        value="{{ $banner->button_text_two }}"
                                        placeholder="e.g. Contact Us">

                                    <span class="text-danger small" id="error-buttontxttwo"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="buttonurltwo">
                                        Button URL Two
                                    </label>

                                    <input type="text"
                                        name="buttonurltwo"
                                        id="buttonurltwo"
                                        class="form-control"
                                        value="{{ $banner->button_url_two }}"
                                        placeholder="https://example.com">

                                    <span class="text-danger small" id="error-buttonurltwo"></span>
                                </div>

                            </div>

                            <!-- Display Settings -->
                            <h6 class="section-heading mt-4">
                                <i class="fas fa-sliders-h me-2 text-primary"></i>
                                Display Settings
                            </h6>

                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label" for="bannerpage">
                                        Banner Page <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="bannerpage"
                                           id="bannerpage"
                                           class="form-control"
                                           value="{{ $banner->page }}"
                                           placeholder="Enter banner page">

                                    <span class="text-danger small" id="error-bannerpage"></span>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label" for="sortorder">
                                        Sort Order <span class="required">*</span>
                                    </label>

                                    <input type="number"
                                        name="sortorder"
                                        id="sortorder"
                                        class="form-control"
                                        value="{{ $banner->sort_order }}"
                                        placeholder="Enter sort order">

                                    <span class="text-danger small" id="error-sortorder"></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="bannerstatus">
                                        Banner Status <span class="required">*</span>
                                    </label>

                                    <select name="bannerstatus"
                                        id="bannerstatus"
                                        class="form-select">
                                        <option value="1" {{ $banner->status === 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $banner->status === 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>

                                    <span class="text-danger small" id="error-bannerstatus"></span>
                                </div>

                            </div>

                            <!-- Actions -->
                            <div class="form-actions d-flex flex-column flex-sm-row justify-content-end gap-2">

                                <a href="{{ url()->previous() }}"
                                    class="btn btn-cancel text-center">
                                    <i class="fas fa-arrow-left me-1"></i> Cancel
                                </a>

                                <button type="submit"
                                    class="btn btn-create"
                                    id="updateBannerBtn">
                                    <i class="fas fa-plus me-1"></i>
                                    Update Banner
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

        // Banner image preview
        $('#bannerimage').on('change', function() {
            let file = this.files[0];

            if (file) {
                let reader = new FileReader();

                reader.onload = function(e) {
                    $('#imagePreview')
                        .attr('src', e.target.result)
                        .removeClass('d-none');
                };

                reader.readAsDataURL(file);
            } else {
                $('#imagePreview')
                    .attr('src', '')
                    .addClass('d-none');
            }
        });

        // AJAX form submission
        $('#updateBannerForm').on('submit', function(e) {
            e.preventDefault();

            let form = this;
            let formData = new FormData(form);
            let submitBtn = $('#updateBannerBtn');

            $('.text-danger.small').text('');
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            $.ajax({
                url: "{{ route('banner.update', $banner->id) }}",
                type: "POST",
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
                        .html('<i class="fas fa-plus me-1"></i> Update Banner');

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            $('#error-' + field).text(messages[0]);
                        });

                        alertify.set('notifier', 'position', 'top-right');
                        alertify.error('Please fix the errors below.');
                    } else {
                        console.log(xhr.responseJSON || xhr.responseText);
                        alertify.error('Something went wrong. Please try again.');
                    }
                }
            });
        });

        // Clear individual validation error
        $(document).on('input change', '#updateBannerForm input, #updateBannerForm textarea, #updateBannerForm select', function() {
            let fieldName = $(this).attr('name');
            $('#error-' + fieldName).text('');
        });

    });
</script>

@endsection