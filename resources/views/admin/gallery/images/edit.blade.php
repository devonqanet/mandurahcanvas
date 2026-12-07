@extends('admin.layouts.main')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Edit Gallery Images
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
                action="{{ route('gallery-images.update', $gallery_image->id) }}"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Current Image</label>

                    <div>
                        <img src="{{ asset('images/'.$gallery_image->category->name.' '.'gallery'.'/'.$gallery_image->image) }}"
                            width="250"
                            class="img-thumbnail">
                    </div>

                </div>

                <div class="mb-3">

                    <label>Change Image</label>

                    <input type="file"
                        name="image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                </div>

                <div class="mb-3">

                    <label>Category</label>

                    <select name="category_id" class="form-select">

                        @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected($gallery_image->category_id == $category->id)>

                            {{ $category->name }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label>Alt Text</label>

                    <input type="text"
                        name="alt_text"
                        class="form-control"
                        value="{{ $gallery_image->alt_text }}">

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-select">

                        <option value="1"
                            @selected($gallery_image->status)>
                            Active
                        </option>

                        <option value="0"
                            @selected(!$gallery_image->status)>
                            Inactive
                        </option>

                    </select>

                </div>

                <button class="btn btn-primary float-end">
                    Update Image
                </button>

            </form>

        </div>

    </div>

</div>

@endsection