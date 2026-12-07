@php
    $servicearea = $servicearea ?? null;
    $folder = $servicearea ? Str::slug($servicearea->title) : null;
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


{{-- BASIC --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Basic Information</h5>
    </div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Area Title *</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $servicearea?->title) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Slug</label>
                <input type="text"
                       name="slug"
                       class="form-control"
                       value="{{ old('slug', $servicearea?->slug) }}">
                <small class="text-muted">Leave blank to generate from the title.</small>
            </div>

            <div class="col-md-6 mb-3">
                <label>Sort Order</label>
                <input type="number"
                       name="sort_order"
                       class="form-control"
                       min="0"
                       value="{{ old('sort_order', $servicearea?->sort_order ?? 0) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="1" @selected(old('status', $servicearea?->status ?? 1) == 1)>Active</option>
                    <option value="0" @selected(old('status', $servicearea?->status ?? 1) == 0)>Inactive</option>
                </select>
            </div>

        </div>
    </div>
</div>


{{-- SEO --}}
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
                   value="{{ old('meta_title', $servicearea?->meta_title) }}">
        </div>

        <div class="mb-3">
            <label>Meta Description</label>
            <textarea name="meta_description"
                      id="editor"
                      class="form-control"
                      rows="3">{{ old('meta_description', $servicearea?->meta_description) }}</textarea>
        </div>
    </div>
</div>


{{-- BANNER --}}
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

            @if($servicearea?->banner_image)
                <img src="{{ asset('images/' . $folder . '/' . $servicearea->banner_image) }}"
                     width="150"
                     class="mt-2 rounded">
            @endif
        </div>

        <div class="mb-3">
            <label>Banner Subtitle</label>
            <input type="text"
                   name="banner_subtitle"
                   class="form-control"
                   value="{{ old('banner_subtitle', $servicearea?->banner_subtitle) }}">
        </div>
    </div>
</div>


{{-- CONTENT --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Area Content</h5>
    </div>

    <div class="card-body">
        <div class="mb-3">
            <label>Main Heading</label>
            <input type="text"
                   name="heading"
                   class="form-control"
                   value="{{ old('heading', $servicearea?->heading) }}">
        </div>

        <div class="mb-3">
            <label>Area Image</label>
            <input type="file"
                   name="area_image"
                   class="form-control"
                   accept="image/*">

            @if($servicearea?->area_image)
                <img src="{{ asset('images/' . $folder . '/' . $servicearea->area_image) }}"
                     width="150"
                     class="mt-2 rounded">
            @endif
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      id="content-editor"
                      class="form-control"
                      rows="8">{{ old('description', $servicearea?->description) }}</textarea>
        </div>
    </div>
</div>
