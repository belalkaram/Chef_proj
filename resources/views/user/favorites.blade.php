@extends('layouts.app')

@section('title', 'وصفاتي المفضلة - Chief Cook')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="mx-auto h-16 w-16 bg-gradient-to-r from-red-500 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg mb-4">
            <i class="fas fa-heart text-white text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">وصفاتي المفضلة</h1>
        <p class="text-gray-600 mt-2">الوصفات التي أحببتها وحفظتها</p>
    </div>

    <!-- Back to Dashboard -->
    <div class="mb-6">
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white/50 hover:bg-white/70 rounded-xl text-sm font-medium text-gray-700 transition-all duration-300">
            <i class="fas fa-arrow-right mr-2"></i>
            العودة للوحة التحكم
        </a>
    </div>

    @if($favoriteRecipes->count() > 0)
        <!-- Favorites Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($favoriteRecipes as $recipe)
            <div class="glass backdrop-blur-md rounded-2xl overflow-hidden shadow-lg border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <!-- Recipe Image -->
                <div class="relative h-48 overflow-hidden">
                    @if($recipe->image_data)
                        <img src="data:{{ $recipe->image_type }};base64,{{ $recipe->image_data }}" 
                             alt="{{ $recipe->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-4xl"></i>
                        </div>
                    @endif
                    
                    <!-- Favorite Badge -->
                    <div class="absolute top-3 right-3">
                        <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-heart text-white text-sm"></i>
                        </div>
                    </div>
                </div>

                <!-- Recipe Info -->
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $recipe->name }}</h3>
                    
                    <!-- Recipe Meta -->
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-amber-600 mr-1"></i>
                            <span>{{ $recipe->cook_time }} دقيقة</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users text-amber-600 mr-1"></i>
                            <span>{{ $recipe->servings }} أشخاص</span>
                        </div>
                    </div>

                    <!-- Tags -->
                    @if($recipe->tags && count(json_decode($recipe->tags, true)) > 0)
                    <div class="flex flex-wrap gap-1 mb-4">
                        @foreach(array_slice(json_decode($recipe->tags, true), 0, 2) as $tag)
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <a href="{{ route('recipes.show', $recipe->id) }}" 
                           class="flex-1 bg-gradient-to-r from-amber-600 to-amber-800 text-white text-center py-2 px-4 rounded-xl text-sm font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300">
                            <i class="fas fa-eye mr-1"></i>
                            عرض الوصفة
                        </a>
                        
                        <button onclick="removeFavorite({{ $recipe->id }})" 
                                class="px-3 py-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-xl transition-all duration-300">
                            <i class="fas fa-heart-broken"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($favoriteRecipes->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $favoriteRecipes->links() }}
        </div>
        @endif

    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="glass backdrop-blur-md rounded-3xl p-12 max-w-md mx-auto border border-white/20">
                <div class="w-20 h-20 bg-gradient-to-r from-gray-400 to-gray-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart-broken text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">لا توجد وصفات مفضلة</h3>
                <p class="text-gray-600 mb-6">لم تقم بحفظ أي وصفات بعد. ابدأ بتصفح الوصفات وأضف المفضلة منها!</p>
                
                <div class="space-y-3">
                    <a href="{{ route('recipes.index') }}" 
                       class="block w-full bg-gradient-to-r from-amber-600 to-amber-800 text-white py-3 px-6 rounded-xl font-medium hover:from-amber-700 hover:to-amber-900 transition-all duration-300">
                        <i class="fas fa-search mr-2"></i>
                        تصفح الوصفات
                    </a>
                    
                    <a href="{{ route('user.dashboard') }}" 
                       class="block w-full bg-white/50 hover:bg-white/70 text-gray-700 py-3 px-6 rounded-xl font-medium transition-all duration-300">
                        <i class="fas fa-arrow-right mr-2"></i>
                        العودة للوحة التحكم
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
function removeFavorite(recipeId) {
    if (confirm('هل أنت متأكد من إزالة هذه الوصفة من المفضلة؟')) {
        fetch(`/favorites/${recipeId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload the page to update the list
                window.location.reload();
            } else {
                alert('حدث خطأ أثناء إزالة الوصفة من المفضلة');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء إزالة الوصفة من المفضلة');
        });
    }
}
</script>
@endsection
