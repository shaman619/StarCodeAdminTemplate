@extends('layouts.master')

@section('title', 'Department')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Department</h4>
            <button type="button" onclick="openCreateModal()" class="btn btn-outline-primary">
                Add Department
            </button>
        </div>

        <!-- Panel -->
        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-semibold dark:text-white">Department List</h5>
            </div>

            <div class="p-5">
                <div class="overflow-x-auto">
                    <table id="departmentTable" class="table-auto w-full whitespace-nowrap">
                        <thead>
                            <tr>
                                <th width="60">SL</th>
                                <th>Name</th>
                                <th>User Name</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th width="120">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('department.create')
    @include('department.edit')

@endsection

@section('scripts')
    <script>
        let table;

        $(function() {
            table = $('#departmentTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                scrollX: true,
                autoWidth: false,
                ajax: "{{ route('departments.datatable') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'location',
                        name: 'location'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                                        {
                        data: 'created_at',
                        name: 'created_at'
                    },
                                        {
                        data: 'action',
                        name: 'action'
                    }

                    // Keep commented columns as they are, or remove them entirely
                ],
                pageLength: 10,
                dom: "<'flex flex-col sm:flex-row justify-between items-center gap-3 mb-4'<'flex items-center gap-2'l><'flex items-center gap-2'f>>" +
                    "rt" +
                    "<'flex flex-col sm:flex-row justify-between items-center gap-3 mt-4'<'text-sm'i><'pagination-sm'p>>",
                initComplete: function() {
                    $('.dataTables_length select').addClass('form-select py-1 px-2 text-sm');
                    $('.dataTables_filter input').addClass('form-input py-1.5 px-3 text-sm w-auto');
                }
            });

            // CREATE
            $('#createDepartmentForm').submit(function(e) {
                e.preventDefault();
                $('.error-text').text('');
                $('#submitBtn').prop('disabled', true).text('Adding...');

                $.ajax({
                    url: "{{ route('departments.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#createDepartmentForm')[0].reset();
                        closeCreateModal();
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('.error-text').text('');
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                $('.' + key + '_err').text(value[0]);
                            });
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: 'Please correct the highlighted fields.'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    },
                    complete: function() {
                        $('#submitBtn').prop('disabled', false).text('Save');
                    }
                });
            });

            // UPDATE
            $('#editDepartmentForm').submit(function(e) {
                e.preventDefault();
                $('.error-text').text('');
                let id = $('#edit_id').val();
                let url = "{{ route('departments.update', ':id') }}".replace(':id', id);
                $('#updateBtn').prop('disabled', true).text('Updating...');

                $.ajax({
                    url: url,
                    type: "POST", // Laravel expects POST with _method=PUT or a real PUT request
                    data: $('#editDepartmentForm').serialize(),
                    success: function(response) {
                        closeEditModal();
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('.error-text').text('');
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                $('.edit_' + key + '_err').text(value[0]);
                            });
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: 'Please correct the highlighted fields.'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    },
                    complete: function() {
                        $('#updateBtn').prop('disabled', false).text('Update');
                    }
                });
            });

            // Modal backdrop close
            $('#createDepartmentModal').on('click', function(e) {
                if (e.target === this) closeCreateModal();
            });
            $('#editDepartmentModal').on('click', function(e) {
                if (e.target === this) closeEditModal();
            });
        });

        // Open create modal
        function openCreateModal() {
            $('#createDepartmentForm')[0].reset();
            $('.error-text').text('');
            $('#createDepartmentModal').removeClass('hidden').addClass('flex');
            setTimeout(() => {
                $('#createDepartmentModal > div').removeClass('scale-95').addClass('scale-100');
            }, 10);
        }

        function closeCreateModal() {
            $('#createDepartmentModal > div').removeClass('scale-100').addClass('scale-95');
            setTimeout(() => {
                $('#createDepartmentModal').addClass('hidden').removeClass('flex');
            }, 150);
        }

        // Fetch department data for editing
        function editDepartment(id) {
            $('.error-text').text('');
            // Use a route that returns JSON data (e.g., departments.show)
            let url = "{{ route('departments.show', ':id') }}".replace(':id', id);

            $.get(url)
                .done(function(response) {
                    $('#edit_id').val(response.id);
                    $('#edit_name').val(response.name);
                    // Only populate fields that still exist in your form
                    // If you've removed user/location/description/status, comment these out
                    $('#edit_user_id').val(response.user_id);
                    $('#edit_location').val(response.location);
                    $('#edit_description').val(response.description);
                    $('#edit_status').val(response.status);

                    $('#editDepartmentModal').removeClass('hidden').addClass('flex');
                    setTimeout(function() {
                        $('#editDepartmentModal > div').removeClass('scale-95').addClass('scale-100');
                    }, 10);
                })
                .fail(function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Could not load department data. Please try again.'
                    });
                });
        }

        function closeEditModal() {
            $('#editDepartmentModal > div').removeClass('scale-100').addClass('scale-95');
            setTimeout(function() {
                $('#editDepartmentModal').addClass('hidden').removeClass('flex');
            }, 150);
        }

        // Delete department
        function deleteDepartment(id) {
            Swal.fire({
                title: 'Delete Department?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (!result.isConfirmed) return;
                let url = "{{ route('departments.destroy', ':id') }}".replace(':id', id);
                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong.'
                        });
                    }
                });
            });
        }

        // Remove the unnecessary setTimeout; DataTable is already drawn inside $(function(){}).
    </script>
@endsection
