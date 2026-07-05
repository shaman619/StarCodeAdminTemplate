<div id="editUserModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

    <div
        class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">

        <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
            <h5 class="text-lg font-bold dark:text-white">
                Edit User
            </h5>

            <button type="button"
                onclick="closeEditModal()"
                class="text-2xl">&times;</button>
        </div>

        <form id="editUserForm">

            @csrf
            @method('PUT')

            <input type="hidden" id="edit_id">

            <div class="p-5 space-y-4">

                <div>
                    <label>Name <span class="text-danger">*</span></label>

                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        class="form-input w-full font-normal">

                    <span class="text-red-500 text-xs error-text edit_name_err"></span>
                </div>

                <div>
                    <label>Email <span class="text-danger">*</span></label>

                    <input
                        type="email"
                        id="edit_email"
                        name="email"
                        class="form-input w-full font-normal">

                    <span class="text-red-500 text-xs error-text edit_email_err"></span>
                </div>

                <div>
                    <label>Password</label>

                    <input
                        type="password"
                        id="edit_password"
                        name="password"
                        class="form-input w-full font-normal"
                        placeholder="Leave blank if unchanged">

                    <span class="text-red-500 text-xs error-text edit_password_err"></span>
                </div>

                <div>
                    <label>Confirm Password</label>

                    <input
                        type="password"
                        id="edit_password_confirmation"
                        name="password_confirmation"
                        class="form-input w-full font-normal">

                </div>

            </div>

            <div class="flex justify-end gap-3 p-5 border-t">

                <button
                    type="button"
                    onclick="closeEditModal()"
                    class="btn btn-outline-danger">
                    Cancel
                </button>

                <button
                    type="submit"
                    id="updateBtn"
                    class="btn btn-outline-primary">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>