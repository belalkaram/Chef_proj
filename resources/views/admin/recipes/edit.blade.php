@extends('admin.layouts.app')

@section('title', 'Edit Recipe - Admin Panel')
@section('page-title', 'Edit Recipe')
@section('page-description', 'Update recipe information')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50">
      
      <!-- Header -->
      <div class="flex items-center justify-between mb-8">
        <div>
          <h3 class="text-2xl font-bold text-gray-800 mb-2">Edit Recipe</h3>
          <p class="text-gray-600">Update the recipe information</p>
        </div>
        <a href="{{ route('admin.recipes.show', $recipe) }}" 
           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300 flex items-center space-x-2">
          <i class="fas fa-arrow-left"></i>
          <span>Back to Recipe</span>
        </a>
      </div>

      <form method="POST" action="{{ route('admin.recipes.update', $recipe) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-utensils text-amber-600"></i>
            <span>Basic Information</span>
          </h4>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Recipe Name -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-signature text-amber-600"></i>
                <span>Recipe Name</span>
              </label>
              <input type="text" 
                     name="name" 
                     value="{{ old('name', $recipe->name) }}" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('name') border-red-300 @enderror"
                     placeholder="Delicious Pasta Recipe"
                     required>
              @error('name')
                <p class="text-red-600 text-sm">{{ $message }}</p>
              @enderror
            </div>


            <!-- Cook Time -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-clock text-amber-600"></i>
                <span>Cook Time</span>
              </label>
              <input type="text" 
                     name="cook_time" 
                     value="{{ old('cook_time', $recipe->cook_time) }}" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('cook_time') border-red-300 @enderror"
                     placeholder="30 minutes">
              @error('cook_time')
                <p class="text-red-600 text-sm">{{ $message }}</p>
              @enderror
            </div>

            <!-- Servings -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-users text-amber-600"></i>
                <span>Servings</span>
              </label>
              <input type="number" 
                     name="servings" 
                     value="{{ old('servings', $recipe->servings) }}" 
                     min="1"
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('servings') border-red-300 @enderror"
                     placeholder="4">
              @error('servings')
                <p class="text-red-600 text-sm">{{ $message }}</p>
              @enderror
            </div>
          </div>
          
          <!-- Recipe Image -->
          <div class="mt-6 space-y-2">
            <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
              <i class="fas fa-image text-amber-600"></i>
              <span>Recipe Image</span>
            </label>
            
            @if($recipe->hasImage())
            <div class="mb-4">
              <p class="text-sm text-gray-600 mb-2">Current Image:</p>
              <img src="{{ $recipe->getImageDataUrl() }}" 
                   alt="{{ $recipe->name }}" 
                   class="w-32 h-32 object-cover rounded-xl border border-gray-200">
            </div>
            @endif
            
            <div class="relative">
              <input type="file" 
                     name="image" 
                     id="recipe-image"
                     accept="image/*"
                     class="hidden"
                     onchange="previewImage(this)">
              <label for="recipe-image" 
                     class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all duration-300 @error('image') border-red-300 @enderror">
                <div id="image-preview" class="hidden">
                  <img id="preview-img" src="" alt="Preview" class="max-h-60 max-w-full rounded-xl object-cover">
                </div>
                <div id="upload-placeholder" class="flex flex-col items-center justify-center pt-5 pb-6">
                  <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                  <p class="mb-2 text-sm text-gray-500">
                    <span class="font-semibold">Click to upload new image</span> or drag and drop
                  </p>
                  <p class="text-xs text-gray-500">PNG, JPG, JPEG, GIF, WebP up to 2MB</p>
                </div>
              </label>
            </div>
            @error('image')
              <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <!-- Ingredients -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-list-ul text-green-600"></i>
            <span>Ingredients</span>
          </h4>
          
          <div class="space-y-2">
            <label class="text-sm font-semibold text-gray-700">List all ingredients (one per line)</label>
            <textarea name="ingredients" 
                      rows="8"
                      class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-green-600 focus:ring-4 focus:ring-green-100 transition-all duration-300 bg-white shadow-sm resize-none @error('ingredients') border-red-300 @enderror"
                      placeholder="2 cups flour&#10;1 cup milk&#10;3 eggs&#10;1 tsp salt"
                      required>{{ old('ingredients', is_array($recipe->ingredients) ? implode("\n", $recipe->ingredients) : '') }}</textarea>
            @error('ingredients')
              <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <!-- Instructions -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-clipboard-list text-amber-700"></i>
            <span>Instructions</span>
          </h4>
          
          <div class="space-y-2">
            <label class="text-sm font-semibold text-gray-700">Step-by-step instructions (one per line)</label>
            <textarea name="steps" 
                      rows="10"
                      class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm resize-none @error('steps') border-red-300 @enderror"
                      placeholder="Preheat oven to 350°F&#10;Mix flour and milk in a bowl&#10;Add eggs one at a time&#10;Bake for 25 minutes"
                      required>{{ old('steps', is_array($recipe->steps) ? implode("\n", $recipe->steps) : '') }}</textarea>
            @error('steps')
              <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <!-- Tags -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-6 flex items-center space-x-2">
            <i class="fas fa-tags text-amber-600"></i>
            <span>Tags</span>
          </h4>
          <div class="space-y-4">
            <p class="text-sm text-gray-600">Select relevant tags for this recipe</p>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              @php
                $commonTags = [
                  // Middle eastern & Egyptian
                  'Egyptian', 'Middle eastern', 'Arabic', 'Mediterranean', 'Levantine',
                  'Koshari', 'Ful Medames', 'Mahshi', 'Molokhia', 'Kabsa', 'Mansaf', 'Shawarma', 'Falafel', 'Hummus', 'Tabbouleh',
                  
                  // Cooking Methods
                  'Grilled', 'Fried', 'Baked', 'Stewed', 'Roasted', 'Stuffed',
                  
                  // Meal Types
                  'Breakfast', 'Lunch', 'Dinner', 'Appetizer', 'Main Course', 'Side Dish', 'Dessert', 'Snack',
                  
                  // Dietary
                  'Vegetarian', 'Vegan', 'Halal', 'Gluten-Free', 'Dairy-Free', 'Healthy', 'Low-Carb',
                  
                  // Difficulty & Time
                  'Quick', 'Easy', 'Traditional', 'Comfort Food', 'Festive', 'Ramadan Special',
                  
                  // International
                  'Italian', 'Mexican', 'Asian', 'American', 'Turkish', 'Lebanese', 'Syrian', 'Moroccan'
                ];
                $recipeTags = old('tags', $recipe->tags ?? []);
              @endphp
              
              @foreach($commonTags as $tag)
                <label class="flex items-center space-x-2 cursor-pointer">
                  <input type="checkbox" 
                         name="tags[]" 
                         value="{{ $tag }}"
                         {{ in_array($tag, $recipeTags) ? 'checked' : '' }}
                         class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500 border-gray-300">
                  <span class="text-sm text-gray-700">{{ $tag }}</span>
                </label>
              @endforeach
            </div>
          </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
          <a href="{{ route('admin.recipes.show', $recipe) }}" 
             class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-300">
            Cancel
          </a>
          
          <button type="submit" 
                  class="px-8 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-amber-900 transition-all duration-300 hover:scale-105 shadow-lg flex items-center space-x-2">
            <i class="fas fa-save"></i>
            <span>Update Recipe</span>
          </button>
        </div>
      </form>
    </div>
  </div>

<script>
function previewImage(input) {
  const preview = document.getElementById('image-preview');
  const previewImg = document.getElementById('preview-img');
  const placeholder = document.getElementById('upload-placeholder');
  
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    
    reader.onload = function(e) {
      previewImg.src = e.target.result;
      preview.classList.remove('hidden');
      placeholder.classList.add('hidden');
    };
    
    reader.readAsDataURL(input.files[0]);
  }
}

// Drag and drop functionality
const dropArea = document.querySelector('label[for="recipe-image"]');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
  dropArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
  e.preventDefault();
  e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
  dropArea.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
  dropArea.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
  dropArea.classList.add('border-amber-500', 'bg-amber-50');
}

function unhighlight(e) {
  dropArea.classList.remove('border-amber-500', 'bg-amber-50');
}

dropArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
  const dt = e.dataTransfer;
  const files = dt.files;
  const input = document.getElementById('recipe-image');
  
  input.files = files;
  previewImage(input);
}
</script>
@endsection
