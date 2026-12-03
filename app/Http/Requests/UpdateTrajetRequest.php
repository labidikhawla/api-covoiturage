<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrajetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ville_id' => ['sometimes', 'required', 'integer', 'exists:villes,id'],
            'destination' => ['sometimes', 'required', 'string', 'max:255'],
            'date_depart' => ['sometimes', 'required', 'date'],
            'places_disponibles' => ['sometimes', 'required', 'integer', 'min:1'],
            'prix' => ['sometimes', 'required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'climatisation' => ['sometimes', 'required', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['integer', 'exists:options,id'],
        ];
    }
}