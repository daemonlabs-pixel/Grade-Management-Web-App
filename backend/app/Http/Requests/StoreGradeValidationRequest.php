<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGradeValidationRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user can submit
     * grades for validation.
     *
     * More specific authorization will be handled through
     * policies or permissions.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for submitting grades
     * for administrative review.
     *
     * A new validation submission must always start as PENDING.
     * The application assigns the status and user-related fields.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            // Assessment whose grades are being submitted.
            'assessment_id' => [
                'required',
                'integer',
                'exists:assessments,id',

                // An assessment cannot have more than one
                // pending validation at the same time.
                Rule::unique('grade_validations', 'assessment_id')
                    ->where('status', 'PENDING'),
            ],

            // Optional comments accompanying the submission.
            'comments' => [
                'nullable',
                'string',
            ],
        ];
    }
}
