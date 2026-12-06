<?php

namespace App\Http\Requests;

use App\Models\Assessment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateGradeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Retrieve the existing grade from the route.
        $grade = $this->route('grade');

        // Use submitted values when available; otherwise, use existing values.
        $enrollmentId = $this->input('enrollment_id', $grade->enrollment_id);
        $assessmentId = $this->input('assessment_id', $grade->assessment_id);
        $status = $this->input('status', $grade->status);
        $classId = $this->input('class_id', $grade->class_id);

        // Determine whether the existing or submitted score is available.
        $effectiveScore = $this->input('score', $grade->score);

        return [
            // The enrollment must belong to the selected class.
            'enrollment_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('enrollments', 'id')
                    ->where('class_id', $classId),
            ],

            // The assessment must belong to the selected class.
            // A student can have only one grade per assessment.
            'assessment_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('assessments', 'id')
                    ->where('class_id', $classId),
                Rule::unique('grades', 'assessment_id')
                    ->where('enrollment_id', $enrollmentId)
                    ->ignore($grade->id),
            ],

            // The class must exist.
            'class_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:classes,id',
            ],

            // A score is required when the effective status is GRADED
            // and neither the request nor the existing grade has a score.
            'score' => [
                'sometimes',
                Rule::requiredIf(
                    $status === 'GRADED' && $effectiveScore === null
                ),
                Rule::prohibitedIf($status !== 'GRADED'),
                'nullable',
                'numeric',
                'min:0',
                'max:999.99',
            ],

            // Only the four supported statuses are accepted.
            'status' => [
                'sometimes',
                'required',
                'string',
                Rule::in(['GRADED', 'ABSENT', 'EXCUSED', 'EXEMPTED']),
            ],

            'comments' => [
                'sometimes',
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Perform additional validation after the regular rules.
     *
     * Ensure the submitted or existing score does not exceed
     * the maximum score of the effective assessment.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {

                // Retrieve the existing grade.
                $grade = $this->route('grade');

                // Determine the effective values.
                $status = $this->input('status', $grade->status);
                $assessmentId = $this->input(
                    'assessment_id',
                    $grade->assessment_id
                );
                $score = $this->input('score', $grade->score);

                // Skip further checks if relevant validation has failed.
                if (
                    $validator->errors()->has('assessment_id') ||
                    $validator->errors()->has('score') ||
                    $validator->errors()->has('status')
                ) {
                    return;
                }

                // Only graded records require a score comparison.
                if ($status !== 'GRADED' || $score === null) {
                    return;
                }

                // Retrieve the assessment associated with this grade.
                $assessment = Assessment::find($assessmentId);

                // Reject scores exceeding the assessment's maximum.
                if ($assessment && $score > $assessment->max_score) {
                    $validator->errors()->add(
                        'score',
                        "The score cannot exceed the assessment's maximum score of {$assessment->max_score}."
                    );
                }
            },
        ];
    }
}
