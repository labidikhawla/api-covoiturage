<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrajetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'destination' => $this->destination,
            'date_depart' => $this->date_depart?->toIso8601String(),
            'places_disponibles' => $this->places_disponibles,
            'prix' => $this->prix,
            'description' => $this->description,
            'climatisation' => $this->climatisation,
            'ville' => new VilleResource($this->whenLoaded('ville')),
            'conducteur' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'options' => OptionResource::collection($this->whenLoaded('options')),
        ];
    }
}