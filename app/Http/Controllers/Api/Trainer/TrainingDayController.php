<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\StoreTrainingDayRequest;
use App\Http\Requests\Api\Trainer\UpdateTrainingDayRequest;
use App\Http\Resources\TrainingDayResource;
use App\Models\TrainingDay;
use App\Models\TrainingSheet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrainingDayController extends Controller
{
    public function store(StoreTrainingDayRequest $request, TrainingSheet $trainingSheet): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $day = $trainingSheet->trainingDays()->create($request->validated());

        return TrainingDayResource::make($day->load('muscleGroup'))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateTrainingDayRequest $request, TrainingDay $trainingDay): TrainingDayResource
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingDay->trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $trainingDay->update($request->validated());

        return TrainingDayResource::make($trainingDay->load('muscleGroup'));
    }

    public function destroy(Request $request, TrainingDay $trainingDay): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingDay->trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $trainingDay->delete();

        return response()->json(['message' => 'Divisão removida com sucesso.']);
    }
}
