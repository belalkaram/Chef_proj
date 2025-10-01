<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class UserDashboardController extends Controller
{
    /**
     * Display the user dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's favorite recipes
        $deviceId = Cookie::get('device_id');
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
        
        return view('user.dashboard', compact(
            'user',
            'favoriteRecipes',
            'recentRecipes',
            'stats'
        ));
    }
    
    /**
     * Show user's favorite recipes
     */
    public function favorites()
    {
        $deviceId = Cookie::get('device_id');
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
        
        return view('user.favorites', compact('favoriteRecipes'));
    }
    
    /**
     * Show user's activity
     */
    public function activity()
    {
        $user = Auth::user();
        
        // Get user's recent activity (for now, just recent logins)
        $activities = [
            [
                'type' => 'login',
                'description' => 'تسجيل دخول',
                'date' => $user->updated_at,
                'icon' => 'fas fa-sign-in-alt',
                'color' => 'text-green-600'
            ],
            [
                'type' => 'profile_update',
                'description' => 'تحديث الملف الشخصي',
                'date' => $user->updated_at,
                'icon' => 'fas fa-user-edit',
                'color' => 'text-blue-600'
            ]
        ];
        
        return view('user.activity', compact('activities'));
    }
}
