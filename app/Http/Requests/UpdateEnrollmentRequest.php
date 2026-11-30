<?php

namespace App\Http\Requests;

use App\Models\Enrollment;
use Illuminate\Validation\Rule;

class UpdateEnrollmentRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(Enrollment::STATUSES)],
        ];
    }
}
