<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class SearchTmdbRequest extends FormRequest
{
    

    public function authorize(): bool
    {
        return true;
    }

    
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'movie_id' => ['nullable', 'integer', 'exists:movies,id'],
        ];
    }
}
