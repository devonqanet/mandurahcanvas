@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Site Settings - Contact Information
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
                        <a href="{{ url('/site-settings') }}" class="text-decoration-none">
                            Site Settings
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

    <form action="{{ route('site-settings.update') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Site Logo --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Site Logo</h5>
            </div>

            <div class="card-body">


                <div class="mb-3">
                    <label>Header Logo</label>
                    <input type="file" name="header_logo"
                        class="form-control"
                        accept="image/*">
                </div>

                @if($setting->header_logo)
                <img src="{{ asset('images/logo/'.$setting->header_logo) }}"
                    width="250"
                    class="img-thumbnail mt-2">
                @endif
                
                <div class="mb-3">
                    <label>Footer Logo</label>
                    <input type="file" name="footer_logo"
                        class="form-control"
                        accept="image/*">
                </div>

                @if($setting->footer_logo)
                <img src="{{ asset('images/logo/'.$setting->footer_logo) }}"
                    width="250"
                    class="img-thumbnail mt-2">
                @endif
                
                <div class="mb-3">
                    <label>Footer Content</label>
                    <textarea name="footer_content"
                        class="form-control"
                        id="content-editor-footer"
                        rows="3">{{ old('contact_description', $setting->footer_content) }}</textarea>
                </div>

            </div>
        </div>
        
        {{-- Company Information --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Company Information</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label>Company Name</label>
                    <input type="text" name="company_name"
                        class="form-control"
                        value="{{ old('company_name', $setting->company_name) }}">
                </div>

                <div class="mb-3">
                    <label>Address Line 1</label>
                    <input type="text" name="address_line_1"
                        class="form-control"
                        value="{{ old('address_line_1', $setting->address_line_1) }}">
                </div>

                <div class="mb-3">
                    <label>Address Line 2</label>
                    <input type="text" name="address_line_2"
                        class="form-control"
                        value="{{ old('address_line_2', $setting->address_line_2) }}">
                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>City</label>
                        <input type="text" name="city"
                            class="form-control"
                            value="{{ old('city', $setting->city) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>State</label>
                        <input type="text" name="state"
                            class="form-control"
                            value="{{ old('state', $setting->state) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Postcode</label>
                        <input type="text" name="postcode"
                            class="form-control"
                            value="{{ old('postcode', $setting->postcode) }}">
                    </div>

                </div>

                <div class="mb-3">
                    <label>Country</label>
                    <input type="text" name="country"
                        class="form-control"
                        value="{{ old('country', $setting->country) }}">
                </div>

            </div>
        </div>

        {{-- Contact Information --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Contact Information</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label>Phone Number</label>
                    <input type="text" name="phone"
                        class="form-control"
                        value="{{ old('phone', $setting->phone) }}">
                </div>

                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email', $setting->email) }}">
                </div>

                <div class="mb-3">
                    <label>Website URL</label>
                    <input type="url" name="website"
                        class="form-control"
                        value="{{ old('website', $setting->website) }}">
                </div>

                <div class="mb-3">
                    <label>Online Quote / Booking URL</label>
                    <input type="url" name="booking_url"
                        class="form-control"
                        value="{{ old('booking_url', $setting->booking_url) }}">
                </div>
                
                <div class="mb-3">
                    <label>Certificate Image</label>
                    <input type="file" name="certificate_image"
                        class="form-control"
                        accept="image/*">
                </div>

                @if($setting->certificate_image)
                <img src="{{ asset('images/certificate/'.$setting->certificate_image) }}"
                    width="250"
                    class="img-thumbnail mt-2">
                @endif

            </div>
        </div>

        {{-- Social Media --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Social Media Links</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label>Facebook URL</label>
                    <input type="url" name="facebook_url"
                        class="form-control"
                        value="{{ old('facebook_url', $setting->facebook_url) }}">
                </div>

                <div class="mb-3">
                    <label>Instagram URL</label>
                    <input type="url" name="instagram_url"
                        class="form-control"
                        value="{{ old('instagram_url', $setting->instagram_url) }}">
                </div>

            </div>
        </div>

        {{-- Google Map --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Google Map Settings</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label>Google Maps Embed URL</label>

                    <textarea name="google_map_url"
                        class="form-control"
                        rows="3">{{ old('google_map_url', $setting->google_map_url) }}</textarea>

                    <small class="text-muted">
                        Paste the Google Maps Embed URL (not the complete iframe code).
                    </small>
                </div>

                @if($setting->google_map_url)
                <div class="ratio ratio-16x9">
                    <iframe
                        src="{{ $setting->google_map_url }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        width="100%"
                        height="250">
                    </iframe>
                </div>
                @endif

            </div>
        </div>

        {{-- Contact Page Content --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Contact Page Content</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label>Contact Heading</label>
                    <input type="text" name="contact_heading"
                        class="form-control"
                        value="{{ old('contact_heading', $setting->contact_heading) }}">
                </div>

                <div class="mb-3">
                    <label>Contact Description</label>
                    <textarea name="contact_description"
                        class="form-control"
                        id="content-editor"
                        rows="3">{{ old('contact_description', $setting->contact_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Contact Banner Image</label>
                    <input type="file" name="contact_banner"
                        class="form-control"
                        accept="image/*">
                </div>

                @if($setting->contact_banner)
                <img src="{{ asset('images/contactpage/'.$setting->contact_banner) }}"
                    width="250"
                    class="img-thumbnail mt-2">
                @endif

            </div>
        </div>

        <button type="submit" class="btn btn-primary float-end">
            Save Settings
        </button>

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
    
    CKEDITOR.replace('content-editor-footer', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });
</script>

@endsection