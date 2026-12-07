@extends('admin.layouts.main')

@section('content')



@endsection


@section('script')

@if(session('success'))
<script>
    window.onload = function() {
        alertify.set('notifier', 'position', 'top-right');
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

        $(document).on('click', '.deleteFeatureBtn', function(e) {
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
                    
                    let deleteUrl = "{{ route('feature.delete', ':id') }}";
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