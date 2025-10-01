<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        Recipe::create([
            'name' => 'Classic Tomato Pasta',
            'ingredients' => ['pasta','tomatoes','garlic','olive oil','basil','salt','pepper'],
            'steps' => ['Boil pasta','Saute garlic','Add tomatoes','Mix pasta','Season and serve'],
            'image_url' => null,
            'cook_time' => '25 min',
            'servings' => 2,
            'tags' => ['italian','vegetarian']
        ]);

        Recipe::create([
            'name' => 'Chicken Curry',
            'ingredients' => ['chicken','onion','garlic','ginger','spices','tomato','cream'],
            'steps' => ['Saute aromatics','Toast spices','Add chicken','Add tomato & simmer','Finish with cream'],
            'image_url' => null,
            'cook_time' => '40 min',
            'servings' => 4,
            'tags' => ['indian','main']
        ]);
    }
}
