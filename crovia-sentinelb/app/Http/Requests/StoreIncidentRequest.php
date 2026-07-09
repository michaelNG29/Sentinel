<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class StoreIncidentRequest extends FormRequest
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
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'incident_type_id' => ['required', 'integer', 'exists:incident_types,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'location_address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'location_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'location_region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'location_city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'location_district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'severity' => ['sometimes', Rule::in(['low', 'medium', 'high', 'critical'])],
            'status' => ['sometimes', Rule::in(['pending', 'verified', 'active', 'rejected', 'resolved'])],
        ];

        if (Schema::hasColumn('incidents', 'incident_category_id')) {
            $rules['incident_category_id'] = ['required', 'integer', 'exists:incident_categories,id'];
        }

        return $rules;
    }
}
