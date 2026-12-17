@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <!-- ========================================= -->
        <!-- PAGE HEADER -->
        <!-- ========================================= -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center justify-center gap-3">
                <span class="text-4xl">👤</span>
                My Profile
            </h1>
            <p class="text-sm text-gray-500 mt-1">Manage your account settings and preferences</p>
        </div>

        <!-- ========================================= -->
        <!-- PROFILE CARD -->
        <!-- ========================================= -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <!-- ========================================= -->
            <!-- PROFILE HEADER - FIXED CONTRAST -->
            <!-- ========================================= -->
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-500 px-6 sm:px-8 py-8">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <!-- Avatar -->
                    <div class="relative">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ffffff&color=16a34a&size=120&bold=true"
                            class="w-28 h-28 rounded-full border-4 border-white/50 shadow-lg"
                            alt="{{ Auth::user()->name }}"
                        >
                        <div class="absolute bottom-0 right-0 w-5 h-5 bg-emerald-500 rounded-full border-2 border-white"></div>
                    </div>

                    <!-- User Info - WHITE TEXT for dark background -->
                    <div class="text-center sm:text-left">
                        <h2 class="text-2xl font-bold text-white">{{ Auth::user()->name }}</h2>
                        <p class="text-emerald-100 text-sm">{{ Auth::user()->email }}</p>
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mt-3">
                            <span class="text-xs bg-white/20 text-white px-3 py-1 rounded-full">
                                🩺 Patient
                            </span>
                            <span class="text-xs bg-white/20 text-white px-3 py-1 rounded-full">
                                📅 Joined {{ Auth::user()->created_at->format('M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================= -->
            <!-- PROFILE CONTENT -->
            <!-- ========================================= -->
            <div class="p-6 sm:p-8 space-y-6">

                <!-- ========================================= -->
                <!-- UPDATE PROFILE - FIXED FORM -->
                <!-- ========================================= -->
                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xl">✏️</span>
                        <div>
                            <h3 class="font-bold text-gray-800">Profile Information</h3>
                            <p class="text-xs text-gray-500">Update your account details</p>
                        </div>
                    </div>
                    
                    <!-- ========================================= -->
                    <!-- PROFILE FORM WITH PROPER STYLING -->
                    <!-- ========================================= -->
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Name
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', Auth::user()->name) }}"
                                class="w-full px-4 py-2.5 text-gray-800 bg-white border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                                required
                                autofocus
                            >
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Email
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', Auth::user()->email) }}"
                                class="w-full px-4 py-2.5 text-gray-800 bg-white border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                                required
                            >
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition">
                                Save Changes
                            </button>
                            @if(session('status') === 'profile-updated')
                                <p class="text-sm text-emerald-600">✅ Profile updated!</p>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- ========================================= -->
                <!-- UPDATE PASSWORD -->
                <!-- ========================================= -->
                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xl">🔒</span>
                        <div>
                            <h3 class="font-bold text-gray-800">Change Password</h3>
                            <p class="text-xs text-gray-500">Update your password to keep your account secure</p>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                Current Password
                            </label>
                            <input
                                id="current_password"
                                type="password"
                                name="current_password"
                                class="w-full px-4 py-2.5 text-gray-800 bg-white border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                                required
                            >
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                New Password
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="w-full px-4 py-2.5 text-gray-800 bg-white border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                                required
                            >
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                Confirm New Password
                            </label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="w-full px-4 py-2.5 text-gray-800 bg-white border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                                required
                            >
                        </div>

                        <!-- Submit -->
                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition">
                                Update Password
                            </button>
                            @if(session('status') === 'password-updated')
                                <p class="text-sm text-emerald-600">✅ Password updated!</p>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- ========================================= -->
                <!-- DELETE ACCOUNT -->
                <!-- ========================================= -->
                <div class="bg-red-50 rounded-xl p-5 border border-red-200">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xl">⚠️</span>
                        <div>
                            <h3 class="font-bold text-red-700">Delete Account</h3>
                            <p class="text-xs text-red-600/70">Permanently delete your account and all data</p>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-red-700 mb-1">
                                Confirm Password
                            </label>
                            <input
                                id="delete_password"
                                type="password"
                                name="password"
                                placeholder="Enter your password to confirm"
                                class="w-full px-4 py-2.5 text-gray-800 bg-white border border-red-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition"
                                required
                            >
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="mt-4 px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition">
                            Delete Account
                        </button>
                    </form>
                </div>

              
        <!-- ========================================= -->
        <!-- FOOTER -->
        <!-- ========================================= -->
        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400">🩺 MedAware — Your Health Companion</p>
        </div>
    </div>
</div>
@endsection