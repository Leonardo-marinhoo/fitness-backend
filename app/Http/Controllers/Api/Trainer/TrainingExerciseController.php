<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\ReorderTrainingExercisesRequest;
use App\Http\Requests\Api\Trainer\StoreTrainingExerciseRequest;
use App\Http\Requests\Api\Trainer\UpdateTrainingExerciseRequest;
use App\Http\Resources\TrainingExerciseResource;
use App\Models\TrainingDay;
use App\Models\TrainingExercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrainingExerciseController extends Controller
{
    public function store(StoreTrainingExerciseRequest $request, TrainingDay $trainingDay): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingDay->trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $exercise = $trainingDay->trainingExercises()->create($request->validated());

        return TrainingExerciseResource::make($exercise->load('exercise.muscleGroup'))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTrainingExerciseRequest $request, TrainingExercise $trainingExercise): TrainingExerciseResource
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingExercise->trainingDay->trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $trainingExercise->update($request->validated());

        return TrainingExerciseResource::make($trainingExercise->load('exercise.muscleGroup'));
    }

    public function destroy(Request $request, TrainingExercise $trainingExercise): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingExercise->trainingDay->trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $trainingExercise->delete();

        return response()->json(['message' => 'Exercício removido da divisão.']);
    }

    public function reorder(ReorderTrainingExercisesRequest $request, TrainingDay $trainingDay): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingDay->trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        foreach ($request->items as $item) {
            TrainingExercise::where('id', $item['id'])
                ->where('training_day_id', $trainingDay->id)
                ->update(['order' => $item['order']]);
        }

        return response()->json(['message' => 'Exercícios reordenados com sucesso.']);
    }
}
