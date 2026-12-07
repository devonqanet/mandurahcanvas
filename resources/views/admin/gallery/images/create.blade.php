@extends('admin.layouts.main')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Upload Gallery Images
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
                        <a href="{{ route('gallery-images.index') }}" class="text-decoration-none">
                            Gallery Images
                        </a>
                    </li>
                </ol>
            </nav>

            <p class="text-muted small mt-2 mb-0">
                Update and manage your Upload Gallery Images information.
            </p>
        </div>

        <div>
            <a href="{{ route('gallery-images.index') }}"
                class="btn btn-outline-secondary px-4 py-2 shadow-sm">
                <i class="fa fa-arrow-left me-2"></i>
                Back to Gallery Images
            </a>
        </div>

    </div>

    <div class="card">

        <div class="card-body">

            <form method="POST"
                action="{{ route('gallery-images.store') }}"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label>Select Category</label>

                    <select name="category_id"
                        class="form-select"
                        required>

                        <option value="">Choose Category</option>

                        @foreach($categories as $category)

                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label>Select Multiple Images</label>

                    <input type="file"
                        name="images[]"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        required>

                    <small class="text-muted">
                        JPG, PNG, WEBP. Maximum 5MB per image, up to 50 images per upload.
                    </small>

                </div>

                <button class="btn btn-primary float-end">
                    Upload Images
                </button>

            </form>

        </div>

    </div>

</div>

@endsection