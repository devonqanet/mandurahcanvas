@extends('admin.layouts.main')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Add Service Area</h4>
        <a href="{{ route('service.area.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <form action="{{ route('service.area.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        @include('admin.servicearea.form', ['servicearea' => null])

        <button type="submit" class="btn btn-primary">Save Service Area</button>
    </form>

</div>
@endsection
