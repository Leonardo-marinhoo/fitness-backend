<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\TrainerFeedbackRequest;
use App\Http\Resources\WorkoutSessionResource;
use App\Models\WorkoutSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WorkoutSessionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $trainer = $request->user()->trainer;

        $query = WorkoutSession::where('trainer_id', $trainer->id)
            ->with(['student', 'trainingDay']);

        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('from')) {
            $query->whereDate('started_at', '>=', $request->from);
        }

        if ($request->has('to')) {
            $query->whereDate('started_at', '<=', $request->to);
        }

        return WorkoutSessionResource::collection(
            $query->latest('started_at')->get()
        );
    }

    public function show(Request $request, WorkoutSession $workoutSession): WorkoutSessionResource
    {
        $trainer = $request->user()->trainer;
        abort_if($workoutSession->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        return WorkoutSessionResource::make(
            $workoutSession->load(['student', 'exercises.exercise', 'exercises.sets'])
        );
    }

    public function feedback(TrainerFeedbackRequest $request, WorkoutSession $workoutSession): WorkoutSessionResource
    {
        $trainer = $request->user()->trainer;
        abort_if($workoutSession->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $workoutSession->update(['trainer_feedback' => $request->trainer_feedback]);

        return WorkoutSessionResource::make($workoutSession->load('exercises'));
    }
}
