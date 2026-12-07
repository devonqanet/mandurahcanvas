@extends('admin.layouts.main')

@section('content')

<section>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Role List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Role Lists</li>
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
                Roles
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sl No.</th>
                            <th>Role</th>
                            @foreach($permissions as $permission)
                                <th>{{ ucfirst(explode('-', $permission->name)[0]) }}</th>
                            @endforeach
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ ucfirst($role->name) }}</strong></td>
                            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                @csrf @method('PUT')
                                
                                @foreach($permissions as $permission)
                                <td>
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                </td>
                                @endforeach
                                
                                <td>
                                    <button type="submit" class="btn btn-sm btn-success">Save</button>
                                    <!-- Button trigger modal -->
                                    <a href="javascript:void(0)" class="btn btn-sm btn-warning editRoleBtn" data-bs-toggle="modal" data-bs-target="#roleeditmodal" data-id="{{ $role->id }}" data-name="{{ $role->name }}">Edit</a>
                                    <a href="javascript:void(0)" class="btn btn-sm btn-danger deletePermissionBtn" data-id="{{ $role->id }}">Delete</a>
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Role Name Update Modal -->
            <!-- Modal -->
            <div class="modal fade" id="roleeditmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Role Name</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <label for="rolename" class="form-label">Role Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="rolename" />
                            <input type="hidden" class="form-control" name="editRoleId" id="editRoleId">
                            <span class="text-danger small" id="error-name"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary updateRoleBtn">Update</button>
                    </div>
                    </div>
                </div>
            </div>
            <!-- End Role Name Update Modal -->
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
        
        $(document).on('click', '.deletePermissionBtn', function(e) {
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

                    let url = "{{ route('roles.destroy', ':id') }}";
                    url = url.replace(':id', id);

                    window.location.href = url;

                }
            });
        });

        // Update Role Name Modal
        $(document).on('click', '.editRoleBtn', function(e) {
            e.preventDefault();

            let roleId = $(this).data('id');
            let roleName = $(this).data('name');

            $('#editRoleId').val(roleId);
            $('#rolename').val(roleName);

        });

        $(document).on('click', '.updateRoleBtn', function(e) {
            e.preventDefault();

            let id = $('#editRoleId').val();
            let name = $('#rolename').val();
            let updateRoleBtn = $('.updateRoleBtn');
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('role.edit', ':id') }}".replace(':id', id),
                type: "PUT",
                data: {
                    name:name
                },
                beforeSend: function() {
                    updateRoleBtn.prop('disabled', true).text('Processing...');
                },
                success: function(response) {
                    alertify.set('notifier','position', 'top-right');
                    alertify.success(response.message);
                    
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 1200);
                },
                error: function(xhr) {
                    updateRoleBtn.prop('disabled', false).text('Update');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        
                        // Clear old errors first
                        $('.text-danger').text('');
                        
                        // Show new errors
                        if(errors.name) { $('#error-name').text(errors.name[0]); }
                        
                        alertify.set('notifier','position', 'top-right');
                        alertify.error("Please fix the errors below.");

                        $(document).on('input change', 'input, select, textarea', function() {
                            
                            let fieldName = $(this).attr('name');
    
                            // 2. Clear only the error span that matches this name
                            $('#error-' + fieldName).text('');
                        });
                    }

                    if(xhr.status === 401)
                    {
                        alertify.set('notifier','position', 'top-right');
                        alertify.error(xhr.message);
                    }
                }
            });
            
        });
        // End Update Role Name Modal

    });
</script>

@endsection