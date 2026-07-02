    <!-- Backdrop Overlay & Modal Wrapper Container -->
    <div id="createUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
        
        <!-- Modal Content Box (Matches layout in Screenshot from 2026-07-02 15-22-23.png) -->
        <div class="bg-white dark:bg-[#0e1726] rounded-xl shadow-2xl max-w-lg w-full border border-[#e0e6ed] dark:border-[#1b2e4b] overflow-hidden transform transition-all duration-300 scale-95">
            
            <!-- Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-[#e0e6ed] dark:border-[#1b2e4b]">
                <h5 class="text-lg font-bold text-[#0e1726] dark:text-white">Add New User</h5>
                <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-2xl font-semibold">&times;</button>
            </div>
            
            <!-- Form Body -->
            <form id="createUserForm">
                @csrf
                <div class="p-5 space-y-4">
                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-[#0e1726] dark:text-white mb-1">Name <span class="text-red-500">*</span></label>
<input type="text"
    name="name"
    id="name"
    required
    placeholder="Enter Name"
    class="form-input w-full py-2 px-3 text-sm rounded-md border-[#e0e6ed] dark:border-[#1b2e4b] dark:bg-[#1b2e4b] dark:text-white focus:border-primary focus:ring-0">
                        <span class="text-xs text-red-500 error-text name_err mt-1 block"></span>
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#0e1726] dark:text-white mb-1">Email <span class="text-red-500">*</span></label>
<input type="email"
    name="email"
    id="email"
    required
    placeholder="Enter Email"
    class="form-input w-full py-2 px-3 text-sm rounded-md border-[#e0e6ed] dark:border-[#1b2e4b] dark:bg-[#1b2e4b] dark:text-white focus:border-primary focus:ring-0">                        <span class="text-xs text-red-500 error-text email_err mt-1 block"></span>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#0e1726] dark:text-white mb-1">Password <span class="text-red-500">*</span></label>
<input type="password"
    name="password"
    id="password"
    required
    minlength="8"
    placeholder="Enter Password"
    class="form-input w-full py-2 px-3 text-sm rounded-md border-[#e0e6ed] dark:border-[#1b2e4b] dark:bg-[#1b2e4b] dark:text-white focus:border-primary focus:ring-0">                        <span class="text-xs text-red-500 error-text password_err mt-1 block"></span>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-[#0e1726] dark:text-white mb-1">Confirm Password <span class="text-red-500">*</span></label>
<input type="password"
    name="password_confirmation"
    id="password_confirmation"
    required
    minlength="8"
    placeholder="Confirm Password"
    class="form-input w-full py-2 px-3 text-sm rounded-md border-[#e0e6ed] dark:border-[#1b2e4b] dark:bg-[#1b2e4b] dark:text-white focus:border-primary focus:ring-0">                        <span class="text-xs text-red-500 error-text password_confirmation_err mt-1 block"></span>
                    </div>
                    
                </div>

                <!-- Action Footer Buttons (Styled like the Cancel / Add Note layout) -->
                <div class="flex justify-end items-center gap-3 px-5 py-4 border-t border-[#e0e6ed] dark:border-[#1b2e4b]">
                    <button type="button" onclick="closeCreateModal()" class="btn btn-outline-danger px-5 py-2">Cancel</button>
                    <button type="submit" id="submitBtn" class="btn btn-primary px-5 py-2">Add User</button>
                </div>
            </form>
        </div>
    </div>

