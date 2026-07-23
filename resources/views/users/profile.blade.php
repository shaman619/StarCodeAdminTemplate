@extends('layouts.master')

@section('content')
    <div class="animate__animated p-6" :class="[$store.app.animation]">
        <!-- Breadcrumb -->
        <ul class="flex space-x-2 rtl:space-x-reverse mb-5">
            <li>
                <a href="javascript:;" class="text-primary hover:underline">Users</a>
            </li>
            <li class="before:content-['/'] ltr:before:mr-1 rtl:before:ml-1">
                <span>Profile</span>
            </li>
        </ul>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 xl:grid-cols-4">
            <!-- Profile Card -->
            <div class="panel">
                <div class="mb-5 flex items-center justify-between">
                    <h5 class="text-lg font-semibold dark:text-white-light">Profile</h5>
                    <a href="{{ route('users/account/settings') }}" class="btn btn-primary rounded-full p-2 ltr:ml-auto rtl:mr-auto">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5">
                            <path opacity="0.5" d="M4 22H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path d="M14.6296 2.92142L13.8881 3.66293L7.07106 10.4799C6.60933 10.9416 6.37846 11.1725 6.17992 11.4271C5.94571 11.7273 5.74491 12.0522 5.58107 12.396C5.44219 12.6874 5.33894 12.9972 5.13245 13.6167L4.25745 16.2417L4.04356 16.8833C3.94194 17.1882 4.02128 17.5243 4.2485 17.7515C4.47573 17.9787 4.81182 18.0581 5.11667 17.9564L5.75834 17.7426L8.38334 16.8675C9.00284 16.6611 9.31256 16.5578 9.60398 16.4189C9.94775 16.2551 10.2727 16.0543 10.5729 15.8201C10.8275 15.6215 11.0583 15.3907 11.5201 14.929L18.3371 8.11195L19.0786 7.37044C20.3071 6.14188 20.3071 4.14999 19.0786 2.92142C17.85 1.69286 15.8581 1.69286 14.6296 2.92142Z" stroke="currentColor" stroke-width="1.5"></path>
                        </svg>
                    </a>
                </div>
                <div class="mb-5">
                    <div class="flex flex-col items-center justify-center">
                        <img src="{{ $profileData['avatar'] }}" alt="image" class="mb-5 h-24 w-24 rounded-full object-cover">
                        <p class="text-xl font-semibold text-primary">{{ $profileData['name'] }}</p>
                        <p class="text-sm text-white-dark mt-1">{{ $profileData['position'] }}</p>
                        <span class="mt-2 inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $profileData['status'] === 'Active' ? 'bg-success-light text-success dark:bg-success dark:text-success-light' : 'bg-danger-light text-danger dark:bg-danger dark:text-danger-light' }}">
                            {{ $profileData['status'] }}
                        </span>
                    </div>
                    <ul class="m-auto mt-5 flex max-w-[200px] flex-col space-y-3 font-semibold text-white-dark text-sm">
                        <li class="flex items-center gap-2">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                            <div>
                                <span class="text-xs text-gray-400 block">Department</span>
                                {{ $profileData['department'] }}
                            </div>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                            <div>
                                <span class="text-xs text-gray-400 block">Joined</span>
                                {{ $profileData['join_date'] }}
                            </div>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                            <div>
                                <span class="text-xs text-gray-400 block">Role</span>
                                {{ $profileData['role'] }}
                            </div>
                        </li>
                        <li>
                            <a href="mailto:{{ $profileData['email'] }}" class="flex items-center gap-2">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"></path>
                                </svg>
                                <span class="truncate text-primary">{{ $profileData['email'] }}</span>
                            </a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                            <span class="whitespace-nowrap" dir="ltr">{{ $profileData['phone'] ?: 'Not Set' }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                            <div>
                                <span class="text-xs text-gray-400 block">Last Login</span>
                                {{ $profileData['last_login'] }}
                            </div>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-xs text-gray-400">ID:</span>
                            <span class="px-2 py-1 bg-light dark:bg-white-dark rounded text-xs font-mono">{{ $profileData['user_id'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="panel lg:col-span-2 xl:col-span-3">
                <div class="mb-5">
                    <h5 class="text-lg font-semibold dark:text-white-light">Account Summary</h5>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div class="rounded border border-[#ebedf2] dark:border-0 dark:bg-[#1b2e4b] p-4">
                        <div class="flex items-center gap-3">
                            <div class="grid h-9 w-9 place-content-center rounded-md bg-success-light text-success dark:bg-success dark:text-success-light">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5"></path>
                                </svg>
                            </div>
                            <div>
                                <h6 class="text-[13px] text-white-dark">Status</h6>
                                <p class="text-base font-semibold text-[#515365] dark:text-white-light">{{ $profileData['status'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded border border-[#ebedf2] dark:border-0 dark:bg-[#1b2e4b] p-4">
                        <div class="flex items-center gap-3">
                            <div class="grid h-9 w-9 place-content-center rounded-md bg-info-light text-info dark:bg-info dark:text-info-light">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke="currentColor" stroke-width="1.5"></path>
                                </svg>
                            </div>
                            <div>
                                <h6 class="text-[13px] text-white-dark">Role</h6>
                                <p class="text-base font-semibold text-[#515365] dark:text-white-light">{{ $profileData['role'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded border border-[#ebedf2] dark:border-0 dark:bg-[#1b2e4b] p-4">
                        <div class="flex items-center gap-3">
                            <div class="grid h-9 w-9 place-content-center rounded-md bg-warning-light text-warning dark:bg-warning dark:text-warning-light">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-5 w-5 shrink-0">
                                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"></path>
                                </svg>
                            </div>
                            <div>
                                <h6 class="text-[13px] text-white-dark">Member Since</h6>
                                <p class="text-base font-semibold text-[#515365] dark:text-white-light">{{ $profileData['created_at'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <a href="{{ route('users/account/settings') }}" class="btn btn-outline-primary flex flex-col items-center gap-2 py-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-6 w-6">
                            <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke="currentColor" stroke-width="1.5"></path>
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke="currentColor" stroke-width="1.5"></path>
                        </svg>
                        <span class="text-sm font-semibold">Settings</span>
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-outline-danger flex flex-col items-center gap-2 py-4">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="h-6 w-6">
                            <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span class="text-sm font-semibold">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
