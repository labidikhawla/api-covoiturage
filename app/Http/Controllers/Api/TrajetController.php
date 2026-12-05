<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TrajetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Trajet::query()
            ->with(['user', 'ville', 'options'])
            ->latest('date_depart');

        if ($request->filled('ville')) {
            $slug = (string) $request->query('ville');
            $query->whereHas('ville', fn ($q) => $q->where('slug', '=', $slug));
        }

        $trajets = $query->paginate(10);

        return TrajetResource::collection($trajets);
    }

    public function show(int $id): TrajetResource
    {
        $trajet = Trajet::query()
            ->with(['user', 'ville', 'options'])
            ->findOrFail($id);

        return new TrajetResource($trajet);
    }
}