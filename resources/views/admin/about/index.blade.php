@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Manage About Us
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
                        <a href="{{ url('/about-us') }}" class="text-decoration-none">
                            Manage About Us
                        </a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('about.update') }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- BANNER -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Banner Section</h5>
            </div>

            <div class="card-body">

                <label>Banner Heading</label>
                <input type="text"
                       name="banner_title"
                       class="form-control mb-3"
                       value="{{ old('banner_title', $about?->banner_title ?? 'About Us') }}">

                <label>Banner Description</label>
                <textarea name="banner_description"
                          id="content-editor"
                          class="form-control mb-3">{{ old('banner_description', $about?->banner_description) }}</textarea>

                <label>Banner Image</label>
                <input type="file"
                       name="banner_image"
                       class="form-control mb-3"
                       accept="image/*">

                @if($about?->banner_image)
                    <img src="{{ asset('images/aboutpage/'.$about->banner_image) }}"
                         width="180"
                         class="img-thumbnail">
                @endif

            </div>
        </div>

        <!-- CONTACT -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Contact Settings</h5>
            </div>

            <div class="card-body">

                <label>Phone Number</label>
                <input type="text"
                       name="phone"
                       class="form-control mb-3"
                       value="{{ old('phone', $about?->phone ?? '0895357000') }}">

                <label>Display Phone</label>
                <input type="text"
                       name="phone_display"
                       class="form-control mb-3"
                       value="{{ old('phone_display', $about?->phone_display ?? '(08) 9535 7000') }}">

                <label>Quote URL</label>
                <input type="url"
                       name="quote_url"
                       class="form-control mb-3"
                       value="{{ old('quote_url', $about?->quote_url) }}">

                <label>Quote Button Text</label>
                <input type="text"
                       name="quote_button_text"
                       class="form-control"
                       value="{{ old('quote_button_text', $about?->quote_button_text ?? 'Online Quote') }}">

            </div>
        </div>

        <!-- WELCOME -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Welcome Section</h5>
            </div>

            <div class="card-body">

                <label>Subtitle</label>
                <input type="text"
                       name="welcome_subtitle"
                       class="form-control mb-3"
                       value="{{ old('welcome_subtitle', $about?->welcome_subtitle ?? 'Mandurah Canvas Industries') }}">

                <label>Heading</label>
                <input type="text"
                       name="welcome_heading"
                       class="form-control mb-3"
                       value="{{ old('welcome_heading', $about?->welcome_heading ?? 'Welcome') }}">

                <label>Established Year</label>
                <input type="text"
                       name="established_year"
                       class="form-control mb-3"
                       value="{{ old('established_year', $about?->established_year ?? '1982') }}">

                <label>Welcome Image</label>
                <input type="file"
                       name="welcome_image"
                       class="form-control mb-3"
                       accept="image/*">

                @if($about?->welcome_image)
                    <img src="{{ asset('images/aboutpage/'.$about->welcome_image) }}"
                         width="180"
                         class="img-thumbnail mb-3">
                @endif

                <label>Paragraphs (one per line)</label>
                <textarea name="welcome_paragraphs"
                          rows="7"
                          id="content-editor-welcome"
                          class="form-control">{{ old('welcome_paragraphs', implode("\n", $about?->welcome_paragraphs ?? [])) }}</textarea>

            </div>
        </div>

        <!-- CUSTOM WORK -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Custom Work Section</h5>
            </div>

            <div class="card-body">

                <label>Subtitle</label>
                <input type="text"
                       name="custom_subtitle"
                       class="form-control mb-3"
                       value="{{ old('custom_subtitle', $about?->custom_subtitle ?? 'Custom Design & Manufacture') }}">

                <label>Heading</label>
                <input type="text"
                       name="custom_heading"
                       class="form-control mb-3"
                       value="{{ old('custom_heading', $about?->custom_heading ?? 'No Job Is Too Hard') }}">

                <label>Description</label>
                <textarea name="custom_description"
                          id="content-editor-customwork"
                          class="form-control mb-3"
                          rows="4">{{ old('custom_description', $about?->custom_description) }}</textarea>

                <label>Main Image</label>
                <input type="file"
                       name="custom_image"
                       class="form-control mb-3"
                       accept="image/*">

                @if($about?->custom_image)
                    <img src="{{ asset('images/aboutpage/'.$about->custom_image) }}"
                         width="180"
                         class="img-thumbnail mb-3">
                @endif

                <label>Small Image</label>
                <input type="file"
                       name="custom_small_image"
                       class="form-control mb-3"
                       accept="image/*">

                @if($about?->custom_small_image)
                    <img src="{{ asset('images/aboutpage/'.$about->custom_small_image) }}"
                         width="180"
                         class="img-thumbnail mb-3">
                @endif

                <label>Bullet Points (one per line)</label>
                <textarea name="custom_bullet_points"
                          id="content-editor-customwork-oneperline"
                          rows="6"
                          class="form-control mb-3">{{ old('custom_bullet_points', implode("\n", $about?->custom_bullet_points ?? [])) }}</textarea>

                <label>Link Text</label>
                <input type="text"
                       name="custom_link_text"
                       class="form-control mb-3"
                       value="{{ old('custom_link_text', $about?->custom_link_text ?? 'See more custom work ideas') }}">

                <label>Link URL</label>
                <input type="text"
                       name="custom_link_url"
                       class="form-control"
                       value="{{ old('custom_link_url', $about?->custom_link_url ?? 'more.html') }}">

            </div>
        </div>

        <!-- WHY CHOOSE US -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Why Choose Us Heading</h5>
            </div>

            <div class="card-body">

                <label>Subtitle</label>
                <input type="text"
                       name="why_subtitle"
                       class="form-control mb-3"
                       value="{{ old('why_subtitle', $about?->why_subtitle ?? 'Why Choose Us') }}">

                <label>Heading</label>
                <input type="text"
                       name="why_heading"
                       class="form-control mb-3"
                       value="{{ old('why_heading', $about?->why_heading ?? 'Why Locals Choose Mandurah Canvas') }}">

                <label>Description</label>
                <textarea name="why_description"
                          id="content-editor-whysection"
                          class="form-control">{{ old('why_description', $about?->why_description) }}</textarea>

            </div>
        </div>

        <!-- SEO -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>SEO Settings</h5>
            </div>

            <div class="card-body">

                <label>Meta Title</label>
                <input type="text"
                       name="meta_title"
                       class="form-control mb-3"
                       value="{{ old('meta_title', $about?->meta_title) }}">

                <label>Meta Description</label>
                <textarea name="meta_description"
                          id="content-editor-meta"
                          class="form-control">{{ old('meta_description', $about?->meta_description) }}</textarea>

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_published"
                           value="1"
                           class="form-check-input"
                           id="is_published"
                           @checked(old('is_published', $about?->is_published ?? true))>

                    <label for="is_published">
                        Publish About Us Page
                    </label>
                </div>

                <button type="submit"
                        class="btn btn-success btn-md float-end">
                    <i class="fas fa-save"></i>
                    Save About Us
                </button>

            </div>
        </div>

    </form>

</div>

@endsection


@section('script')

<script>
    CKEDITOR.replace('content-editor', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });

    CKEDITOR.replace('content-editor-customwork', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });

    CKEDITOR.replace('content-editor-customwork-oneperline', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });

    CKEDITOR.replace('content-editor-whysection', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });

    CKEDITOR.replace('content-editor-meta', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });

    CKEDITOR.replace('content-editor-welcome', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });
</script>

@endsection