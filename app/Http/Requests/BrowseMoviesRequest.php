<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// OWASP Input Validatie: server-side sanitization en lengtebeperking op querystring parameters
class BrowseMoviesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
        ];
    }
}
