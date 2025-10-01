@extends('admin.layouts.app')

@section('title', $recipe->name . ' - Admin Panel')
@section('page-title', 'Recipe Details')
@section('page-description', 'View recipe information')

@section('content')
  <div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h3 class="text-2xl font-bold text-gray-800">{{ $recipe->name }}</h3>
        <p class="text-gray-600">Created {{ $recipe->created_at->diffForHumans() }}</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('admin.recipes.edit', $recipe) }}" 
           class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
          <i class="fas fa-edit"></i>
          <span>Edit Recipe</span>
        </a>
        
        <a href="{{ route('admin.recipes.index') }}" 
           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
          <i class="fas fa-arrow-left"></i>
          <span>Back to Recipes</span>
        </a>
      </div>
    </div>

    <!-- Recipe Image and Basic Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      
      <!-- Image -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-3d overflow-hidden border border-gray-100/50">
          @if($recipe->hasImage())
            <img src="{{ $recipe->getImageDataUrl() }}" 
                 alt="{{ $recipe->name }}" 
                 class="w-full h-64 object-cover">
          @else
            <div class="w-full h-64 bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center">
              <i class="fas fa-utensils text-6xl text-amber-600"></i>
            </div>
          @endif
        </div>
      </div>

      <!-- Basic Info -->
      <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-amber-600 to-amber-800 rounded-lg flex items-center justify-center">
                  <i class="fas fa-clock text-white"></i>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Cook Time</p>
                  <p class="font-semibold text-gray-800">{{ $recipe->cook_time ?? 'Not specified' }}</p>
                </div>
              </div>
              
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-amber-700 to-amber-900 rounded-lg flex items-center justify-center">
                  <i class="fas fa-users text-white"></i>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Servings</p>
                  <p class="font-semibold text-gray-800">{{ $recipe->servings ?? 'Not specified' }}</p>
                </div>
              </div>
            </div>
            
            <div class="space-y-4">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-amber-700 to-amber-900 rounded-lg flex items-center justify-center">
                  <i class="fas fa-calendar text-white"></i>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Created</p>
                  <p class="font-semibold text-gray-800">{{ $recipe->created_at->format('M d, Y') }}</p>
                </div>
              </div>
              
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-amber-800 to-amber-900 rounded-lg flex items-center justify-center">
                  <i class="fas fa-edit text-white"></i>
                </div>
                <div>
                  <p class="text-sm text-gray-500">Last Updated</p>
                  <p class="font-semibold text-gray-800">{{ $recipe->updated_at->format('M d, Y') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tags -->
    @if($recipe->tags && count($recipe->tags) > 0)
      <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center space-x-2">
          <i class="fas fa-tags text-amber-600"></i>
          <span>Tags</span>
        </h4>
        
        <div class="flex flex-wrap gap-3">
          @foreach($recipe->tags as $tag)
            <span class="px-4 py-2 bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 rounded-full font-medium border border-amber-300/50">
              {{ $tag }}
            </span>
          @endforeach
        </div>
      </div>
    @endif

    <!-- Ingredients and Instructions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      
      <!-- Ingredients -->
      <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
        <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
          <i class="fas fa-list-ul text-green-600"></i>
          <span>Ingredients</span>
        </h4>
        
        <div class="space-y-3">
          @foreach(($recipe->ingredients ?? []) as $index => $ingredient)
            <div class="flex items-start space-x-3 p-3 rounded-xl hover:bg-gray-50 transition-colors duration-300">
              <div class="w-6 h-6 bg-gradient-to-r from-green-100 to-green-200 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                <span class="text-xs font-semibold text-green-800">{{ $index + 1 }}</span>
              </div>
              <p class="text-gray-700">{{ $ingredient }}</p>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Instructions -->
      <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
        <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
          <i class="fas fa-clipboard-list text-amber-700"></i>
          <span>Instructions</span>
        </h4>
        
        <div class="space-y-4">
          @foreach(($recipe->steps ?? []) as $index => $step)
            <div class="flex space-x-4">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full flex items-center justify-center">
                  <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                </div>
              </div>
              <div class="flex-1 pt-1">
                <div class="bg-gray-50 rounded-xl p-4">
                  <p class="text-gray-700 leading-relaxed">{{ $step }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Recipe Actions</h4>
          <p class="text-gray-600">Manage this recipe</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
          <a href="{{ route('recipes.show', $recipe->id) }}" 
             target="_blank"
             class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-800 text-white rounded-xl font-medium hover:from-green-700 hover:to-green-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
            <i class="fas fa-external-link-alt"></i>
            <span>View Public</span>
          </a>
          
          <a href="{{ route('admin.recipes.edit', $recipe) }}" 
             class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
            <i class="fas fa-edit"></i>
            <span>Edit Recipe</span>
          </a>
          
          <form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    onclick="return confirm('Are you sure you want to delete this recipe? This action cannot be undone.')"
                    class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-800 text-white rounded-xl font-medium hover:from-red-700 hover:to-red-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
              <i class="fas fa-trash"></i>
              <span>Delete Recipe</span>
            </button>
          </form>
        </div>
      </div>
    </div>

  </div>
@endsection
