<?php

namespace App\Repositories;

use App\Models\Recipe;

class EloquentRecipeRepository implements RecipeRepositoryInterface
{
    public function paginate(int $perPage = 12)
    {
        return Recipe::orderByDesc('updated_at')->paginate($perPage);
    }

    public function find(int $id): ?Recipe
    {
        return Recipe::find($id);
    }

    public function create(array $data): Recipe
    {
        return Recipe::create($data);
    }

    public function update(Recipe $recipe, array $data): Recipe
    {
        $recipe->update($data);
        return $recipe;
    }

    public function delete(Recipe $recipe): bool
    {
        return (bool) $recipe->delete();
    }
}
