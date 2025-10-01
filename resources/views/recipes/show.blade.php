@extends('layouts.app')

@section('title', $recipe->name . ' - Chief Cook')

@section('content')
  <!-- Back Navigation -->
  <div class="mb-8 animate-fade-in-up">
    <a href="{{ route('recipes.index') }}" 
       class="inline-flex items-center space-x-2 text-gray-600 hover:text-amber-700 transition-colors duration-300 group">
      <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-300"></i>
      <span>Back to Recipes</span>
    </a>
  </div>

  <!-- Recipe Header -->
  <div class="relative mb-12 animate-fade-in-up">
    <div class="bg-white rounded-3xl shadow-3d overflow-hidden border border-gray-100/50">
      
      <!-- Hero Image Section -->
      @if($recipe->hasImage())
        <div class="relative h-96 md:h-[500px] overflow-hidden">
          <img src="{{ $recipe->getImageDataUrl() }}" 
               alt="{{ $recipe->name }}" 
               class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
          
          <!-- Gradient Overlay -->
          
          <!-- Floating Action Buttons -->
          <div class="absolute top-6 right-6 flex flex-col space-y-3">
            <form method="POST" action="{{ route('favorites.add',$recipe->id) }}">
              @csrf
              <button class="w-14 h-14 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-amber-700 hover:bg-white hover:scale-110 transition-all duration-300 shadow-lg group">
                <i class="fas fa-heart text-xl group-hover:scale-110 transition-transform duration-300"></i>
              </button>
            </form>
            
          </div>
          
          <!-- Recipe Title Overlay -->
          <div class="absolute bottom-0 left-0 right-0 p-8">
            <h1 class="text-4xl md:text-6xl font-bold text-white font-serif mb-4 drop-shadow-lg">
              {{ $recipe->name }}
            </h1>
            
            <!-- Quick Stats -->
            <div class="flex flex-wrap gap-6 text-white/90">
              <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                  <i class="fas fa-clock"></i>
                </div>
                <div>
                  <div class="text-sm opacity-80">Cook Time</div>
                  <div class="font-semibold">{{ $recipe->cook_time ?? 'N/A' }}</div>
                </div>
              </div>
              
              <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                  <i class="fas fa-users"></i>
                </div>
                <div>
                  <div class="text-sm opacity-80">Servings</div>
                  <div class="font-semibold">{{ $recipe->servings ?? 'N/A' }}</div>
                </div>
              </div>
              
              <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                  <i class="fas fa-star"></i>
                </div>
                <div>
                  <div class="text-sm opacity-80">Rating</div>
                  <div class="font-semibold">5.0 ★</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        <!-- No Image Header -->
        <div class="bg-gradient-to-br from-amber-700 to-amber-900 p-12 text-center text-white">
          <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-utensils text-4xl"></i>
          </div>
          <h1 class="text-4xl md:text-6xl font-bold font-serif mb-6">{{ $recipe->name }}</h1>
          
          <!-- Quick Stats -->
          <div class="flex flex-wrap justify-center gap-8">
            <div class="text-center">
              <div class="text-2xl font-bold">{{ $recipe->cook_time ?? 'N/A' }}</div>
              <div class="text-amber-200">Cook Time</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold">{{ $recipe->servings ?? 'N/A' }}</div>
              <div class="text-amber-200">Servings</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold">5.0 ★</div>
              <div class="text-amber-200">Rating</div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>

  <!-- Tags Section -->
  @if($recipe->tags && count($recipe->tags) > 0)
    <div class="mb-12 animate-slide-in-right">
      <div class="flex flex-wrap gap-3 justify-center">
        @foreach($recipe->tags as $tag)
          <span class="px-6 py-3 bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 rounded-full font-medium border border-amber-300/50 hover:scale-105 transition-transform duration-300 shadow-sm">
            <i class="fas fa-tag mr-2"></i>{{ $tag }}
          </span>
        @endforeach
      </div>
    </div>
  @endif

  <!-- Main Content Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-12">
    
    <!-- Ingredients Section -->
    <div class="lg:col-span-1 animate-fade-in-up" style="animation-delay: 0.2s;">
      <div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50 sticky top-24">
        <div class="flex items-center space-x-3 mb-8">
          <div class="w-12 h-12 bg-gradient-to-r from-amber-600 to-amber-800 rounded-xl flex items-center justify-center">
            <i class="fas fa-list-ul text-white text-lg"></i>
          </div>
          <h2 class="text-2xl font-bold text-gray-800">Ingredients</h2>
        </div>
        
        <div class="space-y-4">
          @foreach(($recipe->ingredients ?? []) as $index => $ingredient)
            <div class="flex items-start space-x-4 p-4 rounded-2xl hover:bg-gray-50 transition-colors duration-300 group">
              <div class="w-8 h-8 bg-gradient-to-r from-amber-100 to-amber-200 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                <span class="text-sm font-semibold text-amber-800">{{ $index + 1 }}</span>
              </div>
              <div class="flex-1">
                <p class="text-gray-700 group-hover:text-gray-900 transition-colors duration-300">{{ $ingredient }}</p>
              </div>
              <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <i class="fas fa-check text-green-500 cursor-pointer hover:scale-110 transition-transform duration-300"></i>
              </div>
            </div>
          @endforeach
        </div>
        
      </div>
    </div>

    <!-- Instructions Section -->
    <div class="lg:col-span-2 animate-fade-in-up" style="animation-delay: 0.4s;">
      <div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50">
        <div class="flex items-center space-x-3 mb-8">
          <div class="w-12 h-12 bg-gradient-to-r from-amber-700 to-amber-900 rounded-xl flex items-center justify-center">
            <i class="fas fa-clipboard-list text-white text-lg"></i>
          </div>
          <h2 class="text-2xl font-bold text-gray-800">Instructions</h2>
        </div>
        
        <div class="space-y-6">
          @foreach(($recipe->steps ?? []) as $index => $step)
            <div class="flex space-x-6 group">
              <!-- Step Number -->
              <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                  <span class="text-white font-bold text-lg">{{ $index + 1 }}</span>
                </div>
              </div>
              
              <!-- Step Content -->
              <div class="flex-1 pt-2">
                <div class="bg-gray-50 rounded-2xl p-6 group-hover:bg-gray-100 transition-colors duration-300 relative overflow-hidden">
                  <!-- Background decoration -->
                  <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full -translate-y-10 translate-x-10 opacity-50"></div>
                  
                  <p class="text-gray-700 leading-relaxed relative z-10">{{ $step }}</p>
                  
                  <!-- Completion checkbox -->
                  <div class="mt-4 flex items-center space-x-2">
                    <input type="checkbox" id="step-{{ $index }}" class="w-5 h-5 text-amber-600 rounded focus:ring-amber-500">
                    <label for="step-{{ $index }}" class="text-sm text-gray-500 cursor-pointer">Mark as completed</label>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>


  <!-- Nutrition Info (Placeholder) -->
  <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-3xl p-8 mb-12 animate-fade-in-up" style="animation-delay: 0.8s;">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Nutrition Information</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="text-center">
        <div class="w-16 h-16 bg-gradient-to-r from-red-400 to-pink-400 rounded-full flex items-center justify-center mx-auto mb-3">
          <i class="fas fa-fire text-white text-xl"></i>
        </div>
        <div class="text-2xl font-bold text-gray-800">320</div>
        <div class="text-gray-600">Calories</div>
      </div>
      <div class="text-center">
        <div class="w-16 h-16 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full flex items-center justify-center mx-auto mb-3">
          <i class="fas fa-dumbbell text-white text-xl"></i>
        </div>
        <div class="text-2xl font-bold text-gray-800">25g</div>
        <div class="text-gray-600">Protein</div>
      </div>
      <div class="text-center">
        <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center mx-auto mb-3">
          <i class="fas fa-bread-slice text-white text-xl"></i>
        </div>
        <div class="text-2xl font-bold text-gray-800">45g</div>
        <div class="text-gray-600">Carbs</div>
      </div>
      <div class="text-center">
        <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-emerald-400 rounded-full flex items-center justify-center mx-auto mb-3">
          <i class="fas fa-seedling text-white text-xl"></i>
        </div>
        <div class="text-2xl font-bold text-gray-800">12g</div>
        <div class="text-gray-600">Fat</div>
      </div>
    </div>
  </div>


@endsection
