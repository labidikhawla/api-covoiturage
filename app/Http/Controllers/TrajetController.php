<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrajetRequest;
use App\Http\Requests\UpdateTrajetRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function index(Request $request)
    {
        $query = Trajet::with(['ville', 'user', 'options']);

        if ($request->filled('ville_id')) {
            $query->where('ville_id', $request->integer('ville_id'));
        }

        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . $request->string('destination') . '%');
        }

        return TrajetResource::collection($query->latest()->get());
    }

    public function store(StoreTrajetRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $trajet = Trajet::create($data);

        if ($request->has('options')) {
            $trajet->options()->sync($request->input('options', []));
        }

        $trajet->load(['ville', 'user', 'options']);

        return (new TrajetResource($trajet))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Trajet $trajet)
    {
        $trajet->load(['ville', 'user', 'options']);

        return new TrajetResource($trajet);
    }

    public function update(UpdateTrajetRequest $request, Trajet $trajet)
    {
        if ($trajet->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Action non autorisée.',
            ], 403);
        }

        $data = $request->validated();
        $trajet->update($data);

        if ($request->has('options')) {
            $trajet->options()->sync($request->input('options', []));
        }

        $trajet->load(['ville', 'user', 'options']);

        return new TrajetResource($trajet);
    }

    public function destroy(Request $request, Trajet $trajet)
    {
        if ($trajet->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Action non autorisée.',
            ], 403);
        }

        $trajet->delete();

        return response()->json([
            'message' => 'Trajet supprimé.',
        ]);
    }
}