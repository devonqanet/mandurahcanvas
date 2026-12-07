@php
    $service = $service ?? null;
    $serviceareas = $serviceareas ?? [];
    $editing = (bool) $service;

    $selectedArea = old('service_area_id', $service?->service_area_id);
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- BASIC INFORMATION --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Basic Information</h5>
    </div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Service Title *</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $service?->title) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Slug</label>
                <input type="text"
                       name="slug"
                       class="form-control"
                       value="{{ old('slug', $service?->slug) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Sort Order</label>
                <input type="number"
                       name="sort_order"
                       class="form-control"
                       min="0"
                       value="{{ old('sort_order', $service?->sort_order ?? 0) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Service Icon</label>
                <input type="text"
                       name="icon"
                       class="form-control"
                       value="{{ old('icon', $service?->icon) }}"
                       placeholder="fa-solid fa-house">
            </div>

            {{-- SERVICE AVAILABILITY --}}
            <div class="col-md-6 mb-3">
                <label>Service Availability *</label>

                <select name="service_area_id" class="form-select">

                    <option value=""
                        @selected($selectedArea === null || $selectedArea === '')>
                        All Service Areas (Global Service)
                    </option>

                    @foreach($serviceareas as $id => $areaTitle)
                        <option value="{{ $id }}"
                            @selected((string) $selectedArea === (string) $id)>
                            {{ $areaTitle }} Only
                        </option>
                    @endforeach

                </select>

                <small class="text-muted">
                    Select All Service Areas to display this service
                    in Mandurah, Dawesville, Rockingham and all other
                    service areas without creating duplicate services.
                </small>
            </div>

            <div class="col-md-6 mb-3">
                <label>Status</label>

                <select name="status" class="form-select">
                    <option value="1"
                        @selected(old('status', $service?->status ?? 1) == 1)>
                        Active
                    </option>

                    <option value="0"
                        @selected(old('status', $service?->status ?? 1) == 0)>
                        Inactive
                    </option>
                </select>
            </div>

        </div>
    </div>
</div>

{{-- SEO INFORMATION --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>SEO Information</h5>
    </div>

    <div class="card-body">

        <div class="mb-3">
            <label>Meta Title</label>
            <input type="text"
                   name="meta_title"
                   class="form-control"
                   value="{{ old('meta_title', $service?->meta_title) }}">
        </div>

        <div class="mb-3">
            <label>Meta Description</label>
            <textarea name="meta_description"
                      id="editor"
                      class="form-control"
                      rows="3">{{ old('meta_description', $service?->meta_description) }}</textarea>
        </div>

    </div>
</div>

{{-- BANNER SETTINGS --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Banner Settings</h5>
    </div>

    <div class="card-body">

        <div class="mb-3">
            <label>Banner Image</label>

            <input type="file"
                   name="banner_image"
                   class="form-control"
                   accept="image/*">

            @if($service?->banner_image)
                <img src="{{ asset('images/' . Str::slug($service->title) . '/' . $service->banner_image) }}"
                     width="150"
                     class="mt-2"
                     alt="Banner">
            @endif
        </div>

        <div class="mb-3">
            <label>Banner Subtitle</label>
            <input type="text"
                   name="banner_subtitle"
                   class="form-control"
                   value="{{ old('banner_subtitle', $service?->banner_subtitle) }}">
        </div>

    </div>
</div>

{{-- SERVICE CONTENT --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Service Content</h5>
    </div>

    <div class="card-body">

        <div class="mb-3">
            <label>Main Heading</label>
            <input type="text"
                   name="heading"
                   class="form-control"
                   value="{{ old('heading', $service?->heading) }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      id="content-editor"
                      class="form-control"
                      rows="8">{{ old('description', $service?->description) }}</textarea>
        </div>

    </div>
</div>

{{-- GALLERY --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Gallery Images</h5>
    </div>

    <div class="card-body">

        <label>Upload Multiple Images</label>

        <input type="file"
               name="gallery[]"
               class="form-control"
               multiple
               accept="image/*">

        <small class="text-muted">
            You can select multiple images.
        </small>

        @if($editing && $service->images->count())
            <div class="row mt-3">

                @foreach($service->images as $image)
                    <div class="col-md-3 mb-3">

                        <img src="{{ asset('images/' . Str::slug($service->title) . '/' . $image->image) }}"
                             class="img-fluid rounded"
                             style="height:100px;width:100%;object-fit:cover"
                             alt="Gallery image">

                        <button type="submit"
                                form="delete-image-{{ $image->id }}"
                                class="btn btn-sm btn-danger w-100 mt-2"
                                onclick="return confirm('Delete image?')">
                            Delete Image
                        </button>

                    </div>
                @endforeach

            </div>
        @endif

    </div>
</div>

{{-- SECTION VISIBILITY --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Display Sections</h5>
    </div>

    <div class="card-body">

        @foreach([
            'show_gallery' => 'Show Gallery',
            'show_faq' => 'Show FAQs',
            'show_before_after' => 'Show Before & After',
            'show_related' => 'Show Related Services'
        ] as $field => $label)

            <div class="form-check mb-2">

                <input type="hidden"
                       name="{{ $field }}"
                       value="0">

                <input type="checkbox"
                       name="{{ $field }}"
                       value="1"
                       class="form-check-input"
                       id="{{ $field }}"
                       @checked(old($field, $service?->$field ?? true))>

                <label class="form-check-label" for="{{ $field }}">
                    {{ $label }}
                </label>

            </div>

        @endforeach

    </div>
</div>