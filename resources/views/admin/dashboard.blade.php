@extends('admin.layouts.app')

@section('title', 'Dashboard - Admin')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your Chief Cook system')

@section('content')
  <!-- Statistics Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Total Users -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50 hover-lift">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Total Users</p>
          <p class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
          <p class="text-sm text-green-600 flex items-center mt-1">
            <i class="fas fa-arrow-up mr-1"></i>
            +12% from last month
          </p>
        </div>
        <div class="w-16 h-16 bg-gradient-to-r from-amber-600 to-amber-800 rounded-2xl flex items-center justify-center">
          <i class="fas fa-users text-white text-2xl"></i>
        </div>
      </div>
    </div>

    <!-- Active Users -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50 hover-lift">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Active Users</p>
          <p class="text-3xl font-bold text-gray-900">{{ $stats['active_users'] }}</p>
          <p class="text-sm text-green-600 flex items-center mt-1">
            <i class="fas fa-arrow-up mr-1"></i>
            +8% from last month
          </p>
        </div>
        <div class="w-16 h-16 bg-gradient-to-r from-amber-700 to-amber-900 rounded-2xl flex items-center justify-center">
          <i class="fas fa-user-check text-white text-2xl"></i>
        </div>
      </div>
    </div>

    <!-- Total Recipes -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50 hover-lift">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Total Recipes</p>
          <p class="text-3xl font-bold text-gray-900">{{ $stats['total_recipes'] }}</p>
          <p class="text-sm text-green-600 flex items-center mt-1">
            <i class="fas fa-arrow-up mr-1"></i>
            +15% from last month
          </p>
        </div>
        <div class="w-16 h-16 bg-gradient-to-r from-amber-800 to-amber-900 rounded-2xl flex items-center justify-center">
          <i class="fas fa-utensils text-white text-2xl"></i>
        </div>
      </div>
    </div>

    <!-- Regular Users -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50 hover-lift">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Regular Users</p>
          <p class="text-3xl font-bold text-gray-900">{{ $stats['regular_users'] ?? 0 }}</p>
          <p class="text-sm text-blue-600 flex items-center mt-1">
            <i class="fas fa-user mr-1"></i>
            Standard users
          </p>
        </div>
        <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl flex items-center justify-center">
          <i class="fas fa-users text-white text-2xl"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts and Recent Activity -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    
    <!-- Monthly Users Chart -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Monthly User Registrations</h3>
        <div class="flex items-center space-x-2 text-sm text-gray-500">
          <i class="fas fa-calendar"></i>
          <span>{{ date('Y') }}</span>
        </div>
      </div>
      
      <div class="h-64 flex items-end justify-between space-x-2">
        @for($i = 1; $i <= 12; $i++)
          @php
            $monthData = $monthlyUsers->firstWhere('month', $i);
            $count = $monthData ? $monthData->count : 0;
            $maxHeight = $monthlyUsers->max('count') ?: 1;
            $height = $maxHeight > 0 ? ($count / $maxHeight) * 200 : 0;
          @endphp
          <div class="flex-1 flex flex-col items-center">
            <div class="w-full bg-gradient-to-t from-amber-600 to-amber-800 rounded-t-lg transition-all duration-500 hover:from-amber-700 hover:to-amber-900" 
                 style="height: {{ $height }}px; min-height: 4px;">
            </div>
            <span class="text-xs text-gray-500 mt-2">{{ date('M', mktime(0, 0, 0, $i, 1)) }}</span>
            <span class="text-xs font-semibold text-gray-700">{{ $count }}</span>
          </div>
        @endfor
      </div>
    </div>

    <!-- Popular Recipe Tags -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Popular Recipe Tags</h3>
        <a href="{{ route('admin.recipes.index') }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium">
          View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>
      
      <div class="space-y-4">
        @foreach($recipesByTags->take(8) as $tag => $count)
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <div class="w-3 h-3 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full"></div>
              <span class="text-gray-700 font-medium">{{ $tag }}</span>
            </div>
            <div class="flex items-center space-x-2">
              <div class="w-20 h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-amber-600 to-amber-800 rounded-full transition-all duration-500" 
                     style="width: {{ ($count / $recipesByTags->max()) * 100 }}%"></div>
              </div>
              <span class="text-sm font-semibold text-gray-600 w-8 text-right">{{ $count }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Recent Admins -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Recent Admins</h3>
        <div class="flex items-center space-x-2">
          <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
            <i class="fas fa-crown mr-1"></i>
            {{ $stats['admin_users'] }}
          </span>
        </div>
      </div>
      
      <div class="space-y-4">
        @forelse($stats['recent_admins'] as $admin)
          <div class="flex items-center space-x-4 p-3 rounded-2xl hover:bg-amber-50 transition-colors duration-300">
            <img src="{{ $admin->avatar_url }}" 
                 alt="{{ $admin->name }}" 
                 class="w-12 h-12 rounded-full border-2 border-amber-200">
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-gray-900 truncate">{{ $admin->name }}</p>
              <p class="text-sm text-gray-500 truncate">{{ $admin->email }}</p>
            </div>
            <div class="text-right">
              <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                <i class="fas fa-shield-alt mr-1"></i>
                Admin
              </span>
              <p class="text-xs text-gray-500 mt-1">{{ $admin->created_at->diffForHumans() }}</p>
            </div>
          </div>
        @empty
          <div class="text-center py-8 text-gray-500">
            <i class="fas fa-user-shield text-4xl mb-4"></i>
            <p>No admins found</p>
          </div>
        @endforelse
      </div>
    </div>

    <!-- Recent Regular Users -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Recent Users</h3>
        <div class="flex items-center space-x-2">
          <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
            <i class="fas fa-user mr-1"></i>
            {{ $stats['regular_users'] ?? 0 }}
          </span>
        </div>
      </div>
      
      <div class="space-y-4">
        @forelse($stats['recent_regular_users'] as $user)
          <div class="flex items-center space-x-4 p-3 rounded-2xl hover:bg-blue-50 transition-colors duration-300">
            <img src="{{ $user->avatar_url }}" 
                 alt="{{ $user->name }}" 
                 class="w-12 h-12 rounded-full border-2 border-blue-200">
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-gray-900 truncate">{{ $user->name }}</p>
              <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
            </div>
            <div class="text-right">
              <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                <i class="fas fa-user mr-1"></i>
                User
              </span>
              <p class="text-xs text-gray-500 mt-1">{{ $user->created_at->diffForHumans() }}</p>
            </div>
          </div>
        @empty
          <div class="text-center py-8 text-gray-500">
            <i class="fas fa-users text-4xl mb-4"></i>
            <p>No users found</p>
          </div>
        @endforelse
      </div>
    </div>

    <!-- Recent Recipes -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Recent Recipes</h3>
        <a href="{{ route('admin.recipes.index') }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium">
          View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>
      
      <div class="space-y-4">
        @forelse($stats['recent_recipes'] as $recipe)
          <div class="flex items-center space-x-4 p-3 rounded-2xl hover:bg-gray-50 transition-colors duration-300">
            @if($recipe->hasImage())
              <img src="{{ $recipe->getImageDataUrl() }}" 
                   alt="{{ $recipe->name }}" 
                   class="w-12 h-12 rounded-xl object-cover">
            @else
              <div class="w-12 h-12 bg-gradient-to-br from-amber-100 to-amber-200 rounded-xl flex items-center justify-center">
                <i class="fas fa-utensils text-amber-600"></i>
              </div>
            @endif
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-gray-900 truncate">{{ $recipe->name }}</p>
              <div class="flex items-center space-x-4 text-sm text-gray-500">
                <span><i class="fas fa-clock mr-1 text-amber-600"></i>{{ $recipe->cook_time ?? 'N/A' }}</span>
                <span><i class="fas fa-users mr-1 text-amber-600"></i>{{ $recipe->servings ?? 'N/A' }}</span>
              </div>
            </div>
            <div class="text-right">
              <div class="flex flex-wrap gap-1 justify-end mb-1">
                @foreach(($recipe->tags ?? []) as $tag)
                  @if($loop->index < 2)
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                      {{ $tag }}
                    </span>
                  @endif
                @endforeach
                @if(count($recipe->tags ?? []) > 2)
                  <span class="text-xs text-gray-500">+{{ count($recipe->tags) - 2 }}</span>
                @endif
              </div>
              <p class="text-xs text-gray-500">{{ $recipe->created_at->diffForHumans() }}</p>
            </div>
          </div>
        @empty
          <div class="text-center py-8 text-gray-500">
            <i class="fas fa-utensils text-4xl mb-4"></i>
            <p>No recipes found</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>

    <!-- Newsletter Subscribers -->
    <div class="bg-white rounded-3xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">Newsletter Subscribers</h3>
        <div class="flex items-center space-x-2">
          <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
            <i class="fas fa-envelope mr-1"></i>
            {{ $stats['total_subscribers'] ?? 0 }}
          </span>
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-4 text-center">
          <div class="w-12 h-12 bg-gradient-to-r from-amber-600 to-amber-800 rounded-xl flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-envelope text-white text-lg"></i>
          </div>
          <h4 class="text-xl font-bold text-gray-800">{{ $stats['total_subscribers'] ?? 0 }}</h4>
          <p class="text-sm text-gray-600">Total Subscribers</p>
        </div>
        
        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-4 text-center">
          <div class="w-12 h-12 bg-gradient-to-r from-green-600 to-green-800 rounded-xl flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-chart-line text-white text-lg"></i>
          </div>
          <h4 class="text-xl font-bold text-gray-800">{{ $stats['recent_subscribers']->count() ?? 0 }}</h4>
          <p class="text-sm text-gray-600">Recent Subscriptions</p>
        </div>
        
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl p-4 text-center">
          <div class="w-12 h-12 bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-bell text-white text-lg"></i>
          </div>
          <h4 class="text-xl font-bold text-gray-800">{{ $stats['unread_count'] ?? 0 }}</h4>
          <p class="text-sm text-gray-600">Unread Notifications</p>
        </div>
      </div>
    </div>
  </div>
@endsection
