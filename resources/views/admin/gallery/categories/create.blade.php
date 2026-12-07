@extends('admin.layouts.main')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Add Gallery Category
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
                        <a href="{{ route('gallery-categories.index') }}" class="text-decoration-none">
                            Gallery Category
                        </a>
                    </li>
                </ol>
            </nav>

            <p class="text-muted small mt-2 mb-0">
                Update and manage your Gallery Category information.
            </p>
        </div>

        <div>
            <a href="{{ route('gallery-categories.index') }}"
            class="btn btn-outline-secondary px-4 py-2 shadow-sm">
                <i class="fa fa-arrow-left me-2"></i>
                Back to Gallery Category
            </a>
        </div>

    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                action="{{ route('gallery-categories.store') }}">

                @csrf

                <div class="mb-3">
                    <label>Category Name</label>

                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required>
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Status</label>

                    <select name="status" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="float-end">
                    <button class="btn btn-primary">Save Category</button>

                    <a href="{{ route('gallery-categories.index') }}"
                        class="btn btn-secondary">
                        Back
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection