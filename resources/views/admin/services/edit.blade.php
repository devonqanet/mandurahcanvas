@extends('admin.layouts.main')

@section('content')

<section>
    <div class="container-fluid">

        {{-- PAGE HEADER --}}

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <div>
                <h2 class="fw-bold mb-2">
                    <i class="fa fa-edit text-primary me-2"></i>
                    Edit Service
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
                            {{ $service->title }}
                        </li>

                    </ol>
                </nav>

                <p class="text-muted small mt-2 mb-0">
                    Manage your service information, gallery, FAQs and projects.
                    This service can be reused across all service areas.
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


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- VALIDATION ERRORS --}}

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- UPDATE SERVICE INFORMATION --}}

        <div class="card shadow-sm mt-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa fa-cog text-primary me-2"></i>
                    Service Information
                </h5>
            </div>

            <div class="card-body">

                <form action="{{ route('services.update', $service) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    @include('admin.services.form', [
                        'service' => $service
                    ])

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('services.index') }}"
                           class="btn btn-secondary px-4">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-save me-1"></i>
                            Update Service
                        </button>

                    </div>

                </form>

            </div>
        </div>


        {{-- GALLERY IMAGE DELETE FORMS --}}

        @foreach($service->images as $image)

            <form id="delete-image-{{ $image->id }}"
                  action="{{ route('images.destroy', $image) }}"
                  method="POST"
                  class="d-none">

                @csrf
                @method('DELETE')

            </form>

        @endforeach


        <hr class="my-5">


        {{-- FAQ MANAGEMENT --}}

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h4 class="fw-bold mb-0">
                    <i class="fa fa-question-circle text-primary me-2"></i>
                    Manage FAQs
                </h4>
            </div>

            <div class="card-body">

                {{-- ADD FAQ --}}

                <h6 class="fw-bold mb-3">Add New FAQ</h6>

                <form action="{{ route('faqs.store', $service) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">Question</label>

                        <input type="text"
                               name="question"
                               class="form-control"
                               placeholder="Enter FAQ question"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Answer</label>

                        <textarea name="answer"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter FAQ answer"
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Sort Order</label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               value="0"
                               min="0">

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-plus me-1"></i>
                        Add FAQ
                    </button>

                </form>


                <hr class="my-4">


                {{-- EXISTING FAQS --}}

                <h6 class="fw-bold mb-3">
                    Existing FAQs ({{ $service->faqs->count() }})
                </h6>

                @forelse($service->faqs as $faq)

                    <div class="border rounded p-3 mb-3">

                        <form action="{{ route('faqs.update', $faq) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">Question</label>

                                <input type="text"
                                       name="question"
                                       class="form-control"
                                       value="{{ $faq->question }}"
                                       required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Answer</label>

                                <textarea name="answer"
                                          class="form-control"
                                          rows="3"
                                          required>{{ $faq->answer }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Sort Order</label>

                                <input type="number"
                                       name="sort_order"
                                       class="form-control"
                                       value="{{ $faq->sort_order }}"
                                       min="0">

                            </div>

                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="fa fa-save me-1"></i>
                                Update FAQ
                            </button>

                        </form>


                        <form action="{{ route('faqs.destroy', $faq) }}"
                              method="POST"
                              class="mt-2"
                              onsubmit="return confirm('Delete this FAQ?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fa fa-trash me-1"></i>
                                Delete FAQ
                            </button>

                        </form>

                    </div>

                @empty

                    <div class="alert alert-light border text-center">
                        No FAQs added yet.
                    </div>

                @endforelse

            </div>

        </div>


        {{-- BEFORE AND AFTER MANAGEMENT --}}

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white py-3">

                <h4 class="fw-bold mb-0">
                    <i class="fa fa-images text-primary me-2"></i>
                    Before & After Projects
                </h4>

            </div>

            <div class="card-body">

                {{-- ADD PROJECT --}}

                <h6 class="fw-bold mb-3">Add New Project</h6>

                <form action="{{ route('before-after.store', $service) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">Project Title</label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               placeholder="Enter project title">

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Before Image</label>

                            <input type="file"
                                   name="before_image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">After Image</label>

                            <input type="file"
                                   name="after_image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-plus me-1"></i>
                        Add Project
                    </button>

                </form>


                <hr class="my-4">


                {{-- EXISTING PROJECTS --}}

                <h6 class="fw-bold mb-3">
                    Existing Projects ({{ $service->beforeAfters->count() }})
                </h6>

                <div class="row">

                    @forelse($service->beforeAfters as $item)

                        <div class="col-lg-6 col-xl-4 mb-4">

                            <div class="card border h-100">

                                <div class="card-body">

                                    <h6 class="fw-bold mb-3">
                                        {{ $item->title ?: 'Untitled Project' }}
                                    </h6>

                                    <div class="row">

                                        <div class="col-6">

                                            <img
                                                src="{{ asset('images/' . Str::slug($service->title) . '/' . $item->before_image) }}"
                                                class="img-fluid rounded"
                                                style="width:100%; height:150px; object-fit:cover;"
                                                alt="Before">

                                            <small class="d-block text-center mt-2 fw-bold">
                                                Before
                                            </small>

                                        </div>

                                        <div class="col-6">

                                            <img
                                                src="{{ asset('images/' . Str::slug($service->title) . '/' . $item->after_image) }}"
                                                class="img-fluid rounded"
                                                style="width:100%; height:150px; object-fit:cover;"
                                                alt="After">

                                            <small class="d-block text-center mt-2 fw-bold">
                                                After
                                            </small>

                                        </div>

                                    </div>


                                    <form
                                        action="{{ route('before-after.destroy', $item) }}"
                                        method="POST"
                                        class="mt-3"
                                        onsubmit="return confirm('Are you sure you want to delete this project?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm w-100">

                                            <i class="fa fa-trash me-1"></i>
                                            Delete Project

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-light border text-center">
                                No Before & After projects added yet.
                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>
</section>

@endsection


@section('script')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Automatically generate slug from service title

    const titleInput = document.querySelector('[name="title"]');
    const slugInput = document.querySelector('[name="slug"]');

    if (titleInput && slugInput) {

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

    }

});
</script>

@endsection