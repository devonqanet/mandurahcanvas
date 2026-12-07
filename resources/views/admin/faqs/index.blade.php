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
        
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>FAQ Management</h3>

        <a href="{{ route('admin.faqs.create') }}"
           class="btn btn-primary">
            + Add New FAQ
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">ID</th>
                            <th>Question</th>
                            <th width="100">Order</th>
                            <th width="100">Status</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($faqs as $faq)

                        <tr>
                            <td>{{ $faq->id }}</td>

                            <td>{{ $faq->question }}</td>

                            <td>{{ $faq->sort_order }}</td>

                            <td>
                                @if($faq->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.faqs.edit', $faq->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.faqs.destroy', $faq->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this FAQ?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                No FAQs found.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $faqs->links('pagination::bootstrap-5') }}

        </div>
    </div>

</div>

@endsection
