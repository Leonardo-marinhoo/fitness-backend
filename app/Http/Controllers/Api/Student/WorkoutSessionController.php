<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Student\FinishWorkoutRequest;
use App\Http\Requests\Api\Student\RecordExerciseRequest;
use App\Http\Requests\Api\Student\StartWorkoutRequest;
use App\Http\Resources\WorkoutSessionExerciseResource;
use App\Http\Resources\WorkoutSessionResource;
use App\Models\TrainingDay;
use App\Models\WorkoutSession;
use App\Models\WorkoutSessionExercise;
use App\Services\WorkoutSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WorkoutSessionController extends Controller
{
    public function __construct(private readonly WorkoutSessionService $workoutSessionService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $student = $request->user()->student;

        $sessions = $student->workoutSessions()
            ->with(['trainingDay', 'trainer'])
            ->latest('started_at')
            ->get();

        return WorkoutSessionResource::collection($sessions);
    }

    public function start(StartWorkoutRequest $request): JsonResponse
    {
        $student = $request->user()->student;
        $trainingDay = TrainingDay::findOrFail($request->training_day_id);

        $session = $this->workoutSessionService->start($student, $trainingDay);

        return WorkoutSessionResource::make($session)
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, WorkoutSession $workoutSession): WorkoutSessionResource
    {
        $student = $request->user()->student;
        abort_if($workoutSession->student_id !== $student->id, 403, 'Acesso negado.');

        return WorkoutSessionResource::make(
            $workoutSession->load([
                'trainer',
                'trainingDay',
                'exercises.exercise.muscleGroup',
                'exercises.trainingExercise.exercise.muscleGroup',
                'exercises.trainingExercise.setDetails',
                'exercises.sets',
            ])
        );
    }

    public function finish(FinishWorkoutRequest $request, WorkoutSession $workoutSession): WorkoutSessionResource
    {
        $student = $request->user()->student;
        abort_if($workoutSession->student_id !== $student->id, 403, 'Acesso negado.');

        $session = $this->workoutSessionService->finish($workoutSession, $request->validated());

        return WorkoutSessionResource::make($session->load('exercises'));
    }

    public function cancel(FinishWorkoutRequest $request, WorkoutSession $workoutSession): WorkoutSessionResource
    {
        $student = $request->user()->student;
        abort_if($workoutSession->student_id !== $student->id, 403, 'Acesso negado.');

        $session = $this->workoutSessionService->cancel($workoutSession, $request->validated());

        return WorkoutSessionResource::make($session->load(['trainer', 'trainingDay', 'exercises']));
    }

    public function recordExercise(RecordExerciseRequest $request, WorkoutSessionExercise $workoutSessionExercise): WorkoutSessionExerciseResource
    {
        $student = $request->user()->student;
        abort_if($workoutSessionExercise->workoutSession->student_id !== $student->id, 403, 'Acesso negado.');

        $sessionExercise = $this->workoutSessionService->recordExercise($workoutSessionExercise, $request->validated());

        return WorkoutSessionExerciseResource::make($sessionExercise);
    }
}
