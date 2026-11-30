<?php

namespace App\Http\Requests;

use App\Models\Enrollment;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateEnrollmentRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(Enrollment::STATUSES)],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $enrollment = $this->route('enrollment');

                if ($this->input('status') === 'activa' && $enrollment->status !== 'activa' && ! $enrollment->course->is_active) {
                    $validator->errors()->add('status', 'No se puede reactivar una inscripción de un curso inactivo.');
                }
            },
        ];
    }
}
