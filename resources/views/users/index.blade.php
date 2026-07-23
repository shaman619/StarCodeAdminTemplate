@extends('layouts.master')

@section('title', 'Users')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Users</h4>
            <button type="button" onclick="openCreateModal()" class="btn btn-outline-primary">
                Add User
            </button>
        </div>

        <!-- Panel -->
        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <h5 class="text-lg font-semibold dark:text-white">User List</h5>
                    <div class="flex items-center gap-3">
                        <input type="text" id="searchInput" placeholder="Search users..." class="form-input py-1.5 px-3 text-sm w-auto">
                        <select id="perPageSelect" class="form-select py-1 px-2 text-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>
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

    <!-- Create User Modal -->
    <div id="createUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 flex items-center justify-center p-4 transition-opacity duration-300">
        <div class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">
            <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-bold dark:text-white">Add New User</h5>
                <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-2xl font-semibold">&times;</button>
            </div>
            <form id="createUserForm">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" required placeholder="Enter Name" class="form-input">
                        <span class="text-xs text-danger name_err mt-1 block"></span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" required placeholder="Enter Email" class="form-input">
                        <span class="text-xs text-danger email_err mt-1 block"></span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" required minlength="8" placeholder="Enter Password" class="form-input">
                        <span class="text-xs text-danger password_err mt-1 block"></span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" placeholder="Confirm Password" class="form-input">
                        <span class="text-xs text-danger password_confirmation_err mt-1 block"></span>
                    </div>
                </div>
                <div class="flex justify-end items-center gap-3 px-5 py-4 border-t border-[#e0e6ed] dark:border-[#1b2e4b]">
                    <button type="button" onclick="closeCreateModal()" class="btn btn-outline-danger px-5 py-2">Cancel</button>
                    <button type="submit" id="submitBtn" class="btn btn-outline-primary px-5 py-2">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">
            <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-bold dark:text-white">Edit User</h5>
                <button type="button" onclick="closeEditModal()" class="text-2xl">&times;</button>
            </div>
            <form id="editUserForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id">
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Name <span class="text-danger">*</span></label>
                        <input type="text" id="edit_name" name="name" class="form-input w-full font-normal">
                        <span class="text-red-500 text-xs error-text edit_name_err"></span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Email <span class="text-danger">*</span></label>
                        <input type="email" id="edit_email" name="email" class="form-input w-full font-normal">
                        <span class="text-red-500 text-xs error-text edit_email_err"></span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Password</label>
                        <input type="password" id="edit_password" name="password" class="form-input w-full font-normal" placeholder="Leave blank if unchanged">
                        <span class="text-red-500 text-xs error-text edit_password_err"></span>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Confirm Password</label>
                        <input type="password" id="edit_password_confirmation" name="password_confirmation" class="form-input w-full font-normal">
                    </div>
                </div>
                <div class="flex justify-end gap-3 p-5 border-t border-[#e0e6ed] dark:border-[#1b2e4b]">
                    <button type="button" onclick="closeEditModal()" class="btn btn-outline-danger">Cancel</button>
                    <button type="submit" id="updateBtn" class="btn btn-outline-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        let table;

        $(function() {
            table = $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                scrollX: true,
                autoWidth: false,
                ajax: "{{ route('users.datatable') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable: false, orderable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', searchable: false, orderable: false }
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

            // Search handler
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Per page handler
            $('#perPageSelect').on('change', function() {
                table.page.len(this.value).draw();
            });

            // Create form submit
            $('#createUserForm').submit(function(e) {
                e.preventDefault();
                $('.error-text').text('');
                $('#submitBtn').prop('disabled', true).text('Adding...');

                $.ajax({
                    url: "{{ route('users.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#createUserForm')[0].reset();
                        closeCreateModal();
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 2000, showConfirmButton: false });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            $('.error-text').text('');
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                $('.' + key + '_err').text(value[0]);
                            });
                            Swal.fire({ icon: 'warning', title: 'Validation Error', text: 'Please correct the highlighted fields.' });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong. Please try again.' });
                        }
                    },
                    complete: function() {
                        $('#submitBtn').prop('disabled', false).text('Save');
                    }
                });
            });

            // Close modal on overlay click
            $('#createUserModal').on('click', function(e) {
                if (e.target === this) closeCreateModal();
            });
        });

        function openCreateModal() {
            $('#createUserForm')[0].reset();
            $('.error-text').text('');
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

        function editUser(id) {
            $('.error-text').text('');
            let url = "{{ route('users.edit', ':id') }}".replace(':id', id);

            $.get(url, function(response) {
                $('#edit_id').val(response.id);
                $('#edit_name').val(response.name);
                $('#edit_email').val(response.email);
                $('#edit_password').val('');
                $('#edit_password_confirmation').val('');
                $('#editUserModal').removeClass('hidden').addClass('flex');
                setTimeout(function() {
                    $('#editUserModal > div').removeClass('scale-95').addClass('scale-100');
                }, 10);
            });
        }

        function closeEditModal() {
            $('#editUserModal > div').removeClass('scale-100').addClass('scale-95');
            setTimeout(function() {
                $('#editUserModal').addClass('hidden').removeClass('flex');
            }, 150);
        }

        $('#editUserForm').submit(function(e) {
            e.preventDefault();
            $('.error-text').text('');
            let id = $('#edit_id').val();
            let url = "{{ route('users.update', ':id') }}".replace(':id', id);
            $('#updateBtn').prop('disabled', true).text('Updating...');

            $.ajax({
                url: url,
                type: "POST",
                data: $('#editUserForm').serialize(),
                success: function(response) {
                    closeEditModal();
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 2000, showConfirmButton: false });
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        $('.error-text').text('');
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            $('.edit_' + key + '_err').text(value[0]);
                        });
                        Swal.fire({ icon: 'warning', title: 'Validation Error', text: 'Please correct the highlighted fields.' });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong. Please try again.' });
                    }
                },
                complete: function() {
                    $('#updateBtn').prop('disabled', false).text('Update');
                }
            });
        });

        function deleteUser(id) {
            Swal.fire({
                title: 'Delete User?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33'
            }).then((result) => {
                if (!result.isConfirmed) return;
                let url = "{{ route('users.destroy', ':id') }}".replace(':id', id);
                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message, timer: 2000, showConfirmButton: false });
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Something went wrong.' });
                    }
                });
            });
        }

        setTimeout(function () {
            $('#usersTable').DataTable().columns.adjust().draw();
        }, 300);
    </script>
@endsection
