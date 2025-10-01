@extends('admin.layouts.app')

@section('title', 'User Details')

@section('content')
<div class="space-y-8">
  
  <!-- Header -->
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
      <h3 class="text-2xl font-bold text-gray-800">User Details</h3>
      <p class="text-gray-600">View user information and activity</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3">
      <a href="{{ route('admin.users.edit', $user) }}" 
         class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
        <i class="fas fa-edit"></i>
        <span>Edit User</span>
      </a>
      
      <a href="{{ route('admin.users.index') }}" 
         class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
        <i class="fas fa-arrow-left"></i>
        <span>Back to Users</span>
      </a>
    </div>
  </div>

  <!-- User Information Card -->
  <div class="bg-white rounded-2xl shadow-3d p-8 border border-gray-100/50">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      
      <!-- Avatar and Basic Info -->
      <div class="text-center">
        <div class="w-32 h-32 mx-auto mb-6 rounded-full overflow-hidden shadow-lg">
          <img src="{{ $user->avatar_url }}" 
               alt="{{ $user->name }}" 
               class="w-full h-full object-cover">
        </div>
        
        <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $user->name }}</h4>
        <p class="text-gray-600 mb-4">{{ $user->email }}</p>
        
        <!-- Status Badge -->
        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
          {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
          <i class="fas {{ $user->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-2"></i>
          {{ $user->is_active ? 'Active' : 'Inactive' }}
        </span>
      </div>
      
      <!-- Personal Information -->
      <div class="space-y-6">
        <h5 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">
          Personal Information
        </h5>
        
        <div class="space-y-4">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-amber-600 to-amber-800 rounded-lg flex items-center justify-center">
              <i class="fas fa-user text-white"></i>
            </div>
            <div>
              <p class="text-sm text-gray-500">Full Name</p>
              <p class="font-semibold text-gray-800">{{ $user->name }}</p>
            </div>
          </div>
          
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-amber-700 to-amber-900 rounded-lg flex items-center justify-center">
              <i class="fas fa-envelope text-white"></i>
            </div>
            <div>
              <p class="text-sm text-gray-500">Email Address</p>
              <p class="font-semibold text-gray-800">{{ $user->email }}</p>
            </div>
          </div>
          
          @if($user->phone)
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-amber-800 to-amber-900 rounded-lg flex items-center justify-center">
              <i class="fas fa-phone text-white"></i>
            </div>
            <div>
              <p class="text-sm text-gray-500">Phone Number</p>
              <p class="font-semibold text-gray-800">{{ $user->phone }}</p>
            </div>
          </div>
          @endif
          
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-amber-600 to-amber-800 rounded-lg flex items-center justify-center">
              <i class="fas fa-shield-alt text-white"></i>
            </div>
            <div>
              <p class="text-sm text-gray-500">Role</p>
              <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                {{ $user->role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-amber-50 text-amber-700' }}">
                <i class="fas {{ $user->role === 'admin' ? 'fa-user-shield' : 'fa-user' }} mr-1"></i>
                {{ ucfirst($user->role) }}
              </span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Account Information -->
      <div class="space-y-6">
        <h5 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2">
          Account Information
        </h5>
        
        <div class="space-y-4">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-green-600 to-green-800 rounded-lg flex items-center justify-center">
              <i class="fas fa-calendar-plus text-white"></i>
            </div>
            <div>
              <p class="text-sm text-gray-500">Member Since</p>
              <p class="font-semibold text-gray-800">{{ $user->created_at->format('M d, Y') }}</p>
              <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
            </div>
          </div>
          
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg flex items-center justify-center">
              <i class="fas fa-clock text-white"></i>
            </div>
            <div>
              <p class="text-sm text-gray-500">Last Updated</p>
              <p class="font-semibold text-gray-800">{{ $user->updated_at->format('M d, Y') }}</p>
              <p class="text-xs text-gray-500">{{ $user->updated_at->diffForHumans() }}</p>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>


  <!-- Action Buttons -->
  <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
    <h5 class="text-lg font-semibold text-gray-800 mb-6">Actions</h5>
    
    <div class="flex flex-col sm:flex-row gap-3">
      <a href="{{ route('admin.users.edit', $user) }}" 
         class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
        <i class="fas fa-edit"></i>
        <span>Edit User</span>
      </a>
      
      <button onclick="toggleUserStatus({{ $user->id }}, {{ $user->is_active ? 'false' : 'true' }})"
              class="px-6 py-3 bg-gradient-to-r {{ $user->is_active ? 'from-red-600 to-red-800 hover:from-red-700 hover:to-red-900' : 'from-green-600 to-green-800 hover:from-green-700 hover:to-green-900' }} text-white rounded-xl font-medium transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
        <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }}"></i>
        <span>{{ $user->is_active ? 'Deactivate' : 'Activate' }} User</span>
      </button>
      
      @if(!($user->isAdmin() && \App\Models\User::where('role', 'admin')->count() <= 1))
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
              onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')" 
              class="inline">
          @csrf
          @method('DELETE')
          <button type="submit" 
                  class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-800 text-white rounded-xl font-medium hover:from-red-700 hover:to-red-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
            <i class="fas fa-trash"></i>
            <span>Delete User</span>
          </button>
        </form>
      @endif
    </div>
  </div>
</div>

<script>
async function toggleUserStatus(userId, newStatus) {
  try {
    const response = await fetch(`/admin/users/${userId}/toggle-status`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({ is_active: newStatus })
    });

    const data = await response.json();
    
    if (data.success) {
      location.reload();
    } else {
      alert('Error updating user status: ' + data.message);
    }
  } catch (error) {
    alert('Error updating user status');
  }
}
</script>
@endsection
