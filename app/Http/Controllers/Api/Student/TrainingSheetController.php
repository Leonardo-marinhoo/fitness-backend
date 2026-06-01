<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrainingSheetResource;
use App\Models\TrainingSheet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrainingSheetController extends Controller
{
    public function active(Request $request): TrainingSheetResource|JsonResponse
    {
        $student = $request->user()->student;

        $sheet = $student->trainingSheets()
            ->active()
            ->with(['trainingDays.trainingExercises.exercise.muscleGroup', 'trainingDays.trainingExercises.setDetails'])
            ->first();

        if (! $sheet) {
            return response()->json(['data' => null, 'message' => 'Nenhuma ficha ativa encontrada.']);
        }

        return TrainingSheetResource::make($sheet);
    }

    public function show(Request $request, TrainingSheet $trainingSheet): TrainingSheetResource
    {
        $student = $request->user()->student;
        abort_if($trainingSheet->student_id !== $student->id, 403, 'Acesso negado.');

        return TrainingSheetResource::make(
            $trainingSheet->load(['trainingDays.trainingExercises.exercise.muscleGroup', 'trainingDays.trainingExercises.setDetails'])
        );
    }
}
