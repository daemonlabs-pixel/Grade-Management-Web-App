<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AcademicYearController;
use App\Http\Controllers\Api\AcademicPeriodController;
use App\Http\Controllers\Api\SchoolClassController;
use App\Http\Controllers\Api\EducationLevelController;
use App\Http\Controllers\Api\EducationProgramController;
use App\Http\Controllers\Api\SpecializationController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\GuardianController;
use App\Http\Controllers\Api\StudentGuardianController;
use App\Http\Controllers\Api\DeliberationController;
use App\Http\Controllers\Api\DeliberationResultController;
use App\Http\Controllers\Api\ReportCardController;
use App\Http\Controllers\Api\ReportCardItemController;
use App\Http\Controllers\Api\AssessmentController;
use App\Http\Controllers\Api\AssessmentTypeController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\GradeHistoryController;
use App\Http\Controllers\Api\GradeValidationController;
use App\Http\Controllers\Api\ClassSubjectController;
use App\Http\Controllers\Api\TeacherAssignmentController;
use App\Http\Controllers\Api\GradingScaleController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::apiResource('students', StudentController::class);
    Route::apiResource('academic-years', AcademicYearController::class);
    Route::apiResource('academic-periods', AcademicPeriodController::class);
    Route::apiResource('school-classes', SchoolClassController::class);
    Route::apiResource('education-levels', EducationLevelController::class);
    Route::apiResource('education-programs', EducationProgramController::class);
    Route::apiResource('specializations', SpecializationController::class);
    Route::apiResource('enrollments', EnrollmentController::class);
    Route::apiResource('guardians', GuardianController::class);
    Route::apiResource('student-guardians', StudentGuardianController::class);
    Route::apiResource('deliberations', DeliberationController::class);
    Route::apiResource('deliberation-results', DeliberationResultController::class);
    Route::apiResource('report-cards', ReportCardController::class);
    Route::apiResource('report-card-items', ReportCardItemController::class);
    Route::apiResource('assessments', AssessmentController::class);
    Route::apiResource('assessment-types', AssessmentTypeController::class);
    Route::apiResource('grades', GradeController::class);

    Route::apiResource('grade-histories', GradeHistoryController::class)
        ->only(['index', 'show']);

        Route::apiResource('grade-validations', GradeValidationController::class)
        ->only(['index', 'store', 'show', 'update']);

    Route::apiResource('class-subjects', ClassSubjectController::class);
    Route::apiResource('teacher-assignments', TeacherAssignmentController::class);
    Route::apiResource('grading-scales', GradingScaleController::class);
});