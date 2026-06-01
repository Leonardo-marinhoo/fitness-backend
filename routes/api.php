<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Controllers\Api\MuscleGroupController;
use App\Http\Controllers\Api\Student;
use App\Http\Controllers\Api\SuperAdmin;
use App\Http\Controllers\Api\Trainer;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::get('/invitations/{token}', [InvitationController::class, 'show']);
Route::post('/invitations/{token}/accept', [InvitationController::class, 'accept']);

Route::middleware(['auth:sanctum', 'trainer'])
    ->prefix('trainer')
    ->group(function (): void {
        Route::get('/dashboard', Trainer\DashboardController::class);

        Route::get('/profile', [Trainer\ProfileController::class, 'show']);
        Route::patch('/profile', [Trainer\ProfileController::class, 'update']);

        Route::post('/student-invitations', [Trainer\StudentController::class, 'invite']);
        Route::apiResource('students', Trainer\StudentController::class);

        Route::get('/muscle-groups', [MuscleGroupController::class, 'index']);

        Route::get('/exercises', [Trainer\ExerciseController::class, 'index']);
        Route::post('/exercises', [Trainer\ExerciseController::class, 'store']);
        Route::get('/exercises/{exercise}', [Trainer\ExerciseController::class, 'show']);
        Route::patch('/exercises/{exercise}', [Trainer\ExerciseController::class, 'update']);
        Route::delete('/exercises/{exercise}', [Trainer\ExerciseController::class, 'destroy']);
        Route::post('/exercises/{exercise}/upload-photo', [Trainer\ExerciseController::class, 'uploadPhoto']);

        Route::apiResource('training-sheets', Trainer\TrainingSheetController::class);
        Route::post('training-sheets/{trainingSheet}/activate', [Trainer\TrainingSheetController::class, 'activate']);
        Route::post('training-sheets/{trainingSheet}/duplicate', [Trainer\TrainingSheetController::class, 'duplicate']);

        Route::post('training-sheets/{trainingSheet}/days', [Trainer\TrainingDayController::class, 'store']);
        Route::patch('training-days/{trainingDay}', [Trainer\TrainingDayController::class, 'update']);
        Route::delete('training-days/{trainingDay}', [Trainer\TrainingDayController::class, 'destroy']);

        Route::post('training-days/{trainingDay}/exercises', [Trainer\TrainingExerciseController::class, 'store']);
        Route::patch('training-exercises/{trainingExercise}', [Trainer\TrainingExerciseController::class, 'update']);
        Route::delete('training-exercises/{trainingExercise}', [Trainer\TrainingExerciseController::class, 'destroy']);
        Route::patch('training-days/{trainingDay}/exercises/reorder', [Trainer\TrainingExerciseController::class, 'reorder']);

        Route::get('workout-sessions', [Trainer\WorkoutSessionController::class, 'index']);
        Route::get('workout-sessions/{workoutSession}', [Trainer\WorkoutSessionController::class, 'show']);
        Route::patch('workout-sessions/{workoutSession}/feedback', [Trainer\WorkoutSessionController::class, 'feedback']);

        Route::get('students/{student}/physical-assessments', [Trainer\PhysicalAssessmentController::class, 'index']);
        Route::post('students/{student}/physical-assessments', [Trainer\PhysicalAssessmentController::class, 'store']);
        Route::get('physical-assessments/{physicalAssessment}', [Trainer\PhysicalAssessmentController::class, 'show']);
        Route::patch('physical-assessments/{physicalAssessment}', [Trainer\PhysicalAssessmentController::class, 'update']);
        Route::delete('physical-assessments/{physicalAssessment}', [Trainer\PhysicalAssessmentController::class, 'destroy']);
        Route::post('physical-assessments/{physicalAssessment}/photos', [Trainer\PhysicalAssessmentController::class, 'uploadPhoto']);
    });

Route::middleware(['auth:sanctum', 'student'])
    ->prefix('student')
    ->group(function (): void {
        Route::get('/profile', [Student\ProfileController::class, 'show']);
        Route::patch('/profile', [Student\ProfileController::class, 'update']);
        Route::get('/evolution-summary', Student\EvolutionSummaryController::class);

        Route::get('/anamnesis', [Student\AnamnesisController::class, 'show']);
        Route::patch('/anamnesis', [Student\AnamnesisController::class, 'update']);
        Route::get('/anamnesis/photos', [Student\AnamnesisController::class, 'photos']);
        Route::post('/anamnesis/photos', [Student\AnamnesisController::class, 'uploadPhoto']);

        Route::get('/training-sheets/active', [Student\TrainingSheetController::class, 'active']);
        Route::get('/training-sheets/{trainingSheet}', [Student\TrainingSheetController::class, 'show']);

        Route::get('/workout-sessions', [Student\WorkoutSessionController::class, 'index']);
        Route::post('/workout-sessions', [Student\WorkoutSessionController::class, 'start']);
        Route::get('/workout-sessions/{workoutSession}', [Student\WorkoutSessionController::class, 'show']);
        Route::patch('/workout-sessions/{workoutSession}/finish', [Student\WorkoutSessionController::class, 'finish']);
        Route::patch('/workout-sessions/{workoutSession}/cancel', [Student\WorkoutSessionController::class, 'cancel']);
        Route::patch('/workout-session-exercises/{workoutSessionExercise}', [Student\WorkoutSessionController::class, 'recordExercise']);

        Route::get('/physical-assessments', [Student\PhysicalAssessmentController::class, 'index']);
        Route::get('/physical-assessments/{physicalAssessment}', [Student\PhysicalAssessmentController::class, 'show']);
    });

Route::middleware(['auth:sanctum', 'super_admin'])
    ->prefix('super-admin')
    ->group(function (): void {
        Route::get('/trainers', [SuperAdmin\TrainerController::class, 'index']);
        Route::post('/trainer-invitations', [SuperAdmin\TrainerController::class, 'invite']);
    });

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/muscle-groups', [MuscleGroupController::class, 'index']);
});
