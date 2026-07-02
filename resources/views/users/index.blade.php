@extends('layouts.master')

@section('title', 'Users')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Users</h4>
            <button type="button" onclick="openCreateModal()" class="btn btn-primary">
                Add User
            </button>
        </div>

        <!-- Panel -->
        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-semibold dark:text-white">User List</h5>
            </div>

            <div class="p-5">
                <div class="overflow-x-auto">
                    <table id="usersTable" class="table-auto w-full whitespace-nowrap">
                        <thead>
                            <tr>
                                <th width="60">SL</th>
                                <th>Name</th>
                                <th>Email</th>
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

    @include('users.create')

@endsection

@section('scripts')
    <script>
        let table;

        $(function() {
            // DataTable definition
            table = $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                scrollX: true,
                autoWidth: false,
                ajax: "{{ route('users.datatable') }}",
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
                        data: 'email',
                        name: 'email'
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

            // AJAX handling for creation form
            $('#createUserForm').on('submit', function(e) {
                e.preventDefault();

                // HTML5 validation
                if (!this.checkValidity()) {
                    this.reportValidity();
                    return;
                }

                $('.error-text').text('');
                $('#submitBtn').prop('disabled', true).text('Adding...');

                $.ajax({
                    url: "{{ route('users.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    dataType: "json",

                    success: function(response) {
                        if (response.success) {

                            closeCreateModal();

                            $('#createUserForm')[0].reset();

                            if ($.fn.DataTable.isDataTable('#usersTable')) {
                                $('#usersTable').DataTable().ajax.reload(null, false);
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },

                    error: function(xhr) {

                        $('.error-text').text('');

                        if (xhr.status === 422) {

                            $.each(xhr.responseJSON.errors, function(key, value) {
                                $('.' + key + '_err').text(value[0]);
                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.message ||
                                    'Something went wrong.'
                            });
                        }
                    },

                    complete: function() {
                        $('#submitBtn').prop('disabled', false).text('Add User');
                    }
                });
            });

            // Close modal when clicking on overlay
            $('#createUserModal').on('click', function(e) {
                if (e.target === this) {
                    closeCreateModal();
                }
            });
        });

        // Modal triggers
        function openCreateModal() {
            $('#createUserForm')[0].reset();
            $('.error-text').text('');

            // Show wrapper & display smooth scale up
            $('#createUserModal').removeClass('hidden').addClass('flex');
            setTimeout(() => {
                $('#createUserModal > div').removeClass('scale-95').addClass('scale-100');
            }, 10);
        }

        function closeCreateModal() {
            $('#createUserModal > div').removeClass('scale-100').addClass('scale-95');
            setTimeout(() => {
                $('#createUserModal').addClass('hidden').removeClass('flex');
            }, 150);
        }
    </script>
@endsection
