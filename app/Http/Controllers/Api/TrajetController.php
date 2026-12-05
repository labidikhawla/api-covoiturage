<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrajetRequest;
use App\Http\Requests\UpdateTrajetRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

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

    public function store(StoreTrajetRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $optionIds = $validated['options'] ?? [];
        unset($validated['options']);

        $trajet = Trajet::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        if (! empty($optionIds)) {
            $trajet->options()->sync($optionIds);
        }

        $trajet->load(['user', 'ville', 'options']);

        return (new TrajetResource($trajet))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTrajetRequest $request, int $id): TrajetResource
    {
        $trajet = Trajet::findOrFail($id);

        Gate::authorize('update', $trajet);

        $validated = $request->validated();
        $optionIds = $validated['options'] ?? null;
        unset($validated['options']);

        $trajet->update($validated);

        if (is_array($optionIds)) {
            $trajet->options()->sync($optionIds);
        }

        $trajet->load(['user', 'ville', 'options']);

        return new TrajetResource($trajet);
    }

    public function destroy(int $id): JsonResponse
    {
        $trajet = Trajet::findOrFail($id);

        Gate::authorize('delete', $trajet);

        $trajet->delete();

        return response()->json([
            'message' => 'Trajet supprimé avec succès.',
        ]);
    }
}