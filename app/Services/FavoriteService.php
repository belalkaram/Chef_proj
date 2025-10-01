<?php

namespace App\Services;

use App\Models\Favorite;
use App\Models\Recipe;
use Carbon\Carbon;

class FavoriteService
{
    public function add(string $deviceId, int $recipeId): bool
    {
        $exists = Favorite::where('device_id', $deviceId)->where('recipe_id', $recipeId)->exists();
        if ($exists) return true;
        Favorite::create([
            'device_id' => $deviceId,
            'recipe_id' => $recipeId,
            'created_at' => Carbon::now(),
        ]);
        return true;
    }

    public function remove(string $deviceId, int $recipeId): bool
    {
        return (bool) Favorite::where('device_id', $deviceId)->where('recipe_id', $recipeId)->delete();
    }

    public function list(string $deviceId)
    {
        return Favorite::with('recipe:id,name,image_url,servings,cook_time')
            ->where('device_id', $deviceId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function check(string $deviceId, int $recipeId): bool
    {
        return Favorite::where('device_id', $deviceId)->where('recipe_id', $recipeId)->exists();
    }
}
