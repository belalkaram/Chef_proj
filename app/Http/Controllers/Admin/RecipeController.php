<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Services\RecipeService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function __construct(
        private RecipeService $recipeService,
        private NotificationService $notificationService
    ) {}
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'tag', 'sort_by', 'sort_order']);
        $recipes = $this->recipeService->getAllRecipes($filters, 12);
        
        // Get all unique tags for filter
        $allTags = collect($this->recipeService->getRecipesByTags())->keys();

        return view('admin.recipes.index', compact('recipes', 'allTags'));
    }

    public function create()
    {
        return view('admin.recipes.create');
    }

    public function store(Request $request)
    {
        try {
            $payload = $request->all();
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                
                // Validate image
                if ($image->isValid()) {
                    try {
                        // Convert image to base64
                        $imageData = base64_encode(file_get_contents($image->getRealPath()));
                        $imageType = $image->getMimeType();
                        $imageName = $image->getClientOriginalName();
                        
                        $payload['image_data'] = $imageData;
                        $payload['image_type'] = $imageType;
                        $payload['image_name'] = $imageName;
                        
                    } catch (\Exception $e) {
                        return redirect()->back()
                                        ->withInput()
                                        ->with('error', 'Failed to process image: ' . $e->getMessage());
                    }
                } else {
                    return redirect()->back()
                                    ->withInput()
                                    ->with('error', 'Invalid image file. Please try again.');
                }
            }
            
            // Convert textarea inputs to arrays
            foreach (['ingredients', 'steps'] as $field) {
                if (isset($payload[$field]) && is_string($payload[$field])) {
                    $payload[$field] = array_values(array_filter(array_map('trim', explode(PHP_EOL, $payload[$field]))));
                }
            }

            $recipe = $this->recipeService->createRecipe($payload);
            
            // Create notification
            $this->notificationService->notifyRecipeCreated($recipe->name);

            return redirect()->route('admin.recipes.index')
                ->with('success', 'Recipe created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to create recipe: ' . $e->getMessage());
        }
    }

    public function show(Recipe $recipe)
    {
        return view('admin.recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        return view('admin.recipes.edit', compact('recipe'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        try {
            $payload = $request->all();
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                
                // Validate image
                if ($image->isValid()) {
                    try {
                        // Convert image to base64
                        $imageData = base64_encode(file_get_contents($image->getRealPath()));
                        $imageType = $image->getMimeType();
                        $imageName = $image->getClientOriginalName();
                        
                        $payload['image_data'] = $imageData;
                        $payload['image_type'] = $imageType;
                        $payload['image_name'] = $imageName;
                        
                        // Clear old image_url if exists
                        $payload['image_url'] = null;
                        
                    } catch (\Exception $e) {
                        return redirect()->back()
                                        ->withInput()
                                        ->with('error', 'Failed to process image: ' . $e->getMessage());
                    }
                } else {
                    return redirect()->back()
                                    ->withInput()
                                    ->with('error', 'Invalid image file. Please try again.');
                }
            }
            
            // Convert textarea inputs to arrays
            foreach (['ingredients', 'steps'] as $field) {
                if (isset($payload[$field]) && is_string($payload[$field])) {
                    $payload[$field] = array_values(array_filter(array_map('trim', explode(PHP_EOL, $payload[$field]))));
                }
            }

            $this->recipeService->updateRecipe($recipe, $payload);

            return redirect()->route('admin.recipes.index')
                ->with('success', 'Recipe updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update recipe: ' . $e->getMessage());
        }
    }

    public function destroy(Recipe $recipe)
    {
        try {
            $this->recipeService->deleteRecipe($recipe);

            return redirect()->route('admin.recipes.index')
                ->with('success', 'Recipe deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.recipes.index')
                            ->with('error', 'Failed to delete recipe: ' . $e->getMessage());
        }
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'recipe_ids' => 'required|array',
            'recipe_ids.*' => 'exists:recipes,id',
        ]);

        Recipe::whereIn('id', $request->recipe_ids)->delete();

        return response()->json([
            'success' => true,
            'message' => count($request->recipe_ids) . ' recipes deleted successfully!'
        ]);
    }
}
