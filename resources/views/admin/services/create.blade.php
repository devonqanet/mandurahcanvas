@extends('admin.layouts.main')

@section('content')

<section>
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <div>
                <h2 class="fw-bold mb-2">
                    <i class="fa fa-plus-circle text-primary me-2"></i>
                    Add New Service
                </h2>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="fa fa-home me-1"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('services.index') }}" class="text-decoration-none">
                                Services
                            </a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            Add Service
                        </li>
                    </ol>
                </nav>

                <p class="text-muted small mt-2 mb-0">
                    Create one service that can be used across all service areas.
                </p>
            </div>

            <div>
                <a href="{{ route('services.index') }}"
                   class="btn btn-outline-secondary px-4 py-2 shadow-sm">

                    <i class="fa fa-arrow-left me-2"></i>
                    Back to Services

                </a>
            </div>

        </div>

        {{-- Service Form --}}
        <div class="card shadow-sm mt-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fa fa-cog me-2 text-primary"></i>
                    Service Information
                </h5>

                <small class="text-muted">
                    Enter the service details below. This service will be reusable across all areas.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('services.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    @include('admin.services.form', [
                        'service' => null
                    ])

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2 flex-wrap">

                        <a href="{{ route('services.index') }}"
                           class="btn btn-secondary px-4">

                            <i class="fa fa-times me-1"></i>
                            Cancel

                        </a>

                        <button type="submit" class="btn btn-primary px-4">

                            <i class="fa fa-save me-1"></i>
                            Save Service

                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

@endsection


@section('script')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const titleInput = document.querySelector('[name="title"]');
    const slugInput = document.querySelector('[name="slug"]');

    if (!titleInput || !slugInput) {
        return;
    }

    let slugManuallyEdited = slugInput.value.trim() !== '';

    slugInput.addEventListener('input', function () {
        slugManuallyEdited = true;
    });

    titleInput.addEventListener('input', function () {

        if (!slugManuallyEdited) {

            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');

        }

    });

});
</script>

@endsection