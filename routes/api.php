<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecipeApiController;
use App\Http\Controllers\Api\FavoriteApiController;
use App\Http\Controllers\Api\UserDashboardApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\NotificationApiController;

/*
|--------------------------------------------------------------------------
| API Routes - JSON Responses Only
|--------------------------------------------------------------------------
| These routes return JSON data for mobile apps, SPAs, and external integrations
| All routes are prefixed with /api/ automatically
|
*/

// Test route to verify API is working
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working correctly!',
        'timestamp' => now(),
        'data' => [
            'version' => '1.0',
            'status' => 'active'
        ]
    ]);
});

// Apply JSON middleware to all API routes
Route::middleware(['force.json'])->group(function () {

// Authentication API Routes - JSON responses
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login']);                    // POST /api/auth/login
    Route::post('/register', [AuthApiController::class, 'register']);              // POST /api/auth/register
    
    // Authenticated routes
    Route::middleware('auth:web')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);              // POST /api/auth/logout
        Route::get('/user', [AuthApiController::class, 'user']);                   // GET /api/auth/user
        Route::put('/profile', [AuthApiController::class, 'updateProfile']);       // PUT /api/auth/profile
    });
});

// Notification API Routes - JSON responses
Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationApiController::class, 'index']);                   // GET /api/notifications
    Route::get('/unread', [NotificationApiController::class, 'unread']);           // GET /api/notifications/unread
    Route::put('/{id}/read', [NotificationApiController::class, 'markAsRead']);    // PUT /api/notifications/{id}/read
    Route::put('/mark-all-read', [NotificationApiController::class, 'markAllAsRead']); // PUT /api/notifications/mark-all-read
    Route::post('/', [NotificationApiController::class, 'store']);                 // POST /api/notifications
    Route::delete('/{id}', [NotificationApiController::class, 'destroy']);        // DELETE /api/notifications/{id}
});

// Recipe API Routes - JSON responses
Route::prefix('recipes')->group(function () {
    Route::get('/', [RecipeApiController::class, 'index']);           // GET /api/recipes
    Route::get('/{id}', [RecipeApiController::class, 'show']);        // GET /api/recipes/{id}
    Route::post('/', [RecipeApiController::class, 'store']);          // POST /api/recipes
    Route::put('/{id}', [RecipeApiController::class, 'update']);      // PUT /api/recipes/{id}
    Route::delete('/{id}', [RecipeApiController::class, 'destroy']);  // DELETE /api/recipes/{id}
});

// Favorites API Routes - JSON responses
Route::prefix('favorites')->group(function () {
    Route::get('/', [FavoriteApiController::class, 'list']);                    // GET /api/favorites
    Route::post('/{recipeId}', [FavoriteApiController::class, 'add']);          // POST /api/favorites/{recipeId}
    Route::delete('/{recipeId}', [FavoriteApiController::class, 'remove']);     // DELETE /api/favorites/{recipeId}
});

// User Dashboard API Routes - JSON responses (require authentication)
Route::middleware('auth:web')->prefix('user')->group(function () {
    Route::get('/dashboard', [UserDashboardApiController::class, 'getDashboardData']);  // GET /api/user/dashboard
    Route::get('/favorites', [UserDashboardApiController::class, 'getFavorites']);      // GET /api/user/favorites
    Route::get('/activity', [UserDashboardApiController::class, 'getActivity']);        // GET /api/user/activity
});

// Public API Routes - No authentication required
Route::prefix('public')->group(function () {
    // Recipe statistics
    Route::get('/stats', function () {
        return response()->json([
            'success' => true,
            'data' => [
                'total_recipes' => \App\Models\Recipe::count(),
                'total_favorites' => \App\Models\Favorite::count(),
                'total_users' => \App\Models\User::count(),
                'latest_recipe' => \App\Models\Recipe::latest()->first()?->name ?? 'No recipes yet'
            ]
        ]);
    });
    
    // Search recipes
    Route::get('/search', function (Illuminate\Http\Request $request) {
        $query = $request->get('q', '');
        $recipes = \App\Models\Recipe::where('name', 'LIKE', "%{$query}%")
            ->orWhereJsonContains('tags', $query)
            ->limit(10)
            ->get(['id', 'name', 'cook_time', 'servings']);
            
        return response()->json([
            'success' => true,
            'data' => $recipes,
            'query' => $query
        ]);
    });
    
    // Get recipe tags
    Route::get('/tags', function () {
        $recipes = \App\Models\Recipe::whereNotNull('tags')->get(['tags']);
        $allTags = [];
        
        foreach ($recipes as $recipe) {
            if ($recipe->tags) {
                $allTags = array_merge($allTags, $recipe->tags);
            }
        }
        
        $uniqueTags = array_unique($allTags);
        $tagCounts = array_count_values($allTags);
        
        return response()->json([
            'success' => true,
            'data' => [
                'tags' => array_values($uniqueTags),
                'popular_tags' => array_slice($tagCounts, 0, 10, true)
            ]
        ]);
    });
});

// Newsletter API Routes
Route::prefix('newsletter')->group(function () {
    Route::post('/subscribe', function (Illuminate\Http\Request $request) {
        $request->validate(['email' => 'required|email']);
        
        try {
            \App\Models\Newsletter::create([
                'email' => $request->email,
                'subscribed_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Successfully subscribed to newsletter'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Email already subscribed or invalid'
            ], 400);
        }
    });
    
    Route::delete('/unsubscribe', function (Illuminate\Http\Request $request) {
        $request->validate(['email' => 'required|email']);
        
        $deleted = \App\Models\Newsletter::where('email', $request->email)->delete();
        
        return response()->json([
            'success' => $deleted > 0,
            'message' => $deleted > 0 ? 'Successfully unsubscribed' : 'Email not found'
        ]);
    });
});

}); // End of API middleware group
