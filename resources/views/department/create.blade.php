    <!-- Backdrop Overlay & Modal Wrapper Container -->
    <div id="createDepartmentModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">

        <div
            class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">

            <!-- Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-bold text-[#0e1726] dark:text-white">Add New Department</h5>
                <button type="button" onclick="closeCreateModal()"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-2xl font-semibold">&times;</button>
            </div>

            <!-- Form Body -->
            <form id="createDepartmentForm">
                @csrf
                <div class="p-5 space-y-4">
                    <!-- Name Field -->
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" required placeholder="Enter Department Name"
                            class="form-input">
                        <span class="text-xs text-danger name_err mt-1 block"></span>
                    </div>

                    <!-- User (Manager) Field -->
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Manager <span class="text-danger">*</span></label>
                        <select name="user_id" required class="form-select text-white-dark">
                            <option value="">Select Manager</option>
                            @foreach(App\Models\User::orderBy('name')->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        <span class="text-xs text-danger user_id_err mt-1 block"></span>
                    </div>

                    <!-- Location Field -->
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Location</label>
                        <input type="text" name="location" placeholder="Enter Location"
                            class="form-input">
                        <span class="text-xs text-danger location_err mt-1 block"></span>
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Description</label>
                        <textarea name="description" rows="3" placeholder="Enter Description"
                            class="form-input"></textarea>
                        <span class="text-xs text-danger description_err mt-1 block"></span>
                    </div>

                    <!-- Status Field -->
                    <div>
                        <label class="block text-sm font-semibold dark:text-white mb-1">Status <span class="text-danger">*</span></label>
                        <select name="status" required class="form-select text-white-dark">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <span class="text-xs text-danger status_err mt-1 block"></span>
                    </div>
                </div>

                <!-- Action Footer Buttons -->
                <div
                    class="flex justify-end items-center gap-3 px-5 py-4 border-t border-[#e0e6ed] dark:border-[#1b2e4b]">
                    <button type="button" onclick="closeCreateModal()"
                        class="btn btn-outline-danger px-5 py-2">Cancel</button>
                    <button type="submit" id="submitBtn" class="btn btn-outline-primary px-5 py-2">Save</button>
                </div>
            </form>
        </div>
    </div>
