@extends('layouts.app')

@section('title', 'User Dashboard - Chief Cook')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <!-- Welcome Header -->
    <div class="text-center mb-8">
        <div class="mx-auto h-20 w-20 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full flex items-center justify-center shadow-lg mb-4">
            <i class="fas fa-user text-white text-3xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ $user->name }}!</h1>
        <p class="text-gray-600 mt-2">Your personal dashboard in Chief Cook</p>
        <div class="mt-4 inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
            <i class="fas fa-user-circle mr-2"></i>
            Regular User
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Recipes -->
        <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-utensils text-white text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['total_recipes'] }}</h3>
            <p class="text-gray-600 text-sm">Total Recipes</p>
        </div>

        <!-- Favorite Recipes -->
        <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-heart text-white text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['favorite_count'] }}</h3>
            <p class="text-gray-600 text-sm">Favorite Recipes</p>
        </div>

        <!-- Recent Recipes -->
        <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-clock text-white text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $stats['recent_recipes'] }}</h3>
            <p class="text-gray-600 text-sm">Recent Recipes</p>
        </div>

        <!-- Member Since -->
        <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20 text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar text-white text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">{{ $stats['member_since'] }}</h3>
            <p class="text-gray-600 text-sm">Member Since</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Quick Actions -->
        <div class="lg:col-span-1">
            <div class="glass backdrop-blur-md rounded-3xl p-6 shadow-2xl border border-white/20 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">
                    <i class="fas fa-bolt text-amber-600 mr-2"></i>
                    Quick Actions
                </h2>
                <div class="space-y-3">
                    <a href="{{ route('recipes.index') }}" class="flex items-center p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl hover:from-green-100 hover:to-emerald-100 transition-all duration-300 group">
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-search text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-green-700">Browse Recipes</h3>
                            <p class="text-sm text-gray-600">Discover new recipes</p>
                        </div>
                    </a>

                    <a href="{{ route('favorites.list') }}" class="flex items-center p-4 bg-gradient-to-r from-red-50 to-pink-50 rounded-xl hover:from-red-100 hover:to-pink-100 transition-all duration-300 group">
                        <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-pink-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-heart text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-red-700">My Favorites</h3>
                            <p class="text-sm text-gray-600">{{ $stats['favorite_count'] }} saved recipes</p>
                        </div>
                    </a>

                    <a href="{{ route('profile') }}" class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl hover:from-blue-100 hover:to-cyan-100 transition-all duration-300 group">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-user-cog text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-blue-700">Profile</h3>
                            <p class="text-sm text-gray-600">Manage your account</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- User Info Card -->
            <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20">
                <h3 class="font-semibold text-gray-900 mb-4">Account Information</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Name:</span>
                        <span class="font-medium text-gray-900">{{ $user->name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-medium text-gray-900">{{ $user->email }}</span>
                    </div>
                    @if($user->phone)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Phone:</span>
                        <span class="font-medium text-gray-900">{{ $user->phone }}</span>
                    </div>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Active
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent & Favorite Recipes -->
        <div class="lg:col-span-2">
            <!-- Favorite Recipes -->
            @if($favoriteRecipes->count() > 0)
            <div class="glass backdrop-blur-md rounded-3xl p-6 shadow-2xl border border-white/20 mb-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        <i class="fas fa-heart text-red-600 mr-2"></i>
                        Your Favorite Recipes
                    </h2>
                    <a href="{{ route('favorites.list') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">
                        View All
                        <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($favoriteRecipes->take(4) as $recipe)
                    <div class="bg-white/50 rounded-xl p-4 hover:bg-white/70 transition-all duration-300">
                        <div class="flex items-center space-x-4">
                            @if($recipe->image_data)
                                <img src="data:{{ $recipe->image_type }};base64,{{ $recipe->image_data }}" 
                                     alt="{{ $recipe->name }}" 
                                     class="w-16 h-16 rounded-lg object-cover">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-r from-amber-400 to-amber-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-utensils text-white"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $recipe->name }}</h3>
                                <p class="text-xs text-gray-600 mt-1">
                                    <i class="fas fa-clock mr-1"></i>{{ $recipe->cook_time }} min
                                    <i class="fas fa-users mr-1 ml-2"></i>{{ $recipe->servings }} servings
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Recent Recipes -->
            <div class="glass backdrop-blur-md rounded-3xl p-6 shadow-2xl border border-white/20">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        <i class="fas fa-clock text-blue-600 mr-2"></i>
                        Latest Recipes
                    </h2>
                    <a href="{{ route('recipes.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                        <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($recentRecipes->take(6) as $recipe)
                    <a href="{{ route('recipes.show', $recipe->id) }}" class="bg-white/50 rounded-xl p-4 hover:bg-white/70 transition-all duration-300 block">
                        <div class="flex items-center space-x-4">
                            @if($recipe->image_data)
                                <img src="data:{{ $recipe->image_type }};base64,{{ $recipe->image_data }}" 
                                     alt="{{ $recipe->name }}" 
                                     class="w-16 h-16 rounded-lg object-cover">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-r from-amber-400 to-amber-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-utensils text-white"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $recipe->name }}</h3>
                                <p class="text-xs text-gray-600 mt-1">
                                    <i class="fas fa-clock mr-1"></i>{{ $recipe->cook_time }} min
                                    <i class="fas fa-users mr-1 ml-2"></i>{{ $recipe->servings }} servings
                                </p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
