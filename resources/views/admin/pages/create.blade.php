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
                        <a href="{{ route('pages.create') }}" class="text-decoration-none">
                            Add New Page
                        </a>
                    </li>
                </ol>
            </nav>
            
        </div>
        
        <a href="{{ url()->previous() }}" class="btn btn-warning btn-sm float-end">
            <i class="fa-solid fa-arrow-left"></i>    Back
        </a>
        
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('pages.store') }}" method="POST">
        @csrf

        @include('admin.pages.form')

    </form>

</div>

@endsection

@section('script')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const titleInput = document.querySelector('[name="page_name"]');
    const slugInput = document.querySelector('[name="slug"]');

    if (!titleInput || !slugInput) {
        return;
    }

    let slugManuallyEdited = slugInput.value.trim() !== '';

    slugInput.addEventListener('input', function () {
        slugManuallyEdited = true;
    });

    titleInput.addEventListener('input', function () {

        if (!slugManuallyEdited) {

            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');

        }

    });

});
</script>

@endsection