<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is controlled by auth:sanctum + token abilities
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'tags' => ['sometimes', 'array', 'max:5'],
            'tags.*' => ['string', 'max:30'],
        ];
    }
}
