@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Page SEO Management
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
                        <a href="{{ route('pages.index') }}" class="text-decoration-none">
                            Page SEO Management
                        </a>
                    </li>
                </ol>
            </nav>
        </div>
        
        <a href="{{ route('pages.create') }}"
           class="btn btn-primary btn-sm float-end">
            Add New Page
        </a>
        
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Page Name</th>
                        <th>Slug</th>
                        <th>Meta Title</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pages as $key => $page)

                        <tr>
                            <td>{{ $pages->firstItem() + $key }}</td>

                            <td>{{ $page->page_name }}</td>

                            <td>{{ $page->slug }}</td>

                            <td>{{ $page->meta_title }}</td>

                            <td>
                                @if($page->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>

                                <a href="{{ route('pages.edit', $page->id) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('pages.destroy', $page->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this page SEO?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No pages found. Click Add New Page to create one.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $pages->links() }}

        </div>

    </div>

</div>

@endsection