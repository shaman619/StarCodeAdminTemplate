@extends('layouts.master')

@section('title', 'Role Create')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Page heading -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 gap-3">
            <h4 class="text-xl font-semibold dark:text-white">Role</h4>
        </div>

        <!-- Panel -->
        <div class="panel border-[#e0e6ed] dark:border-[#1b2e4b]">
            <div class="px-5 py-3">
                <h5 class="text-lg font-semibold dark:text-white">Create</h5>
            </div>

            <div class="p-5">

                <div x-data="roleForm">

                    <form method="POST" action="{{ route('role.store') }}" @submit="submitForm">
                        @csrf

                        <!-- Role Name -->
                        <div class="mb-5">
                            <label class="form-label">Role Name</label>

                            <input type="text" name="name" class="form-input" x-model="form.name"
                                placeholder="Enter Role Name">

                            <template x-if="errors.name">
                                <p class="text-danger mt-1" x-text="errors.name"></p>
                            </template>
                        </div>

                        <!-- Permission Header -->
                        <div class="flex justify-between items-center mb-4">
                            <h5 class="text-lg font-semibold">Permissions</h5>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        class="btn btn-success btn-sm"
                                        @click="selectAll()">
                                    Select All
                                </button>

                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        @click="unselectAll()">
                                    Unselect All
                                </button>
                            </div>
                        </div>

                        <!-- Permission List -->
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mb-5 mt-2">

                            @foreach ($permissions as $permission)
                                <label class="flex items-center cursor-pointer">

                                    <input type="checkbox" class="form-checkbox" value="{{ $permission->id }}"
                                        x-model="form.permissions">

                                    <span class="ml-2">
                                        {{ ucfirst(str_replace('.', ' ', $permission->display_name)) }}
                                    </span>

                                </label>
                            @endforeach

                        </div>

                        <!-- Hidden Inputs -->
                        <template x-for="permission in form.permissions" :key="permission">
                            <input type="hidden" name="permissions[]" :value="permission">
                        </template>

                        <button type="submit" class="btn btn-primary">
                            Save Role
                        </button>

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
                    permissions: []
                },

                errors: {},

                submitForm(e) {

                    this.errors = {};

                    if (!this.form.name.trim()) {
                        e.preventDefault();
                        this.errors.name = 'Role name is required.';
                    }

                },

                selectAll() {

                    this.form.permissions = [
                        @foreach ($permissions as $permission)
                            '{{ $permission->id }}',
                        @endforeach
                    ];

                },

                unselectAll() {

                    this.form.permissions = [];

                }

            }));

        });
    </script>
@endsection
