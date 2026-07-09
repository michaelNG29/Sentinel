<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMissingPersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'age' => ['nullable', 'string', 'max:50'],
            'photo' => ['required', 'string', 'max:2048'],
            'last_seen_location' => ['nullable', 'string', 'max:255'],
            'last_seen_latitude' => ['required', 'numeric', 'between:-90,90'],
            'last_seen_longitude' => ['required', 'numeric', 'between:-180,180'],
            'last_seen_at' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in(['missing', 'found', 'closed'])],
        ];
    }
}
