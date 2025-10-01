@extends('admin.layouts.app')

@section('title', 'Admins Management - Admin Panel')
@section('page-title', 'Admins Management')
@section('page-description', 'Manage system administrators')

@section('content')
  <!-- Filters and Search -->
  <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50 mb-8">
    <form method="GET" action="{{ route('admin.users.index') }}" class="space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- Search -->
        <div class="md:col-span-2">
          <div class="relative">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Search admins by name, email, or phone..." 
                   class="w-full pl-12 pr-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-gray-50 focus:bg-white">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
          </div>
        </div>

        <!-- Status Filter -->
        <div>
          <select name="status" 
                  class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-gray-50 focus:bg-white">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
        </div>
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <button type="submit" 
                  class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105">
            <i class="fas fa-search mr-2"></i>Search
          </button>
          
          @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.users.index') }}" 
               class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300">
              <i class="fas fa-times mr-2"></i>Clear Filters
            </a>
          @endif
        </div>

        <div class="text-sm text-gray-500">
          Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
        </div>
      </div>
    </form>
  </div>

  <!-- Users Table -->
  <div class="bg-white rounded-3xl shadow-3d border border-gray-100/50 overflow-hidden">
    <div class="p-6 border-b border-gray-200/50">
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-bold text-gray-800">All Admins</h3>
        <a href="{{ route('admin.users.create') }}" 
           class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-medium hover:from-green-600 hover:to-emerald-600 transition-all duration-300 hover:scale-105">
          <i class="fas fa-user-shield mr-2"></i>Add New Admin
        </a>
      </div>
    </div>

    @if($users->count() > 0)
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admin</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
              <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @foreach($users as $user)
              <tr class="hover:bg-gray-50 transition-colors duration-300">
                <!-- User Info -->
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-4">
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}" 
                         class="w-12 h-12 rounded-full">
                    <div>
                      <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                      <p class="text-sm text-gray-500">Administrator</p>
                    </div>
                  </div>
                </td>

                <!-- Contact -->
                <td class="px-6 py-4">
                  <div class="space-y-1">
                    <p class="text-sm text-gray-900">{{ $user->email }}</p>
                    @if($user->phone)
                      <p class="text-sm text-gray-500">{{ $user->phone }}</p>
                    @endif
                  </div>
                </td>

                <!-- Status -->
                <td class="px-6 py-4">
                  <button onclick="toggleUserStatus({{ $user->id }}, {{ $user->is_active ? 'false' : 'true' }})"
                          class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium transition-all duration-300 hover:scale-105
                            {{ $user->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                    <i class="fas {{ $user->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                  </button>
                </td>

                <!-- Joined Date -->
                <td class="px-6 py-4 text-sm text-gray-500">
                  {{ $user->created_at->format('M d, Y') }}
                  <br>
                  <span class="text-xs">{{ $user->created_at->diffForHumans() }}</span>
                </td>

                <!-- Actions -->
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.users.show', $user) }}" 
                       class="p-2 text-amber-600 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition-all duration-300">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="p-2 text-green-600 hover:text-green-700 hover:bg-green-50 rounded-lg transition-all duration-300">
                      <i class="fas fa-edit"></i>
                    </a>
                    @if(!($user->isAdmin() && \App\Models\User::where('role', 'admin')->count() <= 1))
                      <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                            onsubmit="return confirm('Are you sure you want to delete this user?')" 
                            class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="p-2 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-all duration-300">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200/50">
          {{ $users->appends(request()->query())->links() }}
        </div>
      @endif
    @else
      <!-- Empty State -->
      <div class="text-center py-16">
        <div class="w-24 h-24 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center mx-auto mb-6">
          <i class="fas fa-users text-4xl text-amber-600"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-4">No Users Found</h3>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
          @if(request()->hasAny(['search', 'role', 'status']))
            No users match your current filters. Try adjusting your search criteria.
          @else
            There are no admins in the system yet. Create the first admin to get started.
          @endif
        </p>
        <a href="{{ route('admin.users.create') }}" 
           class="btn-gradient px-8 py-4 rounded-2xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300 inline-flex items-center space-x-2">
          <i class="fas fa-user-shield"></i>
          <span>Add First Admin</span>
        </a>
      </div>
    @endif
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
          alert(data.message || 'Failed to update user status');
        }
      } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while updating user status');
      }
    }
  </script>
@endsection
