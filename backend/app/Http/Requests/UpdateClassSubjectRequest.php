<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassSubjectRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can update
     * a class-subject association.
     *
     * More specific authorization will be handled through
     * policies or permissions.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for updating a class-subject association.
     *
     * Only the fields provided in the request will be validated.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Retrieve the ClassSubject model from the route.
        $classSubject = $this->route('class_subject');

        // Use the submitted class_id if provided;
        // otherwise, keep the class currently associated with the record.
        $classId = $this->input('class_id', $classSubject->class_id);

        return [

            // New school class, if the association is being moved.
            'class_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:classes,id',
            ],

            // New subject, if the association is being changed.
            'subject_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:subjects,id',

                // Prevent duplicate subject assignments within the class.
                // Ignore the current record when checking uniqueness.
                Rule::unique('class_subjects', 'subject_id')
                    ->where('class_id', $classId)
                    ->ignore($classSubject->id),
            ],

            // New positive whole-number coefficient, if provided.
            'coefficient' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
            ],

        ];
    }
}

