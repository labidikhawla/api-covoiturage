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
            'user_id' => $this->user_id,
            'ville_id' => $this->ville_id,
            'destination' => $this->destination,
            'date_depart' => $this->date_depart?->toIso8601String(),
            'places_disponibles' => $this->places_disponibles,
            'prix' => $this->prix,
            'description' => $this->description,
            'climatisation' => $this->climatisation,
            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'ville' => new VilleResource($this->whenLoaded('ville')),
            'options' => OptionResource::collection($this->whenLoaded('options')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}