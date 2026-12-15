<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked by PostPolicy in the controller
    }

    public function rules(): array
    {
        // "sometimes" allows partial updates with PATCH
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'body' => ['sometimes', 'required', 'string'],
            'tags' => ['sometimes', 'array', 'max:5'],
            'tags.*' => ['string', 'max:30'],
        ];
    }
}
