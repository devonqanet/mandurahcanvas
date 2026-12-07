@extends('admin.layouts.main')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Blog Management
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
                        <a href="{{ route('blogs.create') }}" class="text-decoration-none">
                           Add New Blog
                        </a>
                    </li>
                </ol>
            </nav>
            
        </div>
        
    </div>
    
    <div class="d-flex justify-content-between mb-4">
        <h3>Manage Blogs</h3>

        <a href="{{ route('blogs.create') }}"
           class="btn btn-primary">
            + Add New Blog
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-hover text-center">

            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($blogs as $blog)

                    <tr>

                        <td>
                            @if($blog->image)
                                <img src="{{ asset('images/blogs/'.$blog->image) }}"
                                     width="70" height="50"
                                     style="object-fit:cover">
                            @endif
                        </td>

                        <td>{{ $blog->title }}</td>

                        <td>{{ $blog->category }}</td>

                        <td>
                            {{ $blog->published_at?->format('d M Y') ?? 'Not scheduled' }}
                        </td>

                        <td>
                            @if($blog->status)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('blogs.edit', $blog->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('blogs.destroy', $blog->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this blog?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No blogs found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $blogs->links() }}

</div>

@endsection