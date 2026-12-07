@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
        <div>
            <h2 class="fw-bold mb-2">Manage Gallery Categories</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            <i class="fa fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Manage Gallery Categories
                    </li>
                </ol>
            </nav>
        </div>

        <div>
            <a href="{{ route('gallery-categories.create') }}"
            class="btn btn-primary px-4 py-2 shadow-sm">
                <i class="fa fa-plus me-2"></i>
                Add Category
            </a>
        </div>

    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle text-center">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Total Images</th>
                        <th>Status</th>
                        <th width="220">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>

                        <td>{{ $category->name }}</td>

                        <td>{{ $category->slug }}</td>

                        <td>{{ $category->images_count }}</td>

                        <td>
                            <form method="POST"
                                action="{{ route('gallery-categories.status', $category->id) }}">

                                @csrf
                                @method('PATCH')

                                <button class="badge rounded-pill {{ $category->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $category->status ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>

                        <td>
                            <a href="{{ route('gallery-categories.edit', $category->id) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form method="POST"
                                action="{{ route('gallery-categories.destroy', $category->id) }}"
                                class="d-inline"
                                onsubmit="return confirm('Delete category and all its images?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No categories found.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $categories->links() }}

        </div>
    </div>

</div>

@endsection