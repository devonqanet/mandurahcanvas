@extends('admin.layouts.main')

@section('content')

<div class="container">
    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Edit Blog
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
                        <a href="{{ route('blogs.edit', $blog->id) }}" class="text-decoration-none">
                            Edit Blog
                        </a>
                    </li>
                </ol>
            </nav>
        </div>

        <div>
            <a href="{{ route('blogs.index') }}"
            class="btn btn-outline-secondary px-4 py-2 shadow-sm">
                <i class="fa fa-arrow-left me-2"></i>
                Back
            </a>
        </div>

    </div>


    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <form action="{{ route('blogs.update', $blog->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.blogs.form')

        <button type="submit" class="btn btn-success float-end">
            Update Blog
        </button>

    </form>

</div>

@endsection