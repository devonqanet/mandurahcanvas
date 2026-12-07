@extends('admin.layouts.main')

@section('content')

<section>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Ticket List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Ticket Lists</li>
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
                Tickets
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead class="text-center">
                        <tr>
                            <th>Sl No.</th>
                            <th>Name</th>
                            <th>Phone No.</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <tfoot class="text-center">
                        <tr>
                            <th>Sl No.</th>
                            <th>Name</th>
                            <th>Phone No.</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </tfoot>
                    <tbody class="text-center">
                        @if($tickets)
                            @foreach($tickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->name }}</td>
                                <td>{{ $ticket->mobile }}</td>
                                <td>{{ \Carbon\Carbon::parse($ticket->startdate)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($ticket->enddate)->format('d-m-Y') }}</td>
                                <td>{{ $ticket->amount }}</td>
                                <td>{!! $ticket->status == '1' ? '<strong class="text-success">Active</strong>' : '<strong class="text-danger">InActive</strong>' !!}</td>
                                <td>
                                    <a href="{{ route('ticket.edit', $ticket->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="javascript:void(0)" class="btn btn-danger btn-sm deleteTicketBtn" data-id="{{ $ticket->id }}">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <td colspan="8" class="text-center">No Ticket Found!</td>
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

<script>
    $(document).ready(function() { 
        
        $(document).on('click', '.deleteTicketBtn', function(e) {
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

                    fetch(`/ticket-delete/${id}`, {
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