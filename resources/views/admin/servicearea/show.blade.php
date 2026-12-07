@extends('admin.layouts.main')

@section('content')
@php $folder = Str::slug($servicearea->title); @endphp

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">{{ $servicearea->title }}</h4>
        <div>
            <a href="{{ route('service.area.edit', $servicearea) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('service.area.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    {{-- BASIC --}}
    <div class="card mb-4">
        <div class="card-header"><h5>Basic Information</h5></div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr><th width="200">Title</th><td>{{ $servicearea->title }}</td></tr>
                <tr><th>Slug</th><td>{{ $servicearea->slug }}</td></tr>
                <tr><th>Sort Order</th><td>{{ $servicearea->sort_order }}</td></tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($servicearea->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- SEO --}}
    <div class="card mb-4">
        <div class="card-header"><h5>SEO Information</h5></div>
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr><th width="200">Meta Title</th><td>{{ $servicearea->meta_title ?: '—' }}</td></tr>
                <tr><th>Meta Description</th><td>{!! $servicearea->meta_description ?: '—' !!}</td></tr>
            </table>
        </div>
    </div>

    {{-- BANNER --}}
    <div class="card mb-4">
        <div class="card-header"><h5>Banner</h5></div>
        <div class="card-body">
            @if($servicearea->banner_image)
                <img src="{{ asset('images/' . $folder . '/' . $servicearea->banner_image) }}"
                     class="img-fluid rounded mb-3"
                     style="max-height:250px">
            @else
                <p class="text-muted">No banner image.</p>
            @endif

            <p class="mb-0"><strong>Subtitle:</strong> {{ $servicearea->banner_subtitle ?: '—' }}</p>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="card mb-4">
        <div class="card-header"><h5>Area Content</h5></div>
        <div class="card-body">
            @if($servicearea->heading)
                <h4>{{ $servicearea->heading }}</h4>
            @endif

            @if($servicearea->area_image)
                <img src="{{ asset('images/' . $folder . '/' . $servicearea->area_image) }}"
                     class="img-fluid rounded mb-3"
                     style="max-height:250px">
            @endif

            <div>{!! $servicearea->description !!}</div>
        </div>
    </div>

</div>
@endsection
