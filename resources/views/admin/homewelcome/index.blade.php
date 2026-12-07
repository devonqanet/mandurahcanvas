@extends('admin.layouts.main')

@section('content')

<section>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Home Welcome Section</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Home Welcome Section</li>
        </ol>
        <div class="card mb-4">
            <!-- <div class="card-body">
                DataTables is a third party plugin that is used to generate the demo table below. For more information about DataTables, please visit the
                <a target="_blank" href="https://datatables.net/">official DataTables documentation</a>
                .
            </div> -->
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Home Welcome Sections

                <a href="{{ route('homewelcome.create') }}" class="btn btn-primary btn-sm float-end">Add Home Welcome Section</a>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead class="text-center">
                        <tr>
                            <th>Sl No.</th>
                            <th>Image</th>
                            <th>Image Content</th>
                            <th>Status</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <tfoot class="text-center">
                        <tr>
                            <th>Sl No.</th>
                            <th>Image</th>
                            <th>Image Content</th>
                            <th>Status</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </tfoot>
                    <tbody class="text-center">
                        @if($homewelcomes)
                            @foreach($homewelcomes as $homewelcome)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><img src="{{ asset('images/homewelcomes').'/'.$homewelcome->image }}" alt="{{ $homewelcome->title }}" style="width: 80px; height: 50px; object-fit: cover; border-radius: 5px;"></td>
                                <td>{!! $homewelcome->imagecontent !!}</td>
                                <td>{!! $homewelcome->status == '1' ? '<strong class="badge rounded-pill bg-success">Active</strong>' : '<strong class="badge rounded-pill bg-danger">InActive</strong>' !!}</td>
                                <td>
                                    <a href="{{ route('homewelcome.edit', $homewelcome->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="javascript:void(0)" class="btn btn-danger btn-sm deleteHomeWelcomeBtn" data-id="{{ $homewelcome->id }}">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <td colspan="6" class="text-center">No Home Welcome Section Found!</td>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection


@section('script')

@if(session('success'))
    <script>
        window.onload = function() {
            alertify.set('notifier','position', 'top-right');
            alertify.success("{{ session('success') }}");
        };
    </script>
@endif

@if(session('error'))
<script>
    window.onload = function() {
        Swal.fire({
            icon: 'error',
            title: 'Unauthorized',
            text: "{{ session('error') }}"
        });
    };
</script>
@endif

<script>
    $(document).ready(function() { 
        
        $(document).on('click', '.deleteHomeWelcomeBtn', function(e) {
            e.preventDefault();

            let id = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {

                if (result.isConfirmed) {
                    
                    let deleteUrl = "{{ route('homewelcome.delete', ':id') }}";
                        deleteUrl = deleteUrl.replace(':id', id);

                    fetch(deleteUrl, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Accept": "application/json"
                        }
                    })
                    .then(response => response.json())
                    .then(data => {

                        if (data.status === 200) {

                            Swal.fire("Deleted!", data.message, "success")
                            .then(() => {
                                window.location.href = data.redirect_url;
                            });

                        } else {
                            Swal.fire("Error!", data.message, "error");
                        }

                    })
                    .catch(error => {
                        Swal.fire("Error!", "Something went wrong!", "error");
                    });

                }
            });
        });

    });
</script>

@endsection