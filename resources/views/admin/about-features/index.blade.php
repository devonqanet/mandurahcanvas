@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 mb-4">

        <!-- Page Title & Breadcrumb -->
        <div>
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="fas fa-layer-group fa-lg"></i>
                </div>

                <div>
                    <h2 class="fw-bold mb-1">
                        Manage About Us Features
                    </h2>
                    <p class="text-muted mb-0 small">
                        Manage and organize your Why Choose Us feature cards.
                    </p>
                </div>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"
                        class="text-decoration-none">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ url('/about-us') }}"
                        class="text-decoration-none">
                            About Us
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Manage Features
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Add Feature Button -->
        <div>
            <button class="btn btn-primary px-4 py-2 shadow-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#addFeatureModal">
                <i class="fas fa-plus me-2"></i>
                Add Feature
            </button>
        </div>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FEATURE TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">All Features</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="70">Order</th>
                            <th width="90">Icon</th>
                            <th>Heading</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th width="170">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($features as $feature)

                            <tr>
                                <td>
                                    {{ $feature->sort_order }}
                                </td>

                                <td>
                                    <div class="feature-icon-preview">
                                        <i class="{{ $feature->icon }}"></i>
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        {{ $feature->heading }}
                                    </strong>
                                </td>

                                <td style="max-width:300px">
                                    {{ Str::limit($feature->description, 100) }}
                                </td>

                                <td>
                                    @if($feature->is_active)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        {{-- EDIT BUTTON --}}
                                        <button
                                            class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editFeature{{ $feature->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        {{-- DELETE BUTTON --}}
                                        <form
                                            action="{{ route('about-features.destroy', $feature->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this feature?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                            {{-- EDIT MODAL --}}
                            <div class="modal fade"
                                 id="editFeature{{ $feature->id }}"
                                 tabindex="-1">

                                <div class="modal-dialog modal-lg">

                                    <div class="modal-content">

                                        <form
                                            action="{{ route('about-features.update', $feature->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">

                                                <h5 class="modal-title">
                                                    Edit Feature
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">

                                                    <label class="form-label">
                                                        Font Awesome Icon Class
                                                    </label>

                                                    <input type="text"
                                                           name="icon"
                                                           class="form-control"
                                                           value="{{ $feature->icon }}"
                                                           placeholder="fa-solid fa-scissors">

                                                </div>

                                                <div class="mb-3">

                                                    <label class="form-label">
                                                        Heading
                                                    </label>

                                                    <input type="text"
                                                           name="heading"
                                                           class="form-control"
                                                           value="{{ $feature->heading }}"
                                                           required>

                                                </div>

                                                <div class="mb-3">

                                                    <label class="form-label">
                                                        Description
                                                    </label>

                                                    <textarea name="description"
                                                              class="form-control"
                                                              rows="4"
                                                              required>{{ $feature->description }}</textarea>

                                                </div>

                                                <div class="mb-3">

                                                    <label class="form-label">
                                                        Display Order
                                                    </label>

                                                    <input type="number"
                                                           name="sort_order"
                                                           class="form-control"
                                                           min="0"
                                                           value="{{ $feature->sort_order }}">

                                                </div>

                                                <div class="form-check">

                                                    <input type="checkbox"
                                                           name="is_active"
                                                           value="1"
                                                           class="form-check-input"
                                                           id="active{{ $feature->id }}"
                                                           @checked($feature->is_active)>

                                                    <label class="form-check-label"
                                                           for="active{{ $feature->id }}">
                                                        Active
                                                    </label>

                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Cancel
                                                </button>

                                                <button type="submit"
                                                        class="btn btn-success">
                                                    Update Feature
                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center py-5">
                                    <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                                    <p class="mb-0">
                                        No features found. Add your first feature.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


{{-- ADD FEATURE MODAL --}}
<div class="modal fade" id="addFeatureModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="{{ route('about-features.store') }}"
                  method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Add New Feature
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Font Awesome Icon Class
                        </label>

                        <input type="text"
                               name="icon"
                               class="form-control"
                               placeholder="fa-solid fa-scissors">

                        <small class="text-muted">
                            Example: fa-solid fa-sun
                        </small>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Heading
                        </label>

                        <input type="text"
                               name="heading"
                               class="form-control"
                               placeholder="Every Stitch In-House"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Enter feature description..."
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Display Order
                        </label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               value="0"
                               min="0">

                    </div>

                    <div class="form-check">

                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="form-check-input"
                               id="newActive"
                               checked>

                        <label class="form-check-label"
                               for="newActive">
                            Active
                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Save Feature
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<style>
    .feature-icon-preview {
        width: 45px;
        height: 45px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #eef5fa;
        border-radius: 8px;
        color: #245477;
        font-size: 20px;
    }

    .table th {
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }
</style>

@endsection
