@extends('layouts.master')

@section('title', 'Permission')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Permission</h4>
            <button type="button" onclick="openCreateModal()" class="btn btn-outline-primary">
                Add Permission
            </button>
        </div>

        <!-- Panel -->
        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-semibold dark:text-white">Permission List</h5>
            </div>

            <div class="p-5">
                <div class="overflow-x-auto">
                    <table id="permissionTable" class="table-auto w-full whitespace-nowrap">
                        <thead>
                            <tr>
                                <th width="60">SL</th>
                                <th>Display Name</th>
                                <th>Name</th>
                                <th>Created At</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>

    @include('permission.create')
    @include('permission.edit')

@endsection

@section('scripts')
    <script>
        let table;

        $(function() {
            // DataTable definition
            table = $('#permissionTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                scrollX: true,
                autoWidth: false,
                ajax: "{{ route('permissions.datatable') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'display_name',
                        name: 'display_name'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        searchable: false,
                        orderable: false
                    }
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


            $('#createPermissionForm').submit(function(e) {

                e.preventDefault();

                $('.error-text').text('');

                $('#submitBtn')
                    .prop('disabled', true)
                    .text('Adding...');

                $.ajax({

                    url: "{{ route('permission.store') }}",
                    type: "POST",
                    data: $(this).serialize(),

                    success: function(response) {

                        $('#createPermissionForm')[0].reset();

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

                        $('#submitBtn')
                            .prop('disabled', false)
                            .text('Add Permission');

                    }

                });

            });

            // Close modal when clicking on overlay
            $('#createPermissionModal').on('click', function(e) {
                if (e.target === this) {
                    closeCreateModal();
                }
            });
        });

        // Modal triggers
        function openCreateModal() {
            console.log('Modal Open');
            $('#createPermissionForm')[0].reset();
            $('.error-text').text('');

            // Show wrapper & display smooth scale up
            $('#createPermissionModal').removeClass('hidden').addClass('flex');
            setTimeout(() => {
                $('#createPermissionModal > div').removeClass('scale-95').addClass('scale-100');
            }, 10);
        }

        function editPermission(id) {
            $('.error-text').text('');

            let url = "{{ route('permission.edit', ':id') }}";
            url = url.replace(':id', id);

            $.get(url, function(response) {

                $('#edit_id').val(response.id);
                $('#edit_name').val(response.name);
                $('#edit_display_name').val(response.display_name);

                $('#editPermissionModal')
                    .removeClass('hidden')
                    .addClass('flex');

                setTimeout(function() {
                    $('#editPermissionModal > div')
                        .removeClass('scale-95')
                        .addClass('scale-100');
                }, 10);

            });
        }

        $('#editPermissionForm').submit(function(e) {

            e.preventDefault();

            $('.error-text').text('');

            let id = $('#edit_id').val();

            let url = "{{ route('permission.update', ':id') }}";
            url = url.replace(':id', id);

            $('#updateBtn')
                .prop('disabled', true)
                .text('Updating...');

            $.ajax({

                url: url,
                type: "POST",
                data: $('#editPermissionForm').serialize(),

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

                    $('#updateBtn')
                        .prop('disabled', false)
                        .text('Update Permission');

                }
            });

        });

        function deletePermission(id) {

            Swal.fire({
                title: 'Delete Permission?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33'
            }).then((result) => {

                if (!result.isConfirmed) return;

                let url = "{{ route('permission.destroy', ':id') }}";
                url = url.replace(':id', id);

                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        table.ajax.reload(null, false);
                        showSuccess(response.message);
                    },
                    error: function() {
                        showError('Something went wrong. Please try again.');
                    }
                });

            });
        }

        function closeCreateModal() {
            $('#createPermissionModal > div').removeClass('scale-100').addClass('scale-95');
            setTimeout(() => {
                $('#createPermissionModal').addClass('hidden').removeClass('flex');
            }, 150);
        }

        function closeEditModal() {
            $('#editPermissionModal > div')
                .removeClass('scale-100')
                .addClass('scale-95');

            setTimeout(function() {

                $('#editPermissionModal')
                    .addClass('hidden')
                    .removeClass('flex');

            }, 150);
        }

setTimeout(function () {
    $('#permissionTable').DataTable().columns.adjust().draw();
}, 300);
    </script>

@endsection
