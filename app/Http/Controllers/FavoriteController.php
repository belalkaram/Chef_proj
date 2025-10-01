<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FavoriteService;
use Illuminate\Support\Str;

class FavoriteController extends Controller
{
    public function __construct(private FavoriteService $service) {}

    private function deviceId(Request $request): string
    {
        $id = $request->cookie('device_id');
        if (!$id) {
            $id = Str::uuid()->toString();
            cookie()->queue(cookie()->forever('device_id', $id));
        }
        return $id;
    }

    public function add(Request $request, int $recipeId)
    {
        $this->service->add($this->deviceId($request), $recipeId);
        return back()->with('success', 'Added to favorites');
    }

    public function remove(Request $request, int $recipeId)
    {
        $this->service->remove($this->deviceId($request), $recipeId);
        return back()->with('success', 'Removed from favorites');
    }

    public function list(Request $request)
    {
        $favorites = $this->service->list($this->deviceId($request));
        return view('recipes.favorites', compact('favorites'));
    }
}
