@extends('admin.layouts.main')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

        <div>
            <h2 class="fw-bold mb-2">
                <i class="fa fa-edit text-primary me-2"></i>
                Navigation Management
            </h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            <i class="fa fa-home me-1"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Navigation Management
                    </li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('navigations.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus me-1"></i> Add Navigation
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mt-3">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Menu Title</th>
                        <th>Route / Link</th>
                        <th class="text-center">Parent</th>
                        <th class="text-center">Order</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($navigations as $navigation)

                        @include('admin.navigations.row', ['item' => $navigation, 'depth' => 0])

                        @foreach($navigation->allChildren as $child)

                            @include('admin.navigations.row', ['item' => $child, 'depth' => 1])

                            @foreach($child->allChildren as $subchild)
                                @include('admin.navigations.row', ['item' => $subchild, 'depth' => 2])
                            @endforeach

                        @endforeach

                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No navigation items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{ $navigations->links() }}

        </div>
    </div>

</div>

@endsection