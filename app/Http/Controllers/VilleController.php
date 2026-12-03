<?php

namespace App\Http\Controllers;

use App\Http\Resources\VilleResource;
use App\Models\Ville;
use Illuminate\Http\Request;

class VilleController extends Controller
{
    public function index()
    {
        return VilleResource::collection(Ville::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'gouvernorat' => ['required', 'string', 'max:255'],
        ]);

        $ville = Ville::create($validated);

        return (new VilleResource($ville))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Ville $ville)
    {
        return new VilleResource($ville);
    }
}