@extends('layouts.app')

@section('title', 'Chief Cook')

@section('content')
  <!-- Hero Section -->
  <div class="relative mb-16 -mx-4 sm:-mx-6 lg:-mx-8">
    <div class="bg-gradient-to-r from-amber-700 via-amber-800 to-amber-900 px-4 sm:px-6 lg:px-8 py-20 rounded-3xl mx-4 sm:mx-6 lg:mx-8 overflow-hidden">
      
      <!-- Background Pattern -->
      <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.4"><circle cx="30" cy="30" r="2"/></g></svg>');"></div>
      </div>
      
      <!-- Floating Elements -->
      <div class="absolute top-10 right-10 w-20 h-20 bg-white/10 rounded-full animate-float"></div>
      <div class="absolute bottom-10 left-10 w-16 h-16 bg-white/10 rounded-full animate-float" style="animation-delay: 1s;"></div>
      <div class="absolute top-1/2 right-1/4 w-12 h-12 bg-white/10 rounded-full animate-float" style="animation-delay: 2s;"></div>
      
      <div class="relative z-10 text-center text-white">
        <div class="animate-fade-in-up">
          <h1 class="text-5xl md:text-7xl font-bold font-serif mb-6">
            Discover
            <span class="block bg-gradient-to-r from-amber-200 to-amber-300 bg-clip-text text-transparent">
              Amazing Recipes
            </span>
          </h1>
          <p class="text-xl md:text-2xl text-amber-100 mb-8 max-w-3xl mx-auto leading-relaxed">
            Explore our curated collection of delicious recipes from around the world. 
            From quick weeknight dinners to elaborate weekend feasts.
          </p>
          
          <!-- Stats -->
          <div class="flex flex-wrap justify-center gap-8 mb-8">
            <div class="text-center">
              <div class="text-3xl font-bold text-amber-200">{{ $recipes->total() }}+</div>
              <div class="text-amber-100 text-sm">Recipes</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-amber-200">50+</div>
              <div class="text-amber-100 text-sm">Cuisines</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-amber-200">1000+</div>
              <div class="text-amber-100 text-sm">Happy Cooks</div>
            </div>
          </div>
          
          <!-- CTA Button -->
          <div class="flex justify-center">
            <a href="#recipes" 
               class="btn-gradient px-8 py-4 rounded-2xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center space-x-2">
              <i class="fas fa-arrow-down"></i>
              <span>Browse Recipes</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Recipes Grid -->
  <div class="mb-12">
    <div class="flex items-center justify-between mb-8">
      <h2 class="text-3xl font-bold text-gray-800">
        <span class="gradient-text">Featured Recipes</span>
      </h2>
      <div class="flex items-center space-x-4 text-sm text-gray-500">
        <span>{{ $recipes->total() }} recipes found</span>
        <div class="flex items-center space-x-2">
          
        </div>
      </div>
    </div>

    @if($recipes->count() > 0)
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @foreach($recipes as $index => $recipe)
          <div class="animate-fade-in-up" style="animation-delay: {{ $index * 0.1 }}s;">
            @include('partials.recipe-card', ['recipe' => $recipe])
          </div>
        @endforeach
      </div>
    @else
      <!-- Empty State -->
      <div class="text-center py-20">
        <div class="w-32 h-32 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center mx-auto mb-6">
          <i class="fas fa-utensils text-4xl text-amber-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">No Recipes Found</h3>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
          It looks like there are no recipes yet. Please contact the administrator to add recipes.
        </p>
      </div>
    @endif
  </div>

  <!-- Pagination -->
  @if($recipes->hasPages())
    <div class="flex justify-center">
      <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
        {{ $recipes->links() }}
      </div>
    </div>
  @endif

  <!-- Newsletter Section -->
  <div class="mt-20 bg-gradient-to-r from-amber-700 to-amber-900 rounded-3xl p-12 text-center text-white relative overflow-hidden">
    
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
      <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.3"><path d="M20 20c0-11.046-8.954-20-20-20s-20 8.954-20 20 8.954 20 20 20 20-8.954 20-20z"/></g></svg></div>
    </div>
    
    <div class="relative z-10">
      <h3 class="text-3xl font-bold mb-4">Stay Updated with New Recipes</h3>
      <p class="text-amber-100 mb-8 max-w-2xl mx-auto">
        Get the latest recipes, cooking tips, and culinary inspiration delivered straight to your inbox.
      </p>
      
      <form id="newsletter-form" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
        @csrf
        <input type="email" 
               name="email"
               id="newsletter-email"
               placeholder="Enter your email" 
               class="flex-1 px-6 py-4 rounded-2xl bg-white text-amber-900 placeholder-amber-900 focus:outline-none focus:ring-4 focus:ring-amber-500/40"

               required>
        <button type="submit" 
                id="newsletter-btn"
                class="px-8 py-4 bg-white text-amber-700 rounded-2xl font-semibold hover:bg-gray-100 transition-all duration-300 hover:scale-105">
          Subscribe
        </button>
      </form>
      
      <div id="newsletter-message" class="mt-4 hidden"></div>
    </div>
  </div>

  <script>
    document.getElementById('newsletter-form').addEventListener('submit', async function(e) {
      e.preventDefault();
      
      const email = document.getElementById('newsletter-email').value;
      const btn = document.getElementById('newsletter-btn');
      const message = document.getElementById('newsletter-message');
      
      // Show loading state
      btn.textContent = 'Subscribing...';
      btn.disabled = true;
      
      try {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('_token', document.querySelector('input[name="_token"]').value);
        
        const response = await fetch('/newsletter/subscribe', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        message.className = 'mt-4 p-4 rounded-xl ' + (data.success ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
        message.textContent = data.message;
        message.classList.remove('hidden');
        
        if (data.success) {
          document.getElementById('newsletter-email').value = '';
        }
      } catch (error) {
        message.className = 'mt-4 p-4 rounded-xl bg-red-100 text-red-800';
        message.textContent = 'An error occurred. Please try again.';
        message.classList.remove('hidden');
      }
      
      // Reset button
      btn.textContent = 'Subscribe';
      btn.disabled = false;
    });
  </script>

@endsection
