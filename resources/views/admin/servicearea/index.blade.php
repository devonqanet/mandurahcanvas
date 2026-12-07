@extends('admin.layouts.main')

@section('content')
<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Service Areas</h4>
        <a href="{{ route('service.area.create') }}" class="btn btn-primary">+ Add Service Area</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th width="100">Image</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th width="90">Order</th>
                        <th width="100">Status</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($serviceareas as $area)
                        @php $img = $area->area_image ?: $area->banner_image; @endphp
                        <tr>
                            <td>{{ $serviceareas->firstItem() + $loop->index }}</td>

                            <td>
                                @if($img)
                                    <img src="{{ asset('images/' . Str::slug($area->title) . '/' . $img) }}"
                                         style="width:70px;height:50px;object-fit:cover"
                                         class="rounded">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>{{ $area->title }}</td>
                            <td>{{ $area->slug }}</td>
                            <td>{{ $area->sort_order }}</td>

                            <td>
                                @if($area->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('service.area.show', $area) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('service.area.edit', $area) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('service.area.destroy', $area) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this service area?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No service areas found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $serviceareas->links() }}
    </div>

</div>
@endsection
