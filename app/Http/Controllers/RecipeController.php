<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RecipeService;
use App\Services\NotificationService;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    public function __construct(
        private RecipeService $recipeService,
        private NotificationService $notificationService
    ) {}

    private function deviceId(Request $request): string
    {
        $id = $request->cookie('device_id');
        if (!$id) {
            $id = Str::uuid()->toString();
            cookie()->queue(cookie()->forever('device_id', $id));
        }
        return $id;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'tag', 'sort_by', 'sort_order']);
        $recipes = $this->recipeService->getAllRecipes($filters, 12);
        return view('recipes.index', compact('recipes'));
    }

    public function show(int $id)
    {
        $recipe = $this->recipeService->getRecipe($id);
        abort_unless($recipe, 404);
        return view('recipes.show', compact('recipe'));
    }

    public function create()
    {
        return view('recipes.create');
    }

    public function store(Request $request)
    {
        try {
            $payload = $request->all();
            // convert comma-separated to arrays if provided as textareas
            foreach (['ingredients','steps','tags'] as $k) {
                if (isset($payload[$k]) && is_string($payload[$k])) {
                    $payload[$k] = array_values(array_filter(array_map('trim', explode(PHP_EOL, $payload[$k]))));
                }
            }
            
            $recipe = $this->recipeService->createRecipe($payload);
            
            // Create notification
            $this->notificationService->notifyRecipeCreated($recipe->name);
            
            return redirect()->route('recipes.show', $recipe->id)->with('success', 'Recipe created successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to create recipe: ' . $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        $recipe = $this->recipeService->getRecipe($id);
        abort_unless($recipe, 404);
        return view('recipes.edit', compact('recipe'));
    }

    public function update(int $id, Request $request)
    {
        try {
            $recipe = $this->recipeService->getRecipe($id);
            abort_unless($recipe, 404);
            
            $payload = $request->all();
            foreach (['ingredients','steps','tags'] as $k) {
                if (isset($payload[$k]) && is_string($payload[$k])) {
                    $payload[$k] = array_values(array_filter(array_map('trim', explode(PHP_EOL, $payload[$k]))));
                }
            }
            
            $updatedRecipe = $this->recipeService->updateRecipe($recipe, $payload);
            
            return redirect()->route('recipes.show', $updatedRecipe->id)->with('success', 'Recipe updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update recipe: ' . $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $recipe = $this->recipeService->getRecipe($id);
            abort_unless($recipe, 404);
            
            $this->recipeService->deleteRecipe($recipe);
            
            return redirect()->route('recipes.index')->with('success', 'Recipe deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('recipes.index')->with('error', 'Failed to delete recipe: ' . $e->getMessage());
        }
    }
}
