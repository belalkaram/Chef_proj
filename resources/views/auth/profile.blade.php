@extends('layouts.app')

@section('title', 'Profile - Chief Cook')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="mx-auto h-20 w-20 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full flex items-center justify-center shadow-lg mb-4">
            <i class="fas fa-user text-white text-3xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Profile</h1>
        <p class="text-gray-600 mt-2">Manage your personal information</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Info Card -->
        <div class="lg:col-span-1">
            <div class="glass backdrop-blur-md rounded-3xl p-6 shadow-2xl border border-white/20">
                <div class="text-center">
                    <div class="mx-auto h-24 w-24 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full flex items-center justify-center shadow-lg mb-4">
                        <span class="text-white text-2xl font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">{{ auth()->user()->name }}</h2>
                    <p class="text-gray-600 text-sm">{{ auth()->user()->email }}</p>
                    
                    @if(auth()->user()->phone)
                    <p class="text-gray-600 text-sm mt-1">
                        <i class="fas fa-phone text-amber-600 mr-1"></i>
                        {{ auth()->user()->phone }}
                    </p>
                    @endif
                    
                    <div class="mt-4 flex items-center justify-center space-x-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Active Account
                        </span>
                    </div>
                    
                    <div class="mt-6 text-sm text-gray-500">
                        <p>Member since {{ auth()->user()->created_at->format('Y/m/d') }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="mt-6 glass backdrop-blur-md rounded-2xl p-6 border border-white/20">
                <h3 class="font-semibold text-gray-900 mb-4">Quick Stats</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Favorite Recipes</span>
                        <span class="font-semibold text-amber-600">0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Last Visit</span>
                        <span class="font-semibold text-gray-900">Today</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Form -->
        <div class="lg:col-span-2">
            <div class="glass backdrop-blur-md rounded-3xl p-8 shadow-2xl border border-white/20">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Update Personal Information</h2>
                
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-amber-600 mr-2"></i>Full Name
                        </label>
                        <input 
                            id="name" 
                            name="name" 
                            type="text" 
                            required 
                            value="{{ old('name', auth()->user()->name) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 bg-white/50 backdrop-blur-sm @error('name') border-red-500 @enderror"
                            placeholder="Enter your full name"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-amber-600 mr-2"></i>Email Address
                        </label>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            required 
                            value="{{ old('email', auth()->user()->email) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 bg-white/50 backdrop-blur-sm @error('email') border-red-500 @enderror"
                            placeholder="Enter your email address"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Phone Field -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone text-amber-600 mr-2"></i>Phone Number
                        </label>
                        <input 
                            id="phone" 
                            name="phone" 
                            type="tel" 
                            value="{{ old('phone', auth()->user()->phone) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 bg-white/50 backdrop-blur-sm @error('phone') border-red-500 @enderror"
                            placeholder="Enter your phone number"
                        >
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password Change Section -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h3>
                        <p class="text-sm text-gray-600 mb-4">Leave empty if you don't want to change your password</p>
                        
                        <!-- Current Password -->
                        <div class="mb-4">
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock text-amber-600 mr-2"></i>Current Password
                            </label>
                            <div class="relative">
                                <input 
                                    id="current_password" 
                                    name="current_password" 
                                    type="password" 
                                    class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 bg-white/50 backdrop-blur-sm @error('current_password') border-red-500 @enderror"
                                    placeholder="Enter your current password"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('current_password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                                >
                                    <i class="fas fa-eye" id="current_password-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-key text-amber-600 mr-2"></i>New Password
                            </label>
                            <div class="relative">
                                <input 
                                    id="password" 
                                    name="password" 
                                    type="password" 
                                    class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 bg-white/50 backdrop-blur-sm @error('password') border-red-500 @enderror"
                                    placeholder="Enter your new password"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('password')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                                >
                                    <i class="fas fa-eye" id="password-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-key text-amber-600 mr-2"></i>Confirm New Password
                            </label>
                            <div class="relative">
                                <input 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    type="password" 
                                    class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 bg-white/50 backdrop-blur-sm"
                                    placeholder="Re-enter your new password"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                                >
                                    <i class="fas fa-eye" id="password_confirmation-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex space-x-4">
                        <button 
                            type="submit" 
                            class="flex-1 group relative flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-all duration-300 transform hover:scale-105 shadow-lg"
                        >
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-save group-hover:animate-pulse"></i>
                            </span>
                            Save Changes
                        </button>
                        
                        <a 
                            href="{{ route('recipes.index') }}" 
                            class="flex-1 group relative flex justify-center py-3 px-4 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white/50 hover:bg-white/70 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-300"
                        >
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fas fa-arrow-left"></i>
                            </span>
                            Back to Home
                        </a>
                    </div>
                </form>
            </div>

            <!-- Danger Zone -->
            <div class="mt-8 glass backdrop-blur-md rounded-2xl p-6 border border-red-200 bg-red-50/50">
                <h3 class="text-lg font-semibold text-red-900 mb-4">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Danger Zone
                </h3>
                <p class="text-sm text-red-700 mb-4">
                    These actions cannot be undone. Please be sure before proceeding.
                </p>
                <button 
                    onclick="confirmDeleteAccount()"
                    class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition-colors duration-300"
                >
                    <i class="fas fa-trash mr-2"></i>
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const eye = document.getElementById(fieldId + '-eye');
    
    if (field.type === 'password') {
        field.type = 'text';
        eye.classList.remove('fa-eye');
        eye.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        eye.classList.remove('fa-eye-slash');
        eye.classList.add('fa-eye');
    }
}

function confirmDeleteAccount() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        if (confirm('Final confirmation: All your data will be permanently deleted. Do you want to continue?')) {
            // Here you would send a request to delete the account
            alert('This feature will be implemented soon');
        }
    }
}

// Add form validation feedback
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && this.value.trim() === '') {
                this.classList.add('border-red-500');
            } else if (this.value.trim() !== '') {
                this.classList.remove('border-red-500');
                this.classList.add('border-green-500');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('border-red-500')) {
                this.classList.remove('border-red-500');
            }
        });
    });
    
    // Password confirmation validation
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    
    function validatePasswordMatch() {
        if (password.value && passwordConfirmation.value) {
            if (password.value === passwordConfirmation.value) {
                passwordConfirmation.classList.remove('border-red-500');
                passwordConfirmation.classList.add('border-green-500');
            } else {
                passwordConfirmation.classList.remove('border-green-500');
                passwordConfirmation.classList.add('border-red-500');
            }
        }
    }
    
    password.addEventListener('input', validatePasswordMatch);
    passwordConfirmation.addEventListener('input', validatePasswordMatch);
});
</script>
@endsection
