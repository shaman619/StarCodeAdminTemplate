<div id="editDepartmentModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

    <div
        class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">

        <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
            <h5 class="text-lg font-bold dark:text-white">Edit Department</h5>
            <button type="button" onclick="closeEditModal()" class="text-2xl">&times;</button>
        </div>

        <form id="editDepartmentForm">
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
                    <label class="block text-sm font-semibold dark:text-white mb-1">Manager <span class="text-danger">*</span></label>
                    <select id="edit_user_id" name="user_id" class="form-select text-white-dark w-full font-normal">
                        <option value="">Select Manager</option>
                        @foreach(App\Models\User::orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    <span class="text-red-500 text-xs error-text edit_user_id_err"></span>
                </div>

                <div>
                    <label class="block text-sm font-semibold dark:text-white mb-1">Location</label>
                    <input type="text" id="edit_location" name="location" class="form-input w-full font-normal">
                    <span class="text-red-500 text-xs error-text edit_location_err"></span>
                </div>

                <div>
                    <label class="block text-sm font-semibold dark:text-white mb-1">Description</label>
                    <textarea id="edit_description" name="description" rows="3" class="form-input w-full font-normal"></textarea>
                    <span class="text-red-500 text-xs error-text edit_description_err"></span>
                </div>

                <div>
                    <label class="block text-sm font-semibold dark:text-white mb-1">Status <span class="text-danger">*</span></label>
                    <select id="edit_status" name="status" class="form-select text-white-dark w-full font-normal">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                    <span class="text-red-500 text-xs error-text edit_status_err"></span>
                </div>
            </div>

            <div class="flex justify-end gap-3 p-5 border-t border-[#e0e6ed] dark:border-[#1b2e4b]">
                <button type="button" onclick="closeEditModal()" class="btn btn-outline-danger">Cancel</button>
                <button type="submit" id="updateBtn" class="btn btn-outline-primary">Update</button>
            </div>
        </form>
    </div>
</div>
