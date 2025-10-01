<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RecipeService;
use App\Services\NotificationService;

class RecipeApiController extends Controller
{
    public function __construct(
        private RecipeService $recipeService,
        private NotificationService $notificationService
    ) {}

    /**
     * Get all recipes with filters and pagination - API endpoint
     * Returns JSON for mobile apps, SPAs, etc.
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search', 'tag', 'sort_by', 'sort_order']);
            $recipes = $this->recipeService->getAllRecipes($filters, 12);
            
            return response()->json([
                'success' => true,
                'data' => $recipes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load recipes',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a single recipe - API endpoint
     */
    public function show(int $id)
    {
        try {
            $recipe = $this->recipeService->getRecipe($id);
            
            if (!$recipe) {
                return response()->json([
                    'success' => false,
                    'error' => 'Recipe not found'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $recipe
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load recipe',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new recipe - API endpoint
     */
    public function store(Request $request)
    {
        try {
            $payload = $request->all();
            
            // Convert comma-separated to arrays if provided as textareas
            foreach (['ingredients','steps','tags'] as $k) {
                if (isset($payload[$k]) && is_string($payload[$k])) {
                    $payload[$k] = array_values(array_filter(array_map('trim', explode(PHP_EOL, $payload[$k]))));
                }
            }
            
            $recipe = $this->recipeService->createRecipe($payload);
            
            // Create notification
            $this->notificationService->notifyRecipeCreated($recipe->name);
            
            return response()->json([
                'success' => true,
                'data' => $recipe,
                'message' => 'Recipe created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create recipe',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a recipe - API endpoint
     */
    public function update(int $id, Request $request)
    {
        try {
            $recipe = $this->recipeService->getRecipe($id);
            
            if (!$recipe) {
                return response()->json([
                    'success' => false,
                    'error' => 'Recipe not found'
                ], 404);
            }
            
            $payload = $request->all();
            foreach (['ingredients','steps','tags'] as $k) {
                if (isset($payload[$k]) && is_string($payload[$k])) {
                    $payload[$k] = array_values(array_filter(array_map('trim', explode(PHP_EOL, $payload[$k]))));
                }
            }
            
            $updatedRecipe = $this->recipeService->updateRecipe($recipe, $payload);
            
            return response()->json([
                'success' => true,
                'data' => $updatedRecipe,
                'message' => 'Recipe updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to update recipe',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a recipe - API endpoint
     */
    public function destroy(int $id)
    {
        try {
            $recipe = $this->recipeService->getRecipe($id);
            
            if (!$recipe) {
                return response()->json([
                    'success' => false,
                    'error' => 'Recipe not found'
                ], 404);
            }
            
            $this->recipeService->deleteRecipe($recipe);
            
            return response()->json([
                'success' => true,
                'message' => 'Recipe deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to delete recipe',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
