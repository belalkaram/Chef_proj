<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class UserDashboardApiController extends Controller
{
    /**
     * Get user dashboard data - API endpoint
     * Returns JSON for mobile apps, SPAs, etc.
     */
    public function getDashboardData(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized'
                ], 401);
            }
            
            // Get user's favorite recipes
            $deviceId = $request->cookie('device_id');
            $favoriteRecipeIds = [];
            $favoriteRecipes = collect();
            
            if ($deviceId) {
                $favoriteRecipeIds = Favorite::where('device_id', $deviceId)
                    ->pluck('recipe_id')
                    ->toArray();
                
                if (!empty($favoriteRecipeIds)) {
                    $favoriteRecipes = Recipe::whereIn('id', $favoriteRecipeIds)
                        ->latest()
                        ->take(6)
                        ->get();
                }
            }
            
            // Get recent recipes
            $recentRecipes = Recipe::latest()
                ->take(6)
                ->get();
            
            // Get user statistics
            $stats = [
                'total_recipes' => Recipe::count(),
                'favorite_count' => count($favoriteRecipeIds),
                'recent_recipes' => $recentRecipes->count(),
                'member_since' => $user->created_at->format('Y/m/d'),
            ];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                    'favoriteRecipes' => $favoriteRecipes,
                    'recentRecipes' => $recentRecipes,
                    'stats' => $stats
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load dashboard data',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get user's favorite recipes - API endpoint
     */
    public function getFavorites(Request $request)
    {
        try {
            $deviceId = $request->cookie('device_id');
            $favoriteRecipes = collect();
            
            if ($deviceId) {
                $favoriteRecipeIds = Favorite::where('device_id', $deviceId)
                    ->pluck('recipe_id')
                    ->toArray();
                
                if (!empty($favoriteRecipeIds)) {
                    $favoriteRecipes = Recipe::whereIn('id', $favoriteRecipeIds)
                        ->latest()
                        ->paginate(12);
                }
            }
            
            return response()->json([
                'success' => true,
                'data' => $favoriteRecipes
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load favorites',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get user's activity - API endpoint
     */
    public function getActivity()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Unauthorized'
                ], 401);
            }
            
            // Get user's recent activity
            $activities = [
                [
                    'type' => 'login',
                    'description' => 'Login',
                    'date' => $user->updated_at->format('Y-m-d H:i:s'),
                    'icon' => 'fas fa-sign-in-alt',
                    'color' => 'text-green-600'
                ],
                [
                    'type' => 'profile_update',
                    'description' => 'Profile Update',
                    'date' => $user->updated_at->format('Y-m-d H:i:s'),
                    'icon' => 'fas fa-user-edit',
                    'color' => 'text-blue-600'
                ]
            ];
            
            return response()->json([
                'success' => true,
                'data' => $activities
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load activity',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
