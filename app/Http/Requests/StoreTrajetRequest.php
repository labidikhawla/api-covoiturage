<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrajetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ville_id' => ['required', 'integer', 'exists:villes,id'],
            'destination' => ['required', 'string', 'max:255'],
            'date_depart' => ['required', 'date'],
            'places_disponibles' => ['required', 'integer', 'min:1', 'max:8'],
            'prix' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'climatisation' => ['sometimes', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['integer', 'exists:options,id'],
        ];
    }
}