@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="space-y-8">
  
  <!-- Header -->
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
      <h3 class="text-2xl font-bold text-gray-800">Edit User</h3>
      <p class="text-gray-600">Update user information and settings</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3">
      <a href="{{ route('admin.users.show', $user) }}" 
         class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
        <i class="fas fa-eye"></i>
        <span>View User</span>
      </a>
      
      <a href="{{ route('admin.users.index') }}" 
         class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
        <i class="fas fa-arrow-left"></i>
        <span>Back to Users</span>
      </a>
    </div>
  </div>

  <!-- Edit Form -->
  <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-8">
    @csrf
    @method('PUT')
    
    <!-- Personal Information -->
    <div class="bg-white rounded-2xl shadow-3d p-8 border border-gray-100/50">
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
                 value="{{ old('name', $user->name) }}" 
                 class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('name') border-red-300 @enderror"
                 placeholder="Enter full name"
                 required>
          @error('name')
            <p class="text-red-600 text-sm">{{ $message }}</p>
          @enderror
        </div>

        <!-- Email -->
        <div class="space-y-2">
          <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-envelope text-amber-600"></i>
            <span>Email Address</span>
          </label>
          <input type="email" 
                 name="email" 
                 value="{{ old('email', $user->email) }}" 
                 class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('email') border-red-300 @enderror"
                 placeholder="Enter email address"
                 required>
          @error('email')
            <p class="text-red-600 text-sm">{{ $message }}</p>
          @enderror
        </div>

        <!-- Phone -->
        <div class="space-y-2">
          <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-phone text-amber-600"></i>
            <span>Phone Number (Optional)</span>
          </label>
          <input type="tel" 
                 name="phone" 
                 value="{{ old('phone', $user->phone) }}" 
                 class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('phone') border-red-300 @enderror"
                 placeholder="Enter phone number">
          @error('phone')
            <p class="text-red-600 text-sm">{{ $message }}</p>
          @enderror
        </div>

      </div>

    </div>

    <!-- Account Settings -->
    <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
      <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
        <i class="fas fa-cog text-amber-600"></i>
        <span>Account Settings</span>
      </h4>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Role -->
        <div class="space-y-2">
          <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-shield-alt text-amber-600"></i>
            <span>User Role</span>
          </label>
          <select name="role" 
                  class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('role') border-red-300 @enderror">
            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
          </select>
          @error('role')
            <p class="text-red-600 text-sm">{{ $message }}</p>
          @enderror
        </div>

        <!-- Status -->
        <div class="space-y-2">
          <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-toggle-on text-amber-600"></i>
            <span>Account Status</span>
          </label>
          <select name="is_active" 
                  class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('is_active') border-red-300 @enderror">
            <option value="1" {{ old('is_active', $user->is_active) ? 'selected' : '' }}>Active</option>
            <option value="0" {{ !old('is_active', $user->is_active) ? 'selected' : '' }}>Inactive</option>
          </select>
          @error('is_active')
            <p class="text-red-600 text-sm">{{ $message }}</p>
          @enderror
        </div>
      </div>
    </div>

    <!-- Password Change (Optional) -->
    <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
      <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
        <i class="fas fa-key text-amber-600"></i>
        <span>Change Password (Optional)</span>
      </h4>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- New Password -->
        <div class="space-y-2">
          <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-lock text-amber-600"></i>
            <span>New Password</span>
          </label>
          <div class="relative">
            <input type="password" 
                   name="password" 
                   id="password"
                   class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('password') border-red-300 @enderror"
                   placeholder="Leave blank to keep current password">
            <button type="button" 
                    onclick="togglePassword('password')"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-amber-600 transition-colors duration-300">
              <i class="fas fa-eye" id="password-toggle"></i>
            </button>
          </div>
          @error('password')
            <p class="text-red-600 text-sm">{{ $message }}</p>
          @enderror
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
          <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-lock text-amber-600"></i>
            <span>Confirm New Password</span>
          </label>
          <div class="relative">
            <input type="password" 
                   name="password_confirmation" 
                   id="password_confirmation"
                   class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm"
                   placeholder="Confirm new password">
            <button type="button" 
                    onclick="togglePassword('password_confirmation')"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-amber-600 transition-colors duration-300">
              <i class="fas fa-eye" id="password_confirmation-toggle"></i>
            </button>
          </div>
        </div>
      </div>
      
      <div class="mt-4 p-4 bg-amber-100 rounded-xl">
        <p class="text-sm text-amber-800">
          <i class="fas fa-info-circle mr-2"></i>
          Leave password fields blank if you don't want to change the current password.
        </p>
      </div>
    </div>

    <!-- Submit Buttons -->
    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
      <a href="{{ route('admin.users.show', $user) }}" 
         class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300">
        Cancel
      </a>
      
      <button type="submit" 
              class="px-8 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg">
        <i class="fas fa-save mr-2"></i>Update User
      </button>
    </div>
  </form>
</div>

<script>
function togglePassword(fieldId) {
  const field = document.getElementById(fieldId);
  const toggle = document.getElementById(fieldId + '-toggle');
  
  if (field.type === 'password') {
    field.type = 'text';
    toggle.classList.remove('fa-eye');
    toggle.classList.add('fa-eye-slash');
  } else {
    field.type = 'password';
    toggle.classList.remove('fa-eye-slash');
    toggle.classList.add('fa-eye');
  }
}
</script>
@endsection
