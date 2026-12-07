@extends('admin.layouts.main')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Service Area: {{ $servicearea->title }}</h4>
        <div>
            <a href="{{ route('service.area.show', $servicearea) }}" class="btn btn-info">View</a>
            <a href="{{ route('service.area.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('service.area.update', $servicearea) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.servicearea.form', ['servicearea' => $servicearea])

        <button type="submit" class="btn btn-primary">Update Service Area</button>
    </form>

</div>
@endsection
