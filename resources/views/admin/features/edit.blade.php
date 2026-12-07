@extends('admin.layouts.main')

@section('content')

<style>
    .feature-page {
        background: #f4f7fb;
        min-height: 100vh;
        padding: 40px 15px;
    }

    .feature-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
    }

    .feature-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        padding: 22px 28px;
    }

    .feature-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .feature-header p {
        font-size: 13px;
        margin: 5px 0 0;
        opacity: .85;
    }

    .feature-body {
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
        .feature-body {
            padding: 20px 16px;
        }

        .feature-header {
            padding: 20px;
        }
    }
</style>

<section class="feature-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="card feature-card">

                    <div class="feature-header">
                        <h5><i class="fas fa-image me-2"></i>Update feature</h5>
                        <p>Update feature information, upload an image and configure action buttons.</p>

                        <a href="{{ route('feature.index') }}" class="btn btn-warning btn-sm float-end">Back</a>
                    </div>

                    <div class="card-body feature-body">

                        <form action=""
                            method=""
                            enctype="multipart/form-data"
                            id="updatefeatureForm">
                            @method('PUT')
                            @csrf

                            <!-- Basic Information -->
                            <h6 class="section-heading">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Basic Information
                            </h6>

                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label" for="featureicon">
                                        feature Icon <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="featureicon"
                                           id="featureicon"
                                           class="form-control"
                                           placeholder="Enter feature Icon"
                                           value="{{ $feature->icon }}" />

                                    <span class="text-danger small" id="error-featureicon"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="featuretitle">
                                        feature Title <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="featuretitle"
                                           id="featuretitle"
                                           class="form-control"
                                           placeholder="Enter feature title"
                                           value="{{ $feature->title }}" />

                                    <span class="text-danger small" id="error-featuretitle"></span>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="featuredesc">
                                        feature Description <span class="required">*</span>
                                    </label>

                                    <textarea name="featuredesc"
                                              id="content-editor"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Enter feature description">{{ $feature->description }}</textarea>

                                    <span class="text-danger small" id="error-featuredesc"></span>
                                </div>

                            </div>

                            <!-- Display Settings -->
                            <h6 class="section-heading mt-4">
                                <i class="fas fa-sliders-h me-2 text-primary"></i>
                                Display Settings
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label" for="featurestatus">
                                        feature Status <span class="required">*</span>
                                    </label>

                                    <select name="featurestatus"
                                        id="featurestatus"
                                        class="form-select">
                                        <option value="1" {{ $feature->status === 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $feature->status === 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>

                                    <span class="text-danger small" id="error-featurestatus"></span>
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
                                    id="updatefeatureBtn">
                                    <i class="fas fa-plus me-1"></i>
                                    Update feature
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

        // feature image preview
        $('#featureimage').on('change', function() {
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
        $('#updatefeatureForm').on('submit', function(e) {
        
            e.preventDefault();
        
            let form = this;
            let formData = new FormData(form);
            let submitBtn = $('#updatefeatureBtn');
        
            // Laravel method spoofing
            formData.set('_method', 'PUT');
        
            // Update CKEditor content
            for (let instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        
            // Recreate FormData after updating CKEditor
            formData = new FormData(form);
            formData.set('_method', 'PUT');
        
            $('.text-danger.small').text('');
        
            $.ajax({
                url: "{{ route('feature.update', $feature->id) }}",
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
                        .html('<i class="fas fa-plus me-1"></i> Update Feature');
        
                    if (xhr.status === 422) {
        
                        let errors = xhr.responseJSON.errors;
        
                        $.each(errors, function(field, messages) {
                            $('#error-' + field).text(messages[0]);
                        });
        
                        alertify.error('Please fix the errors below.');
        
                    } else {
                        console.log(xhr.responseJSON || xhr.responseText);
                        alertify.error('Something went wrong. Please try again.');
                    }
                }
            });
        });

        // Clear individual validation error
        $(document).on('input change', '#updatefeatureForm input, #updatefeatureForm textarea, #updatefeatureForm select', function() {
            let fieldName = $(this).attr('name');
            $('#error-' + fieldName).text('');
        });

    });
</script>

@endsection