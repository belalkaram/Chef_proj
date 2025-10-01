<?php

namespace App\Services;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Validator;

class RecipeService
{
    public function getAllRecipes(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Recipe::query();

        // Apply search filter
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('ingredients', 'like', "%{$search}%")
                  ->orWhere('steps', 'like', "%{$search}%");
            });
        }

        // Apply tag filter
        if (!empty($filters['tag'])) {
            $query->whereJsonContains('tags', $filters['tag']);
        }

        // Apply sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    public function getRecipe(int $id): ?Recipe
    {
        return Recipe::find($id);
    }

    public function createRecipe(array $data): Recipe
    {
        $validatedData = $this->validateRecipeData($data);
        return Recipe::create($validatedData);
    }

    public function updateRecipe(Recipe $recipe, array $data): Recipe
    {
        $validatedData = $this->validateRecipeData($data, true);
        $recipe->update($validatedData);
        return $recipe->fresh();
    }

    public function deleteRecipe(Recipe $recipe): bool
    {
        return $recipe->delete();
    }

    public function getRecentRecipes(int $limit = 5): Collection
    {
        return Recipe::latest()
            ->take($limit)
            ->get();
    }

    public function getRecipeStats(): array
    {
        return [
            'total_recipes' => Recipe::count(),
            'recent_recipes' => $this->getRecentRecipes(),
        ];
    }

    public function getRecipesByTags()
    {
        $recipesByTags = collect();
        $recipes = Recipe::whereNotNull('tags')->get();
        
        foreach ($recipes as $recipe) {
            if (is_array($recipe->tags)) {
                foreach ($recipe->tags as $tag) {
                    $recipesByTags[$tag] = ($recipesByTags[$tag] ?? 0) + 1;
                }
            }
        }
        
        return $recipesByTags->sortDesc();
    }

    private function validateRecipeData(array $data, bool $isUpdate = false): array
    {
        $rules = [
            'name' => $isUpdate ? 'sometimes|string|max:255' : 'required|string|max:255',
            'ingredients' => $isUpdate ? 'sometimes|array|min:1' : 'required|array|min:1',
            'ingredients.*' => 'string',
            'steps' => $isUpdate ? 'sometimes|array|min:1' : 'required|array|min:1',
            'steps.*' => 'string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2MB max
            'image_data' => 'nullable|string',
            'image_type' => 'nullable|string',
            'image_name' => 'nullable|string',
            'cook_time' => 'nullable|string|max:50',
            'servings' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
        ];

        $validatedData = Validator::make($data, $rules)->validate();

        // Ensure arrays are properly formatted
        if (isset($validatedData['ingredients'])) {
            $validatedData['ingredients'] = array_values($validatedData['ingredients']);
        }
        if (isset($validatedData['steps'])) {
            $validatedData['steps'] = array_values($validatedData['steps']);
        }
        if (isset($validatedData['tags'])) {
            $validatedData['tags'] = array_values($validatedData['tags']);
        }

        return $validatedData;
    }
}
