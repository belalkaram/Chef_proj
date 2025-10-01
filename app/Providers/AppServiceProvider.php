<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\RecipeRepositoryInterface;
use App\Repositories\EloquentRecipeRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RecipeRepositoryInterface::class, EloquentRecipeRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
