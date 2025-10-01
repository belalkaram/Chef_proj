@extends('admin.layouts.app')

@section('title', 'Recipes Management - Admin Panel')
@section('page-title', 'Recipes Management')
@section('page-description', 'Manage all recipes in the system')

@section('content')
  <div class="space-y-8">
    
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h3 class="text-xl font-semibold text-gray-800">All Recipes</h3>
        <p class="text-gray-600">{{ $recipes->total() }} recipes found</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('admin.recipes.create') }}" 
           class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
          <i class="fas fa-plus"></i>
          <span>Add Recipe</span>
        </a>
      </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
      <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Search -->
        <div class="space-y-2">
          <label class="text-sm font-semibold text-gray-700">Search</label>
          <input type="text" 
                 name="search" 
                 value="{{ request('search') }}" 
                 placeholder="Search recipes..."
                 class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300">
        </div>

        <!-- Tag Filter -->
        <div class="space-y-2">
          <label class="text-sm font-semibold text-gray-700">Tag</label>
          <select name="tag" 
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300">
            <option value="">All Tags</option>
            @foreach($allTags as $tag)
              <option value="{{ $tag }}" {{ request('tag') === $tag ? 'selected' : '' }}>
                {{ $tag }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Sort By -->
        <div class="space-y-2">
          <label class="text-sm font-semibold text-gray-700">Sort By</label>
          <select name="sort_by" 
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300">
            <option value="created_at" {{ request('sort_by', 'created_at') === 'created_at' ? 'selected' : '' }}>Date Created</option>
            <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>Name</option>
            <option value="cook_time" {{ request('sort_by') === 'cook_time' ? 'selected' : '' }}>Cook Time</option>
            <option value="servings" {{ request('sort_by') === 'servings' ? 'selected' : '' }}>Servings</option>
          </select>
        </div>

        <!-- Sort Order -->
        <div class="space-y-2">
          <label class="text-sm font-semibold text-gray-700">Order</label>
          <select name="sort_order" 
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300">
            <option value="desc" {{ request('sort_order', 'desc') === 'desc' ? 'selected' : '' }}>
              {{ request('sort_by') === 'name' ? 'Z to A' : 'High to Low' }}
            </option>
            <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>
              {{ request('sort_by') === 'name' ? 'A to Z' : 'Low to High' }}
            </option>
          </select>
        </div>

      </form>
      
      <!-- Actions -->
      <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
        <div class="text-sm text-gray-600">
          <i class="fas fa-info-circle mr-1"></i>
          Filters will apply automatically when changed
        </div>
        <a href="{{ route('admin.recipes.index') }}" 
           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
          <i class="fas fa-refresh"></i>
          <span>Reset Filters</span>
        </a>
      </div>
    </div>

    <!-- Recipes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse($recipes as $recipe)
        <div class="bg-white rounded-2xl shadow-3d overflow-hidden border border-gray-100/50 hover:shadow-xl transition-all duration-300 group">
          
          <!-- Recipe Image -->
          <div class="relative h-48 overflow-hidden">
            @if($recipe->hasImage())
              <img src="{{ $recipe->getImageDataUrl() }}" 
                   alt="{{ $recipe->name }}" 
                   class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
            @else
              <div class="w-full h-full bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center">
                <i class="fas fa-utensils text-4xl text-amber-700"></i>
              </div>
            @endif
            
            <!-- Quick Actions -->
            <div class="absolute top-3 right-3 flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <a href="{{ route('admin.recipes.edit', $recipe) }}" 
                 class="w-8 h-8 bg-amber-600 text-white rounded-full flex items-center justify-center hover:bg-amber-700 transition-colors duration-300">
                <i class="fas fa-edit text-xs"></i>
              </a>
              <form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('Are you sure you want to delete this recipe?')"
                        class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-colors duration-300">
                  <i class="fas fa-trash text-xs"></i>
                </button>
              </form>
            </div>
          </div>

          <!-- Recipe Info -->
          <div class="p-6">
            <h3 class="font-bold text-lg text-gray-800 mb-2 group-hover:text-amber-700 transition-colors duration-300">
              <a href="{{ route('admin.recipes.show', $recipe) }}">{{ $recipe->name }}</a>
            </h3>
            
            <!-- Meta Info -->
            <div class="flex items-center space-x-4 text-sm text-gray-500 mb-4">
              <div class="flex items-center space-x-1">
                <i class="fas fa-clock text-amber-600"></i>
                <span>{{ $recipe->cook_time ?? 'N/A' }}</span>
              </div>
              <div class="flex items-center space-x-1">
                <i class="fas fa-users text-amber-700"></i>
                <span>{{ $recipe->servings ?? 'N/A' }}</span>
              </div>
            </div>

            <!-- Tags -->
            <div class="flex flex-wrap gap-2 mb-4">
              @foreach(($recipe->tags ?? []) as $tag)
                @if($loop->index < 3)
                  <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded-full">
                    {{ $tag }}
                  </span>
                @endif
              @endforeach
              @if(count($recipe->tags ?? []) > 3)
                <span class="text-xs text-gray-500">+{{ count($recipe->tags) - 3 }} more</span>
              @endif
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
              <div class="flex space-x-2">
                <a href="{{ route('admin.recipes.show', $recipe) }}" 
                   class="px-3 py-2 bg-gradient-to-r from-amber-600 to-amber-700 text-white rounded-lg text-xs font-medium hover:from-amber-700 hover:to-amber-800 transition-all duration-300">
                  View
                </a>
                <a href="{{ route('admin.recipes.edit', $recipe) }}" 
                   class="px-3 py-2 bg-gradient-to-r from-amber-700 to-amber-800 text-white rounded-lg text-xs font-medium hover:from-amber-800 hover:to-amber-900 transition-all duration-300">
                  Edit
                </a>
              </div>
              
              <div class="text-xs text-gray-500">
                {{ $recipe->created_at->diffForHumans() }}
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-full text-center py-12">
          <div class="w-24 h-24 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-utensils text-3xl text-amber-600"></i>
          </div>
          <h3 class="text-lg font-semibold text-gray-800 mb-2">No Recipes Found</h3>
          <p class="text-gray-600 mb-6">No recipes match your current filters.</p>
          <a href="{{ route('admin.recipes.create') }}" 
             class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300">
            <i class="fas fa-plus"></i>
            <span>Add First Recipe</span>
          </a>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    @if($recipes->hasPages())
      <div class="flex justify-center">
        <div class="bg-white rounded-2xl shadow-3d p-6 border border-gray-100/50">
          {{ $recipes->appends(request()->query())->links() }}
        </div>
      </div>
    @endif

  </div>

<script>
// Auto-submit form when filters change
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[method="GET"]');
    const selects = form.querySelectorAll('select');
    const searchInput = form.querySelector('input[name="search"]');
    const sortBySelect = form.querySelector('select[name="sort_by"]');
    const sortOrderSelect = form.querySelector('select[name="sort_order"]');
    
    // Update sort order labels based on sort_by selection
    function updateSortOrderLabels() {
        const sortBy = sortBySelect.value;
        const descOption = sortOrderSelect.querySelector('option[value="desc"]');
        const ascOption = sortOrderSelect.querySelector('option[value="asc"]');
        
        if (sortBy === 'name') {
            descOption.textContent = 'Z to A';
            ascOption.textContent = 'A to Z';
        } else if (sortBy === 'created_at') {
            descOption.textContent = 'Newest First';
            ascOption.textContent = 'Oldest First';
        } else {
            descOption.textContent = 'High to Low';
            ascOption.textContent = 'Low to High';
        }
    }
    
    // Update labels on page load
    updateSortOrderLabels();
    
    // Update labels when sort_by changes
    sortBySelect.addEventListener('change', function() {
        updateSortOrderLabels();
        form.submit();
    });
    
    // Auto-submit when other select values change
    selects.forEach(select => {
        if (select !== sortBySelect) {
            select.addEventListener('change', function() {
                form.submit();
            });
        }
    });
    
    // Auto-submit search after user stops typing (debounce)
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            form.submit();
        }, 500); // Wait 500ms after user stops typing
    });
});
</script>
@endsection
