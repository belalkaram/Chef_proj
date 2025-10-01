@props(['recipe'])

<div class="group relative">
  <!-- Main Card -->
  <div class="card-3d hover-lift bg-white rounded-3xl shadow-3d overflow-hidden border border-gray-100/50 backdrop-blur-sm transition-all duration-500 hover:shadow-glow">
    
    <!-- Image Container with Overlay -->
    <div class="relative overflow-hidden">
      @if($recipe->hasImage())
        <img src="{{ $recipe->getImageDataUrl() }}" alt="{{ $recipe->name }}" 
             class="w-full h-56 object-cover transition-transform duration-700 group-hover:scale-110" />
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        
        <!-- Floating Action Button -->
        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
          <form method="POST" action="{{ route('favorites.add',$recipe->id) }}" class="inline">
            @csrf
            <button class="w-12 h-12 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 hover:bg-white hover:scale-110 transition-all duration-300 shadow-lg">
              <i class="fas fa-heart text-lg"></i>
            </button>
          </form>
        </div>
        
        <!-- Quick View Button -->
        <div class="absolute bottom-4 left-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
          <a href="{{ route('recipes.show',$recipe->id) }}" 
             class="px-4 py-2 bg-white/90 backdrop-blur-sm rounded-full text-gray-800 font-medium hover:bg-white hover:scale-105 transition-all duration-300 shadow-lg flex items-center space-x-2">
            <i class="fas fa-eye"></i>
            <span>Quick View</span>
          </a>
        </div>
      @else
        <!-- Placeholder for recipes without images -->
        <div class="w-full h-56 bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center">
          <div class="text-center">
            <i class="fas fa-utensils text-4xl text-amber-600 mb-2"></i>
            <p class="text-amber-700 font-medium">No Image</p>
          </div>
        </div>
      @endif
    </div>

    <!-- Card Content -->
    <div class="p-6">
      <!-- Recipe Title -->
      <h3 class="font-bold text-xl mb-2 text-gray-800 group-hover:text-amber-700 transition-colors duration-300">
        <a href="{{ route('recipes.show',$recipe->id) }}" class="hover:underline">
          {{ $recipe->name }}
        </a>
      </h3>

      <!-- Recipe Meta Info -->
      <div class="flex items-center space-x-4 text-sm text-gray-500 mb-4">
        <div class="flex items-center space-x-1">
          <i class="fas fa-clock text-amber-600"></i>
          <span>{{ $recipe->cook_time ?? 'N/A' }}</span>
        </div>
        <div class="flex items-center space-x-1">
          <i class="fas fa-users text-amber-700"></i>
          <span>{{ $recipe->servings ?? 'N/A' }} servings</span>
        </div>
      </div>

      <!-- Tags -->
      <div class="flex flex-wrap gap-2 mb-6">
        @foreach(($recipe->tags ?? []) as $tag)
          <span class="px-3 py-1 text-xs font-medium bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 rounded-full border border-amber-300/50 hover:scale-105 transition-transform duration-200">
            {{ $tag }}
          </span>
        @endforeach
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-between pt-4 border-t border-gray-100">
        <div class="flex space-x-2">
          <!-- View Recipe Button -->
          <a href="{{ route('recipes.show',$recipe->id) }}" 
             class="flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white rounded-xl transition-all duration-300 hover:scale-105 group/btn shadow-lg">
            <i class="fas fa-eye group-hover/btn:scale-110 transition-transform duration-300"></i>
            <span class="text-sm font-medium">View Recipe</span>
          </a>

          <!-- Add to Favorites Button -->
          <form method="POST" action="{{ route('favorites.add',$recipe->id) }}" class="inline">
            @csrf
            <button class="flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-amber-800 to-amber-900 hover:from-amber-900 hover:to-amber-950 text-white rounded-xl transition-all duration-300 hover:scale-105 group/btn shadow-lg">
              <i class="fas fa-heart group-hover/btn:scale-110 transition-transform duration-300"></i>
              <span class="text-sm font-medium">Add to Favorites</span>
            </button>
          </form>
        </div>

        <!-- Rating Display (placeholder) -->
        <div class="flex items-center space-x-1">
          @for($i = 1; $i <= 5; $i++)
            <i class="fas fa-star text-yellow-400 text-sm"></i>
          @endfor
          <span class="text-sm text-gray-500 ml-1">5.0</span>
        </div>
      </div>
    </div>

    <!-- Hover Glow Effect -->
    <div class="absolute inset-0 rounded-3xl bg-gradient-to-r from-amber-400/20 to-amber-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
  </div>

  <!-- Floating Elements for Extra Visual Appeal -->
  <div class="absolute -top-2 -right-2 w-6 h-6 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-500 animate-bounce-gentle"></div>
  <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-gradient-to-r from-amber-500 to-amber-700 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-700 animate-bounce-gentle" style="animation-delay: 0.2s;"></div>
</div>
