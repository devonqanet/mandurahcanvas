@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">Manage Services</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            <i class="fa fa-home me-1"></i> Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Manage Services
                    </li>
                </ol>
            </nav>
        </div>

        <div>
            <a href="{{ route('services.create') }}"
               class="btn btn-primary px-4 py-2 shadow-sm">
                <i class="fa fa-plus me-2"></i>
                Add New Service
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="card mt-3">

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle text-center">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Service Name</th>
                        <th>Gallery</th>
                        <th>FAQs</th>
                        <th>Before / After</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($services as $service)

                        <tr>

                            <td>
                                {{ $services->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($service->banner_image)
                                    <img
                                        src="{{ asset('images/' . Str::slug($service->title) . '/' . $service->banner_image) }}"
                                        width="75"
                                        height="55"
                                        style="object-fit:cover; border-radius:5px;"
                                        alt="{{ $service->title }}">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $service->title }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $service->slug }}
                                </small>
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $service->images_count }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $service->faqs_count }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $service->before_afters_count }}
                                </span>
                            </td>

                            <td>
                                @if($service->status)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>

                                <div class="d-flex justify-content-center gap-1 flex-wrap">

                                    <a href="{{ route('services.show', $service) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-success">
                                        <i class="fa fa-eye"></i> View
                                    </a>

                                    <a href="{{ route('services.edit', $service) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('services.destroy', $service) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this service?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No services found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="d-flex justify-content-end mt-3">
                {{ $services->links() }}
            </div>

        </div>

    </div>

</div>

@endsection


@section('script')

@if(session('success'))
<script>
    window.onload = function() {
        alertify.set('notifier', 'position', 'top-right');
        alertify.success(@json(session('success')));
    };
</script>
@endif

@if(session('error'))
<script>
    window.onload = function() {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: @json(session('error'))
        });
    };
</script>
@endif

@endsection