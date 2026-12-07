@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
        <div>
            <h2 class="fw-bold mb-2">Manage Gallery Images</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            <i class="fa fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Manage Gallery Images
                    </li>
                </ol>
            </nav>
        </div>

        <div>
            <a href="{{ route('gallery-images.create') }}"
                class="btn btn-primary px-4 py-2 shadow-sm">
                <i class="fa fa-plus me-2"></i>
                Upload Gallery Images
            </a>
        </div>

    </div>

    <!-- <div class="d-flex justify-content-between mb-4">

        <h3>Gallery Images</h3>

        <a href="{{ route('gallery-images.create') }}"
            class="btn btn-primary">
            + Upload Images
        </a>

    </div> -->

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <!-- Category Filter -->

    <form method="GET" class="mb-4">

        <div class="row">

            <div class="col-md-4">

                <select name="category_id" class="form-select">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected(request('category_id')==$category->id)>

                        {{ $category->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-2">
                <button class="btn btn-dark">Filter</button>
            </div>

        </div>

    </form>

    <!-- Images Grid -->

    <div class="row" id="sortable-gallery">

        @foreach($images as $image)

        <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3"
            data-id="{{ $image->id }}">

            <div class="card h-100 shadow-sm">

                <img src="{{ asset('images/'.$image->category->name.' '.'gallery'.'/'.$image->image) }}"
                    class="gallery-thumbnail"
                    alt="{{ $image->alt_text }}"
                    loading="lazy">

                <div class="card-body p-2">

                    <h6 class="small fw-bold mb-1">
                        {{ $image->category->name }}
                    </h6>

                    <p class="small text-muted mb-2">
                        {{ $image->alt_text }}
                    </p>

                    <div class="d-flex flex-wrap gap-1">

                        <form method="POST"
                            action="{{ route('gallery-images.status', $image->id) }}">
                            @csrf
                            @method('PATCH')

                            <button class="btn btn-sm {{ $image->status ? 'btn-success' : 'btn-secondary' }}">
                                {{ $image->status ? 'Active' : 'Inactive' }}
                            </button>
                        </form>

                        <a href="{{ route('gallery-images.edit', $image->id) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form method="POST"
                            action="{{ route('gallery-images.destroy', $image->id) }}"
                            onsubmit="return confirm('Delete this image?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>

                    </div>

                    <div class="text-muted mt-2" style="font-size:11px;">
                        <i class="fa fa-arrows-alt"></i> Drag to reorder
                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    {{ $images->links() }}

</div>

@endsection


@section('script')

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const gallery = document.getElementById('sortable-gallery');

        if (!gallery) return;

        new Sortable(gallery, {
            animation: 150,

            onEnd: function() {

                const ids = Array.from(
                    gallery.querySelectorAll('[data-id]')
                ).map(item => item.dataset.id);

                fetch("{{ route('gallery-images.sort') }}", {

                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },

                        body: JSON.stringify({
                            ids: ids
                        })

                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Sort failed');
                        return response.json();
                    })
                    .then(data => {
                        console.log(data.message);
                    })
                    .catch(error => {
                        alert('Unable to save image order.');
                        window.location.reload();
                    });

            }

        });

    });
</script>

@endsection