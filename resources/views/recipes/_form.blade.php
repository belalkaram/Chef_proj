@csrf

<!-- Recipe Basic Information -->
<div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-3xl p-8 mb-8">
  <div class="flex items-center space-x-3 mb-6">
    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl flex items-center justify-center">
      <i class="fas fa-info-circle text-white text-lg"></i>
    </div>
    <h3 class="text-2xl font-bold text-gray-800">Recipe Information</h3>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="space-y-2">
      <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
        <i class="fas fa-utensils text-purple-500"></i>
        <span>Recipe Name *</span>
      </label>
      <input name="name" 
             value="{{ old('name', $recipe->name ?? '') }}" 
             class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-purple-400 focus:ring-4 focus:ring-purple-100 transition-all duration-300 bg-white shadow-sm"
             placeholder="Enter recipe name..."
             required>
    </div>

    <div class="space-y-2">
      <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
        <i class="fas fa-image text-blue-500"></i>
        <span>Image URL</span>
      </label>
      <input name="image_url" 
             value="{{ old('image_url', $recipe->image_url ?? '') }}" 
             class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 transition-all duration-300 bg-white shadow-sm"
             placeholder="https://example.com/image.jpg">
    </div>

    <div class="space-y-2">
      <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
        <i class="fas fa-clock text-orange-500"></i>
        <span>Cook Time</span>
      </label>
      <input name="cook_time" 
             value="{{ old('cook_time', $recipe->cook_time ?? '') }}" 
             class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-orange-400 focus:ring-4 focus:ring-orange-100 transition-all duration-300 bg-white shadow-sm"
             placeholder="e.g., 30 minutes">
    </div>

    <div class="space-y-2">
      <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
        <i class="fas fa-users text-green-500"></i>
        <span>Servings</span>
      </label>
      <input type="number" 
             min="1" 
             name="servings" 
             value="{{ old('servings', $recipe->servings ?? '') }}" 
             class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-green-400 focus:ring-4 focus:ring-green-100 transition-all duration-300 bg-white shadow-sm"
             placeholder="Number of servings">
    </div>
  </div>
</div>

<!-- Recipe Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
  
  <!-- Ingredients Section -->
  <div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50">
    <div class="flex items-center space-x-3 mb-6">
      <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-emerald-500 rounded-xl flex items-center justify-center">
        <i class="fas fa-list-ul text-white text-lg"></i>
      </div>
      <h3 class="text-2xl font-bold text-gray-800">Ingredients</h3>
    </div>
    
    <div class="space-y-2">
      <label class="text-sm font-medium text-gray-600">Add each ingredient on a new line</label>
      <textarea name="ingredients" 
                rows="10" 
                class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-green-400 focus:ring-4 focus:ring-green-100 transition-all duration-300 bg-gray-50 focus:bg-white resize-none"
                placeholder="1 cup flour&#10;2 eggs&#10;1/2 cup milk&#10;...">{{ old('ingredients', isset($recipe->ingredients) ? implode(PHP_EOL,$recipe->ingredients) : '') }}</textarea>
    </div>
  </div>

  <!-- Steps Section -->
  <div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50">
    <div class="flex items-center space-x-3 mb-6">
      <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-xl flex items-center justify-center">
        <i class="fas fa-clipboard-list text-white text-lg"></i>
      </div>
      <h3 class="text-2xl font-bold text-gray-800">Instructions</h3>
    </div>
    
    <div class="space-y-2">
      <label class="text-sm font-medium text-gray-600">Add each step on a new line</label>
      <textarea name="steps" 
                rows="10" 
                class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 transition-all duration-300 bg-gray-50 focus:bg-white resize-none"
                placeholder="Preheat oven to 350°F&#10;Mix dry ingredients&#10;Add wet ingredients&#10;...">{{ old('steps', isset($recipe->steps) ? implode(PHP_EOL,$recipe->steps) : '') }}</textarea>
    </div>
  </div>
</div>

<!-- Tags Section -->
<div class="bg-white rounded-3xl shadow-3d p-8 border border-gray-100/50 mb-8">
  <div class="flex items-center space-x-3 mb-6">
    <div class="w-12 h-12 bg-gradient-to-r from-pink-400 to-red-500 rounded-xl flex items-center justify-center">
      <i class="fas fa-tags text-white text-lg"></i>
    </div>
    <h3 class="text-2xl font-bold text-gray-800">Recipe Tags</h3>
  </div>

  <p class="text-gray-600 mb-6">Select tags that best describe your recipe</p>

  @php
    $availableTags = [
      'Breakfast' => 'fas fa-sun',
      'Lunch' => 'fas fa-hamburger', 
      'Dinner' => 'fas fa-moon',
      'Dessert' => 'fas fa-ice-cream',
      'Appetizer' => 'fas fa-cheese',
      'Snack' => 'fas fa-cookie-bite',
      'Healthy' => 'fas fa-leaf',
      'Vegetarian' => 'fas fa-seedling',
      'Vegan' => 'fas fa-carrot',
      'Gluten-Free' => 'fas fa-wheat',
      'Quick' => 'fas fa-bolt',
      'Easy' => 'fas fa-thumbs-up',
      'Spicy' => 'fas fa-pepper-hot',
      'Sweet' => 'fas fa-candy-cane',
      'Savory' => 'fas fa-drumstick-bite',
      'Italian' => 'fas fa-pizza-slice',
      'Asian' => 'fas fa-yin-yang',
      'Mexican' => 'fas fa-pepper-hot',
      'American' => 'fas fa-flag-usa',
      'Mediterranean' => 'fas fa-olive-branch',
      'Comfort Food' => 'fas fa-heart',
      'Holiday' => 'fas fa-gift',
      'Summer' => 'fas fa-sun',
      'Winter' => 'fas fa-snowflake'
    ];
    
    $selectedTags = old('tags', $recipe->tags ?? []);
    if (is_string($selectedTags)) {
      $selectedTags = explode(PHP_EOL, $selectedTags);
    }
    $selectedTags = array_filter(array_map('trim', $selectedTags));
  @endphp

  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @foreach($availableTags as $tag => $icon)
      <label class="group cursor-pointer">
        <input type="checkbox" 
               name="tags[]" 
               value="{{ $tag }}" 
               {{ in_array($tag, $selectedTags) ? 'checked' : '' }}
               class="sr-only peer">
        
        <div class="flex items-center space-x-3 p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 transition-all duration-300 
                    peer-checked:border-purple-400 peer-checked:bg-gradient-to-r peer-checked:from-purple-50 peer-checked:to-blue-50 
                    group-hover:border-purple-300 group-hover:shadow-lg group-hover:scale-105">
          <i class="{{ $icon }} text-lg peer-checked:text-purple-600 text-gray-400 group-hover:text-purple-500 transition-colors duration-300"></i>
          <span class="font-medium text-gray-700 peer-checked:text-purple-700 group-hover:text-purple-600 transition-colors duration-300">{{ $tag }}</span>
          <i class="fas fa-check text-purple-600 opacity-0 peer-checked:opacity-100 transition-opacity duration-300 ml-auto"></i>
        </div>
      </label>
    @endforeach
  </div>

  <!-- Custom Tags Input -->
  <div class="mt-6 pt-6 border-t border-gray-200">
    <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700 mb-3">
      <i class="fas fa-plus-circle text-purple-500"></i>
      <span>Add Custom Tags</span>
    </label>
    <input type="text" 
           id="custom-tags" 
           class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-purple-400 focus:ring-4 focus:ring-purple-100 transition-all duration-300 bg-gray-50 focus:bg-white"
           placeholder="Type custom tags separated by commas...">
    <button type="button" 
            onclick="addCustomTags()" 
            class="mt-3 px-6 py-2 bg-gradient-to-r from-purple-500 to-blue-500 text-white rounded-xl font-medium hover:from-purple-600 hover:to-blue-600 transition-all duration-300 hover:scale-105">
      <i class="fas fa-plus mr-2"></i>Add Tags
    </button>
  </div>
</div>

<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row gap-4 justify-center">
  <button type="submit" 
          class="btn-gradient px-8 py-4 rounded-2xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center space-x-2 hover:scale-105">
    <i class="fas fa-save"></i>
    <span>Save Recipe</span>
  </button>
  
  <a href="{{ route('recipes.index') }}" 
     class="px-8 py-4 bg-white border-2 border-gray-200 text-gray-700 rounded-2xl font-semibold hover:border-purple-300 hover:text-purple-600 transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center space-x-2">
    <i class="fas fa-times"></i>
    <span>Cancel</span>
  </a>
</div>

<script>
function addCustomTags() {
  const input = document.getElementById('custom-tags');
  const customTags = input.value.split(',').map(tag => tag.trim()).filter(tag => tag);
  
  if (customTags.length === 0) return;
  
  const container = document.querySelector('.grid.grid-cols-2.md\\:grid-cols-3.lg\\:grid-cols-4');
  
  customTags.forEach(tag => {
    // Check if tag already exists
    const existingTag = container.querySelector(`input[value="${tag}"]`);
    if (existingTag) return;
    
    // Create new tag element
    const tagElement = document.createElement('label');
    tagElement.className = 'group cursor-pointer';
    tagElement.innerHTML = `
      <input type="checkbox" name="tags[]" value="${tag}" checked class="sr-only peer">
      <div class="flex items-center space-x-3 p-4 rounded-2xl border-2 border-purple-400 bg-gradient-to-r from-purple-50 to-blue-50 transition-all duration-300 
                  peer-checked:border-purple-400 peer-checked:bg-gradient-to-r peer-checked:from-purple-50 peer-checked:to-blue-50 
                  group-hover:border-purple-300 group-hover:shadow-lg group-hover:scale-105">
        <i class="fas fa-tag text-lg text-purple-600 transition-colors duration-300"></i>
        <span class="font-medium text-purple-700 transition-colors duration-300">${tag}</span>
        <i class="fas fa-check text-purple-600 opacity-100 transition-opacity duration-300 ml-auto"></i>
      </div>
    `;
    
    container.appendChild(tagElement);
  });
  
  input.value = '';
}
</script>
