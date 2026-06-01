<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\StoreTrainingSheetRequest;
use App\Http\Requests\Api\Trainer\UpdateTrainingSheetRequest;
use App\Http\Resources\TrainingSheetResource;
use App\Models\TrainingSheet;
use App\Services\TrainingSheetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TrainingSheetController extends Controller
{
    public function __construct(private readonly TrainingSheetService $trainingSheetService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $trainer = $request->user()->trainer;

        $query = $trainer->trainingSheets()->with(['student', 'trainingDays']);

        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        return TrainingSheetResource::collection($query->get());
    }

    public function store(StoreTrainingSheetRequest $request): JsonResponse
    {
        $trainer = $request->user()->trainer;

        $sheet = TrainingSheet::create(array_merge($request->validated(), [
            'trainer_id' => $trainer->id,
            'status' => 'draft',
        ]));

        return TrainingSheetResource::make($sheet->load('trainingDays'))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, TrainingSheet $trainingSheet): TrainingSheetResource
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        return TrainingSheetResource::make(
            $trainingSheet->load(['trainingDays.trainingExercises.exercise.muscleGroup', 'trainingDays.trainingExercises.setDetails'])
        );
    }

    public function update(UpdateTrainingSheetRequest $request, TrainingSheet $trainingSheet): TrainingSheetResource
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $trainingSheet->update($request->validated());

        return TrainingSheetResource::make($trainingSheet->load('trainingDays'));
    }

    public function destroy(Request $request, TrainingSheet $trainingSheet): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $hasHistory = $trainingSheet->workoutSessions()->exists();

        if ($hasHistory) {
            $this->trainingSheetService->archive($trainingSheet);

            return response()->json(['message' => 'Ficha arquivada pois possui histórico de sessões.']);
        }

        $trainingSheet->delete();

        return response()->json(['message' => 'Ficha removida com sucesso.']);
    }

    public function activate(Request $request, TrainingSheet $trainingSheet): TrainingSheetResource
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $sheet = $this->trainingSheetService->activate($trainingSheet);

        return TrainingSheetResource::make($sheet->load('trainingDays'));
    }

    public function duplicate(Request $request, TrainingSheet $trainingSheet): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($trainingSheet->trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
        ]);

        $student = $trainer->students()->findOrFail($validated['student_id']);

        $sheet = $this->trainingSheetService->duplicate($trainingSheet, $student->id);

        return TrainingSheetResource::make(
            $sheet->load(['trainingDays.trainingExercises.exercise.muscleGroup'])
        )
            ->response()
            ->setStatusCode(201);
    }
}
