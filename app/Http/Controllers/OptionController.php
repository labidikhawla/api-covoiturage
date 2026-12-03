<?php

namespace App\Http\Controllers;

use App\Http\Resources\OptionResource;
use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function index()
    {
        return OptionResource::collection(Option::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:options,nom'],
        ]);

        $option = Option::create($validated);

        return (new OptionResource($option))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Option $option)
    {
        return new OptionResource($option);
    }
}