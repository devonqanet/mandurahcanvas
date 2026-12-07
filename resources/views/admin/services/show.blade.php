@extends('admin.layouts.main')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Service Details</h3>
            <p class="text-muted mb-0">View complete service information</p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Edit Service
            </a>

        </div>
    </div>


    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">

            {{-- SERVICE OVERVIEW --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start mb-3">

                        <div>

                            <span class="badge bg-primary-subtle text-primary mb-2">
                                Service Information
                            </span>

                            <h4 class="fw-bold mb-1">
                                {{ $service->title }}
                            </h4>

                            @if($service->icon)
                                <div class="text-muted mt-2">
                                    <i class="{{ $service->icon }} me-2"></i>
                                    {{ $service->icon }}
                                </div>
                            @endif

                        </div>

                        @if($service->status)
                            <span class="badge bg-success px-3 py-2">Active</span>
                        @else
                            <span class="badge bg-danger px-3 py-2">Inactive</span>
                        @endif

                    </div>

                    <hr>

                    <h6 class="fw-semibold mb-2">Main Heading</h6>

                    <p class="text-muted">
                        {{ $service->heading ?: 'No heading available.' }}
                    </p>

                    <h6 class="fw-semibold mb-2">Description</h6>

                    <div class="text-muted" style="line-height:1.8;">

                        @if($service->description)

                            {!! app(\App\Services\HtmlSanitizer::class)->sanitize($service->description) !!}

                        @else

                            No description available.

                        @endif

                    </div>

                </div>

            </div>


            {{-- SERVICE BANNER --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Banner Information</h5>
                </div>

                <div class="card-body p-4">

                    @if($service->banner_image)

                        <img
                            src="{{ asset('images/' . Str::slug($service->title) . '/' . $service->banner_image) }}"
                            class="img-fluid rounded-3 mb-3"
                            style="max-height:300px;width:100%;object-fit:cover;"
                            alt="{{ $service->title }}">

                    @else

                        <div class="bg-light rounded-3 text-center py-5">
                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No banner image available</p>
                        </div>

                    @endif

                    <div class="mt-3">

                        <small class="text-muted d-block mb-1">
                            Banner Subtitle
                        </small>

                        <p class="mb-0">
                            {{ $service->banner_subtitle ?: 'No subtitle available.' }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- GALLERY --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold mb-0">
                        Gallery Images
                        <span class="badge bg-secondary">
                            {{ $service->images->count() }}
                        </span>
                    </h5>

                </div>

                <div class="card-body p-4">

                    @if($service->images->count())

                        <div class="row">

                            @foreach($service->images as $image)

                                <div class="col-md-4 col-sm-6 mb-3">

                                    <img
                                        src="{{ asset('images/' . Str::slug($service->title) . '/' . $image->image) }}"
                                        class="img-fluid rounded"
                                        style="height:150px;width:100%;object-fit:cover;"
                                        alt="{{ $image->alt_text ?? $service->title }}">

                                </div>

                            @endforeach

                        </div>

                    @else

                        <p class="text-muted mb-0">
                            No gallery images available.
                        </p>

                    @endif

                </div>

            </div>


            {{-- FAQS --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold mb-0">
                        FAQs
                        <span class="badge bg-secondary">
                            {{ $service->faqs->count() }}
                        </span>
                    </h5>

                </div>

                <div class="card-body p-4">

                    @forelse($service->faqs as $faq)

                        <div class="border rounded p-3 mb-3">

                            <h6 class="fw-bold">
                                {{ $faq->question }}
                            </h6>

                            <p class="text-muted mb-0">
                                {{ $faq->answer }}
                            </p>

                        </div>

                    @empty

                        <p class="text-muted mb-0">
                            No FAQs available.
                        </p>

                    @endforelse

                </div>

            </div>


            {{-- BEFORE AFTER --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold mb-0">
                        Before & After Projects
                        <span class="badge bg-secondary">
                            {{ $service->beforeAfters->count() }}
                        </span>
                    </h5>

                </div>

                <div class="card-body p-4">

                    @forelse($service->beforeAfters as $item)

                        <div class="border rounded p-3 mb-3">

                            <h6 class="fw-bold mb-3">
                                {{ $item->title ?: 'Untitled Project' }}
                            </h6>

                            <div class="row">

                                <div class="col-6">

                                    <img
                                        src="{{ asset('images/' . Str::slug($service->title) . '/' . $item->before_image) }}"
                                        class="img-fluid rounded"
                                        style="width:100%;height:180px;object-fit:cover;"
                                        alt="Before">

                                    <small class="text-muted d-block mt-2">
                                        Before
                                    </small>

                                </div>

                                <div class="col-6">

                                    <img
                                        src="{{ asset('images/' . Str::slug($service->title) . '/' . $item->after_image) }}"
                                        class="img-fluid rounded"
                                        style="width:100%;height:180px;object-fit:cover;"
                                        alt="After">

                                    <small class="text-muted d-block mt-2">
                                        After
                                    </small>

                                </div>

                            </div>

                        </div>

                    @empty

                        <p class="text-muted mb-0">
                            No before and after projects available.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">

            {{-- SERVICE SUMMARY --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Service Summary</h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Service ID
                        </small>

                        <h6 class="fw-semibold">#{{ $service->id }}</h6>

                    </div>

                    <hr>

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Service Name
                        </small>

                        <h6 class="fw-semibold">
                            {{ $service->title }}
                        </h6>

                    </div>

                    <hr>

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Slug
                        </small>

                        <h6 class="fw-semibold text-break">
                            {{ $service->slug }}
                        </h6>

                    </div>

                    <hr>

                    {{-- SERVICE AREA --}}
                    <div class="mb-3">

                        <small class="text-muted d-block mb-2">
                            Service Availability
                        </small>

                        @if(!$service->service_area_id)

                            <span class="badge bg-success px-3 py-2">
                                <i class="fas fa-globe me-1"></i>
                                All Service Areas
                            </span>

                            <p class="text-muted small mt-2 mb-0">
                                This service is available across all service areas.
                            </p>

                        @else

                            <span class="badge bg-primary px-3 py-2">
                                {{ $service->serviceArea?->title ?? 'Assigned Area' }}
                            </span>

                            <p class="text-muted small mt-2 mb-0">
                                This service is assigned to one service area only.
                            </p>

                        @endif

                    </div>

                    <hr>

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Sort Order
                        </small>

                        <h6 class="fw-semibold">
                            {{ $service->sort_order ?? 0 }}
                        </h6>

                    </div>

                    <hr>

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Status
                        </small>

                        @if($service->status)

                            <span class="text-success fw-semibold">
                                <i class="fas fa-check-circle me-1"></i>
                                Active
                            </span>

                        @else

                            <span class="text-danger fw-semibold">
                                <i class="fas fa-times-circle me-1"></i>
                                Inactive
                            </span>

                        @endif

                    </div>

                    <hr>

                    <div class="mb-3">

                        <small class="text-muted d-block mb-1">
                            Created At
                        </small>

                        <h6 class="fw-semibold">
                            {{ $service->created_at?->format('d M, Y') ?? 'N/A' }}
                        </h6>

                    </div>

                    <hr>

                    <div>

                        <small class="text-muted d-block mb-1">
                            Last Updated
                        </small>

                        <h6 class="fw-semibold">
                            {{ $service->updated_at?->format('d M, Y') ?? 'N/A' }}
                        </h6>

                    </div>

                </div>

            </div>


            {{-- SEO SUMMARY --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">SEO Information</h5>
                </div>

                <div class="card-body p-4">

                    <small class="text-muted d-block mb-1">
                        Meta Title
                    </small>

                    <p class="fw-semibold">
                        {{ $service->meta_title ?: 'Not configured' }}
                    </p>

                    <hr>

                    <small class="text-muted d-block mb-1">
                        Meta Description
                    </small>

                    <p class="text-muted mb-0">
                        {{ $service->meta_description ?: 'Not configured' }}
                    </p>

                </div>

            </div>


            {{-- SECTION VISIBILITY --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Display Settings</h5>
                </div>

                <div class="card-body p-4">

                    @foreach([
                        'show_gallery' => 'Gallery',
                        'show_faq' => 'FAQs',
                        'show_before_after' => 'Before & After',
                        'show_related' => 'Related Services'
                    ] as $field => $label)

                        <div class="d-flex justify-content-between mb-3">

                            <span>{{ $label }}</span>

                            @if($service->$field)
                                <span class="text-success">
                                    <i class="fas fa-check-circle"></i> Enabled
                                </span>
                            @else
                                <span class="text-danger">
                                    <i class="fas fa-times-circle"></i> Disabled
                                </span>
                            @endif

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- QUICK ACTIONS --}}
            <div class="card border-0 shadow-sm rounded-3">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Quick Actions
                    </h5>

                    <a href="{{ route('services.edit', $service->id) }}"
                       class="btn btn-primary w-100 mb-2">

                        <i class="fas fa-edit me-2"></i>
                        Edit Service

                    </a>

                    <form action="{{ route('services.destroy', $service->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this service?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger w-100">

                            <i class="fas fa-trash me-2"></i>
                            Delete Service

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection