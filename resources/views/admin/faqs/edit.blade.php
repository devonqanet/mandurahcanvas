@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Edit FAQ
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
                        <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="text-decoration-none">
                            Edit FAQ
                        </a>
                    </li>
                </ol>
            </nav>

            <p class="text-muted small mt-2 mb-0">
                Update and manage your service information.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.faqs.index') }}"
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

    <h3 class="mb-4">Edit FAQ</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.faqs.update', $faq->id) }}"
                  method="POST">

                @method('PUT')

                @include('admin.faqs.form')

            </form>

        </div>
    </div>

</div>

@endsection
