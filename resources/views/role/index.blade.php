@extends('layouts.master')

@section('title', 'Role')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Role</h4>
            <a href="{{ route('role.create') }}" class="btn btn-outline-primary">
                Add Role
            </a>
        </div>

        <!-- Panel -->
        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-semibold dark:text-white">Role List</h5>
            </div>

            <div class="p-5">
                <div class="overflow-x-auto">
                    <table id="roleTable" class="table-auto w-full whitespace-nowrap">
                        <thead>
                            <tr>
                                <th width="60">SL</th>
                                <th>Name</th>
                                <th>Permissions</th>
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

@endsection

@section('scripts')
<script>
    let table;

    $(function () {

        // DataTable
        table = $('#roleTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            scrollX: true,
            autoWidth: false,
            ajax: "{{ route('roles.datatable') }}",
            columns: [
                {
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
            dom:
                "<'flex flex-col sm:flex-row justify-between items-center gap-3 mb-4'<'flex items-center gap-2'l><'flex items-center gap-2'f>>" +
                "rt" +
                "<'flex flex-col sm:flex-row justify-between items-center gap-3 mt-4'<'text-sm'i><'pagination-sm'p>>",
            initComplete: function () {
                $('.dataTables_length select').addClass('form-select py-1 px-2 text-sm');
                $('.dataTables_filter input').addClass('form-input py-1.5 px-3 text-sm w-auto');
            }
        });

    });

    function deleteRole(id) {

        Swal.fire({
            title: 'Delete Role?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33'
        }).then((result) => {

            if (!result.isConfirmed) return;

            let url = "{{ route('role.destroy', ':id') }}";
            url = url.replace(':id', id);

            $.ajax({
                url: url,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    table.ajax.reload(null, false);
                    showSuccess(response.message);
                },
                error: function (xhr) {
                    let message = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                    showError(message);
                }
            });

        });
    }
</script>

@endsection
