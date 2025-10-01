@extends('admin.layouts.app')

@section('title', 'Create Admin - Admin Panel')
@section('page-title', 'Create New Admin')
@section('page-description', 'Add a new administrator to the system')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50">
      
      <!-- Header -->
      <div class="flex items-center justify-between mb-8">
        <div>
          <h3 class="text-2xl font-bold text-gray-800 mb-2">Admin Information</h3>
          <p class="text-gray-600">Fill in the details to create a new administrator account</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
          <i class="fas fa-arrow-left"></i>
          <span>Back to Admins</span>
        </a>
      </div>

      <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-8">
        @csrf
        
        <!-- Personal Information -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-user text-amber-600"></i>
            <span>Personal Information</span>
          </h4>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-user text-amber-600"></i>
                <span>Full Name</span>
              </label>
              <input type="text" 
                     name="name" 
                     value="{{ old('name') }}" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('name') border-red-300 @enderror"
                     placeholder="John Doe"
                     required>
              @error('name')
                <p class="text-red-600 text-sm">{{ $message }}</p>
              @enderror
            </div>

            <!-- Phone -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-phone text-amber-600"></i>
                <span>Phone Number</span>
              </label>
              <input type="tel" 
                     name="phone" 
                     value="{{ old('phone') }}" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('phone') border-red-300 @enderror"
                     placeholder="+201 012 3456 7890">
              @error('phone')
                <p class="text-red-600 text-sm">{{ $message }}</p>
              @enderror
            </div>
          </div>


        </div>

        <!-- Account Information -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-key text-amber-600"></i>
          </h4>
          
          <!-- Email -->
          <div class="mb-6 space-y-2">
            <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
              <i class="fas fa-envelope text-amber-600"></i>
              <span>Email Address</span>
            </label>
            <input type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('email') border-red-300 @enderror"
                   placeholder="user@chiefcook.com"
            @error('email')
              <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Password -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-lock text-amber-600"></i>
                <span>Password</span>
              </label>
              <input type="password" 
                     name="password" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('password') border-red-300 @enderror"
                     placeholder="Enter password"
                     required>
              @error('password')
                <p class="text-red-600 text-sm">{{ $message }}</p>
              @enderror
            </div>

            <!-- Confirm Password -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-lock text-amber-600"></i>
                <span>Confirm Password</span>
              </label>
              <input type="password" 
                     name="password_confirmation" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm"
                     placeholder="Confirm password"
                     required>
            </div>
          </div>
        </div>

        <!-- Status -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-cog text-amber-600"></i>
            <span>Account Status</span>
          </h4>
          
          <!-- Hidden role field - always admin -->
          <input type="hidden" name="role" value="admin">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Role Display (Read-only) -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-user-shield text-amber-600"></i>
                <span>Account Type</span>
              </label>
              <div class="w-full px-4 py-3 rounded-2xl border border-gray-200 bg-gray-50 text-gray-700 flex items-center">
                <i class="fas fa-user-shield mr-2 text-amber-600"></i>
                <span class="font-medium">Administrator</span>
              </div>
            </div>

            <!-- Status -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-toggle-on text-amber-600"></i>
                <span>Account Status</span>
              </label>
              <div class="flex items-center space-x-4 pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                  <input type="radio" 
                         name="is_active" 
                         value="1" 
                         {{ old('is_active', '1') === '1' ? 'checked' : '' }}
                         class="w-4 h-4 text-amber-600 focus:ring-amber-500 border-gray-300">
                  <span class="text-sm text-gray-700">Active</span>
                </label>
                <label class="flex items-center space-x-2 cursor-pointer">
                  <input type="radio" 
                         name="is_active" 
                         value="0" 
                         {{ old('is_active') === '0' ? 'checked' : '' }}
                         class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300">
                  <span class="text-sm text-gray-700">Inactive</span>
                </label>
              </div>
            </div>
          </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
          <a href="{{ route('admin.users.index') }}" 
             class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300">
            Cancel
          </a>
          
          <button type="submit" 
                  class="px-8 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
            <i class="fas fa-user-plus"></i>
            <span>Create User</span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
