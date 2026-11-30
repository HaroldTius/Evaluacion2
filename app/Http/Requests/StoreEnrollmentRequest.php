<?php

namespace App\Http\Requests;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEnrollmentRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id',
                Rule::unique('enrollments')->where('user_id', $this->input('user_id')),
            ],
            'status' => ['sometimes', 'string', Rule::in(Enrollment::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'course_id.unique' => 'El estudiante ya está inscrito en este curso.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('course_id')) {
                    return;
                }

                $course = Course::find($this->input('course_id'));

                if ($course && ! $course->is_active) {
                    $validator->errors()->add('course_id', 'El curso no está disponible para nuevas inscripciones.');
                }
            },
        ];
    }
}
