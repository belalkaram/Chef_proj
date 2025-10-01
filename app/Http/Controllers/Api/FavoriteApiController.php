<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FavoriteService;
use Illuminate\Support\Str;

class FavoriteApiController extends Controller
{
    public function __construct(private FavoriteService $service) {}

    private function deviceId(Request $request): string
    {
        $id = $request->header('X-Device-Id') ?? $request->cookie('device_id');
        if (!$id) {
            $id = (string) Str::uuid();
        }
        return $id;
    }

    public function add(Request $request, int $recipeId)
    {
        $this->service->add($this->deviceId($request), $recipeId);
        return response()->json(['message'=>'Added']);
    }

    public function remove(Request $request, int $recipeId)
    {
        $this->service->remove($this->deviceId($request), $recipeId);
        return response()->json(['message'=>'Removed']);
    }

    public function list(Request $request)
    {
        return response()->json($this->service->list($this->deviceId($request)));
    }
}
