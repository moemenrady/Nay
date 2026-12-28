@extends('layouts.app')

@section('content')
    <div class="py-12" dir="ltr">
        <div class="back-nav px-4 sm:px-6 lg:px-8 mb-4 max-w-4xl mx-auto">
            <a href="{{ route('profile') }}" class="btn-back flex items-center text-gray-600 hover:text-gray-900 transition-colors w-fit">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Profile
            </a>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Header Section --}}
            <div class="flex items-center gap-4 mb-2">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center text-white text-2xl sm:text-3xl font-bold shadow-lg shrink-0"
                    style="background: var(--sage)">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold" style="color: var(--olive-dark)">Edit Profile</h1>
                    <p class="text-gray-500 text-sm mt-1">Manage your account settings and preferences.</p>
                </div>
            </div>

            {{-- رسالة نجاح التعديل --}}
            @if (session('status') === 'profile-updated')
                <div class="p-4 text-sm text-green-800 rounded-lg bg-green-50 shadow-sm border border-green-200" role="alert">
                    Your profile has been updated successfully.
                </div>
            @endif

            {{-- 1. Profile Information Form --}}
            <div class="card-nay p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-gray-100">
                <h2 class="text-lg font-bold mb-2 pb-3 border-b border-gray-100" style="color: var(--olive-dark)">
                    Profile Information
                </h2>
                <p class="text-sm text-gray-500 mb-6">
                    Update your account's profile information and email address.
                </p>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700 mb-1">Full Name</label>
                            <input id="name" name="name" type="text" 
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-opacity-50 p-3 border transition-all" 
                                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Address</label>
                            <input id="email" name="email" type="email" 
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-opacity-50 p-3 border transition-all" 
                                value="{{ old('email', $user->email) }}" required autocomplete="username" />
                            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl text-white text-sm font-semibold transition-all hover:opacity-90 shadow-md" 
                            style="background: var(--olive-dark)">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            {{-- 2. Update Password Form --}}
            <div class="card-nay p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-gray-100">
                <h2 class="text-lg font-bold mb-2 pb-3 border-b border-gray-100" style="color: var(--olive-dark)">
                    Update Password
                </h2>
                <p class="text-sm text-gray-500 mb-6">
                    Ensure your account is using a long, random password to stay secure.
                </p>

                <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <label for="current_password" class="block font-medium text-sm text-gray-700 mb-1">Current Password</label>
                        <input id="current_password" name="current_password" type="password" 
                            class="w-full sm:w-2/3 md:w-1/2 border-gray-300 rounded-xl shadow-sm p-3 border transition-all" 
                            autocomplete="current-password" />
                        @error('current_password', 'updatePassword') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">New Password</label>
                        <input id="password" name="password" type="password" 
                            class="w-full sm:w-2/3 md:w-1/2 border-gray-300 rounded-xl shadow-sm p-3 border transition-all" 
                            autocomplete="new-password" />
                        @error('password', 'updatePassword') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-1">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" 
                            class="w-full sm:w-2/3 md:w-1/2 border-gray-300 rounded-xl shadow-sm p-3 border transition-all" 
                            autocomplete="new-password" />
                        @error('password_confirmation', 'updatePassword') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl text-white text-sm font-semibold transition-all hover:opacity-90 shadow-md" 
                            style="background: var(--olive-dark)">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            {{-- 3. Delete Account Form --}}
            <div class="card-nay p-6 sm:p-8 bg-red-50 shadow-sm rounded-2xl border border-red-100">
                <h2 class="text-lg font-bold text-red-600 mb-2 pb-3 border-b border-red-200">
                    Delete Account
                </h2>
                <p class="text-sm text-red-500 mb-6">
                    Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6">
                    @csrf
                    @method('delete')

                    <div>
                        <label for="password_delete" class="block font-medium text-sm text-red-700 mb-1">Confirm Password to Delete</label>
                        <input id="password_delete" name="password" type="password" 
                            class="w-full sm:w-2/3 md:w-1/2 border-red-300 focus:border-red-500 focus:ring-red-500 rounded-xl shadow-sm p-3 border transition-all" 
                            placeholder="Enter your password" />
                        @error('password', 'userDeletion') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-red-600 text-white text-sm font-bold transition-all hover:bg-red-700 shadow-md">
                            Delete Account
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection