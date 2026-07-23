@extends('layouts.master')

@section('title', 'Role Create')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Role</h4>
        </div>

        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3">
                <h5 class="text-lg font-semibold dark:text-white">Create</h5>
            </div>

            <div class="p-5">
                <div x-data="roleForm">

                    <template x-if="successMessage">
                        <div class="flex items-center p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200 dark:bg-gray-800 dark:text-emerald-400 dark:border-emerald-800 bg-success"
                            role="alert">
                            <svg class="flex-shrink-0 inline w-5 h-5 me-3" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                            </svg>
                            <span class="sr-only ml-2">Success</span>
                            <div class="font-medium" x-text="successMessage"></div>
                        </div>
                    </template>

                    <template x-if="errorMessage">
                        <div class="flex items-center p-4 mb-4 text-sm bg-danger" role="alert">
                            <svg class="flex-shrink-0 inline w-5 h-5 me-3 text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z" />
                            </svg>
                            <span class="sr-only ml-2">Error</span>
                            <div class="font-medium text-white" x-text="errorMessage"></div>
                        </div>
                    </template>

                    <form method="POST" action="{{ route('role.store') }}" @submit="submitForm">
                        @csrf

                        <div class="mb-5">
                            <label class="form-label">Role Name</label>
                            <input type="text" name="name" class="form-input" x-model="form.name"
                                placeholder="Enter Role Name">

                            <template x-if="errors.name">
                                <p class="text-danger mt-1" x-text="errors.name[0]"></p>
                            </template>
                        </div>

                        <div class="flex justify-between items-center mb-4">
                            <h5 class="text-lg font-semibold">Permissions</h5>
                            <div class="flex items-center gap-2">
                                <button type="button" class="btn btn-success btn-sm" @click="selectAll()">
                                    Select All
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" @click="unselectAll()">
                                    Unselect All
                                </button>
                            </div>
                        </div>

                        <template x-if="errors.permission">
                            <p class="text-danger mb-3" x-text="errors.permission[0]"></p>
                        </template>

                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mb-5 mt-2">
                            @foreach ($permissions as $permission)
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" class="form-checkbox" value="{{ $permission->id }}"
                                        x-model="form.permission">
                                    <span class="ml-2">
                                        {{ ucfirst(str_replace('.', ' ', $permission->display_name ?? $permission->name)) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <template x-for="permissionId in form.permission" :key="permissionId">
                            <input type="hidden" name="permission[]" :value="permissionId">
                        </template>

                        <div class="flex justify-center items-center gap-3 mt-4">
                            <a href="{{ route('role.index') }}" class="btn btn-danger">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Save 
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('roleForm', () => ({
                form: {
                    name: '',
                    permission: []
                },

                errors: {},
                successMessage: '',
                errorMessage: '',

                hideAlert(type) {
                    setTimeout(() => {
                        if (type === 'success') {
                            this.successMessage = '';
                        } else if (type === 'error') {
                            this.errorMessage = '';
                        } else if (type === 'validation') {
                            this.errors = {};
                        }
                    }, 3000);
                },

                submitForm(e) {
                    e.preventDefault();

                    this.errors = {};
                    this.successMessage = '';
                    this.errorMessage = '';

                    const csrfToken =
                        document.querySelector('meta[name="csrf-token"]')?.content ||
                        document.querySelector('input[name="_token"]')?.value;

                    fetch("{{ route('role.store') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": csrfToken,
                                "Accept": "application/json",
                            },
                            body: new FormData(e.target)
                        })
                        .then(async response => {
                            const data = await response.json();

                            if (!response.ok) {
                                if (response.status === 422) {
                                    this.errors = data.errors;
                                    this.hideAlert('validation');
                                } else {
                                    this.errorMessage = data.message || 'Something went wrong.';
                                    this.hideAlert('error');
                                }
                                return;
                            }

                            this.successMessage = data.message;
                            this.hideAlert('success');

                            // Reset form
                            this.form = {
                                name: '',
                                permission: []
                            };

                            e.target.reset();
                        })
                        .catch(() => {
                            this.errorMessage = 'Something went wrong. Please try again.';
                            this.hideAlert('error');
                        });
                },

                selectAll() {
                    this.form.permission = [
                        @foreach ($permissions as $permission)
                            '{{ $permission->id }}',
                        @endforeach
                    ];
                },

                unselectAll() {
                    this.form.permission = [];
                }
            }));
        });
    </script>
@endsection
