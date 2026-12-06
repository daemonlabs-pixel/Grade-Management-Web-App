<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeacherAssignmentRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can update
     * a teacher assignment.
     *
     * More specific authorization will be handled through
     * policies or permissions.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for updating a teacher assignment.
     *
     * Only the fields provided in the request will be validated.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Retrieve the TeacherAssignment model from the route.
        $teacherAssignment = $this->route('teacher_assignment');

        // Use the submitted teacher_id if provided;
        // otherwise, retain the currently assigned teacher.
        $teacherId = $this->input(
            'teacher_id',
            $teacherAssignment->teacher_id
        );

        return [

            // New teacher, if the assignment is being changed.
            'teacher_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:teachers,id',
            ],

            // New class-subject combination, if being changed.
            'class_subject_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:class_subjects,id',

                // Prevent duplicate assignments while ignoring
                // the current teacher-assignment record.
                Rule::unique('teacher_assignments', 'class_subject_id')
                    ->where('teacher_id', $teacherId)
                    ->ignore($teacherAssignment->id),
            ],

        ];
    }
}

