<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

// OWASP Input Validatie & IDOR: controleert types en verifieert via 'exists' of het record werkelijk bestaat
class SearchTmdbRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'movie_id' => ['nullable', 'integer', 'exists:movies,id'],
        ];
    }
}
