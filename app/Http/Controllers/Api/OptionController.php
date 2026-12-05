<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OptionResource;
use App\Models\Option;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OptionController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $options = Option::query()
            ->withCount('trajets')
            ->orderBy('nom')
            ->paginate(10);

        return OptionResource::collection($options);
    }

    public function show(int $id): OptionResource
    {
        $option = Option::query()->withCount('trajets')->findOrFail($id);

        return new OptionResource($option);
    }
}