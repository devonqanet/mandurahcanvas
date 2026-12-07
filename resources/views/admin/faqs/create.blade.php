@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                FAQ Management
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
                        <a href="{{ route('admin.faqs.create') }}" class="text-decoration-none">
                           Add New FAQ
                        </a>
                    </li>
                </ol>
            </nav>
            
        </div>
        
        <a href="{{ url()->previous() }}" class="btn btn-warning btn-sm float-end">
            <i class="fa-solid fa-arrow-left"></i>    Back
        </a>
        
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.faqs.store') }}"
                  method="POST">

                @include('admin.faqs.form')

            </form>

        </div>
    </div>

</div>

@endsection
