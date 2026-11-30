<?php

namespace App\Http\Requests;

use App\Models\Material;
use Illuminate\Validation\Rule;

class StoreMaterialRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:150'],
            'type' => ['sometimes', 'string', Rule::in(Material::TYPES)],
            'file_url' => ['required', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
