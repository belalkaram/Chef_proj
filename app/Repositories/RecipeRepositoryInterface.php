<?php

namespace App\Repositories;

use App\Models\Recipe;

interface RecipeRepositoryInterface
{
    public function paginate(int $perPage = 12);
    public function find(int $id): ?Recipe;
    public function create(array $data): Recipe;
    public function update(Recipe $recipe, array $data): Recipe;
    public function delete(Recipe $recipe): bool;
}
