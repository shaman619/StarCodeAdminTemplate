    <!-- Backdrop Overlay & Modal Wrapper Container -->
    <div id="createPermissionModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">

        <div
            class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">

            <!-- Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-bold text-[#0e1726] dark:text-white">Add New Permission</h5>
                <button type="button" onclick="closeCreateModal()"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-2xl font-semibold">&times;</button>
            </div>

            <!-- Form Body -->
            <form id="createPermissionForm">
                @csrf
                <div class="p-5 space-y-4">
                    <!-- Name Field -->
                    <div>
                        <label for="display_name"
                            class="">Display Name <span
                                class="text-danger">*</span></label>
                        <input type="text" name="display_name" id="display_name" required placeholder="Enter Display Name"
                            class="form-input text-normal font-normal">
                        <span class="text-xs text-dangererror-text display_name_err mt-1 block"></span>
                    </div>

                    <div>
                        <label for="name"
                            class="">Name <span
                                class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" required placeholder="Enter Name"
                            class="form-input text-normal font-normal">
                        <span class="text-xs text-dangererror-text name_err mt-1 block"></span>
                    </div>


                </div>

                <!-- Action Footer Buttons (Styled like the Cancel / Add Note layout) -->
                <div
                    class="flex justify-end items-center gap-3 px-5 py-4 border-t border-[#e0e6ed] dark:border-[#1b2e4b]">
                    <button type="button" onclick="closeCreateModal()"
                        class="btn btn-outline-danger px-5 py-2">Cancel</button>
                    <button type="submit" id="submitBtn" class="btn btn-outline-primary px-5 py-2">Save</button>
                </div>
            </form>
        </div>
    </div>
