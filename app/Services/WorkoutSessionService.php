<?php

namespace App\Services;

use App\Enums\TrainingSheetStatus;
use App\Enums\WorkoutSessionExerciseStatus;
use App\Enums\WorkoutSessionStatus;
use App\Models\Student;
use App\Models\TrainingDay;
use App\Models\WorkoutSession;
use App\Models\WorkoutSessionExercise;
use App\Models\WorkoutSessionExerciseSet;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class WorkoutSessionService
{
    public function start(Student $student, TrainingDay $trainingDay): WorkoutSession
    {
        $activeSheet = $student->trainingSheets()
            ->where('status', TrainingSheetStatus::Active->value)
            ->first();

        if (! $activeSheet) {
            throw new UnprocessableEntityHttpException('O aluno não possui uma ficha ativa.');
        }

        if ($trainingDay->training_sheet_id !== $activeSheet->id) {
            throw new UnprocessableEntityHttpException('A divisão não pertence à ficha ativa do aluno.');
        }

        $trainingExercises = $trainingDay->trainingExercises()->orderBy('order')->get();

        if ($trainingExercises->isEmpty()) {
            throw new UnprocessableEntityHttpException('Esta divisão não possui exercícios para iniciar o treino.');
        }

        $existingSession = WorkoutSession::query()
            ->where('student_id', $student->id)
            ->where('training_day_id', $trainingDay->id)
            ->where('status', WorkoutSessionStatus::Started->value)
            ->latest('id')
            ->first();

        if ($existingSession) {
            return tap(
                $existingSession->load([
                    'trainer',
                    'trainingDay',
                    'exercises.exercise.muscleGroup',
                    'exercises.trainingExercise.exercise.muscleGroup',
                    'exercises.trainingExercise.setDetails',
                    'exercises.sets',
                ]),
                fn (WorkoutSession $session) => $session->setAttribute('was_resumed', true)
            );
        }

        return DB::transaction(function () use ($student, $trainingDay, $activeSheet, $trainingExercises): WorkoutSession {
            /** @var WorkoutSession $session */
            $session = WorkoutSession::create([
                'student_id' => $student->id,
                'trainer_id' => $student->trainer_id,
                'training_sheet_id' => $activeSheet->id,
                'training_day_id' => $trainingDay->id,
                'started_at' => now(),
                'status' => WorkoutSessionStatus::Started->value,
            ]);

            foreach ($trainingExercises as $trainingExercise) {
                WorkoutSessionExercise::create([
                    'workout_session_id' => $session->id,
                    'training_exercise_id' => $trainingExercise->id,
                    'exercise_id' => $trainingExercise->exercise_id,
                    'status' => WorkoutSessionExerciseStatus::Pending->value,
                ]);
            }

            return tap(
                $session->load([
                    'trainer',
                    'trainingDay',
                    'exercises.exercise.muscleGroup',
                    'exercises.trainingExercise.exercise.muscleGroup',
                    'exercises.trainingExercise.setDetails',
                    'exercises.sets',
                ]),
                fn (WorkoutSession $createdSession) => $createdSession->setAttribute('was_resumed', false)
            );
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function finish(WorkoutSession $session, array $data): WorkoutSession
    {
        $session->update([
            'status' => WorkoutSessionStatus::Completed->value,
            'finished_at' => now(),
            'student_notes' => $data['student_notes'] ?? null,
        ]);

        return $session->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function cancel(WorkoutSession $session, array $data): WorkoutSession
    {
        $session->update([
            'status' => WorkoutSessionStatus::Cancelled->value,
            'finished_at' => now(),
            'student_notes' => $data['student_notes'] ?? $session->student_notes,
        ]);

        return $session->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordExercise(WorkoutSessionExercise $sessionExercise, array $data): WorkoutSessionExercise
    {
        $sessionExercise->update([
            'status' => $data['status'],
            'performed_sets' => $data['performed_sets'] ?? null,
            'performed_reps' => $data['performed_reps'] ?? null,
            'performed_weight' => $data['performed_weight'] ?? null,
            'difficulty' => $data['difficulty'] ?? null,
            'pain_level' => $data['pain_level'] ?? null,
            'student_feedback' => $data['student_feedback'] ?? null,
        ]);

        if (! empty($data['sets'])) {
            foreach ($data['sets'] as $setData) {
                WorkoutSessionExerciseSet::updateOrCreate(
                    [
                        'workout_session_exercise_id' => $sessionExercise->id,
                        'set_number' => $setData['set_number'],
                    ],
                    [
                        'training_exercise_set_id' => $setData['training_exercise_set_id'] ?? null,
                        'performed_reps' => $setData['performed_reps'] ?? null,
                        'performed_weight' => $setData['performed_weight'] ?? null,
                        'duration_seconds' => $setData['duration_seconds'] ?? null,
                        'distance_meters' => $setData['distance_meters'] ?? null,
                        'difficulty' => $setData['difficulty'] ?? null,
                        'pain_level' => $setData['pain_level'] ?? null,
                        'completed' => $setData['completed'] ?? false,
                        'student_feedback' => $setData['student_feedback'] ?? null,
                    ]
                );
            }
        }

        return $sessionExercise->load([
            'exercise.muscleGroup',
            'trainingExercise.exercise.muscleGroup',
            'trainingExercise.setDetails',
            'sets',
        ]);
    }
}
