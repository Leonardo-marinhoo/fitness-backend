<?php

namespace App\Http\Controllers\Api\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trainer\StoreExerciseRequest;
use App\Http\Requests\Api\Trainer\UpdateExerciseRequest;
use App\Http\Resources\ExerciseResource;
use App\Models\Exercise;
use App\Support\Storage\PublicStoragePath;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class ExerciseController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $trainer = $request->user()->trainer;

        $exercises = Exercise::availableForTrainer($trainer->id)
            ->with('muscleGroup')
            ->get();

        return ExerciseResource::collection($exercises);
    }

    public function store(StoreExerciseRequest $request): JsonResponse
    {
        $trainer = $request->user()->trainer;

        $payload = $request->validated();
        if (array_key_exists('image_url', $payload)) {
            $payload['image_url'] = PublicStoragePath::normalizeForDatabase($payload['image_url']);
        }

        $exercise = Exercise::create(array_merge($payload, [
            'is_global' => false,
            'created_by_trainer_id' => $trainer->id,
        ]));

        return ExerciseResource::make($exercise->load('muscleGroup'))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Exercise $exercise): ExerciseResource
    {
        $trainer = $request->user()->trainer;
        abort_if(
            ! $exercise->is_global && $exercise->created_by_trainer_id !== $trainer->id,
            403,
            'Acesso negado.'
        );

        return ExerciseResource::make($exercise->load('muscleGroup'));
    }

    public function update(UpdateExerciseRequest $request, Exercise $exercise): ExerciseResource
    {
        $trainer = $request->user()->trainer;
        abort_if($exercise->created_by_trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $payload = $request->validated();
        if (array_key_exists('image_url', $payload)) {
            $payload['image_url'] = PublicStoragePath::normalizeForDatabase($payload['image_url']);
        }

        $exercise->update($payload);

        return ExerciseResource::make($exercise->load('muscleGroup'));
    }

    public function destroy(Request $request, Exercise $exercise): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if($exercise->created_by_trainer_id !== $trainer->id, 403, 'Acesso negado.');

        $isUsedInSheets = $exercise->trainingExercises()->exists();

        if ($isUsedInSheets) {
            abort(422, 'Não é possível remover um exercício que está sendo usado em fichas de treino.');
        }

        $exercise->delete();

        return response()->json(['message' => 'Exercício removido com sucesso.']);
    }

    public function uploadPhoto(Request $request, Exercise $exercise): JsonResponse
    {
        $trainer = $request->user()->trainer;
        abort_if(
            ! $exercise->is_global && $exercise->created_by_trainer_id !== $trainer->id,
            403,
            'Acesso negado.'
        );

        $request->validate([
            'photo' => ['required', 'image', 'max:8192'],
        ]);

        PublicStoragePath::deleteIfStored($exercise->image_url);

        $path = Storage::disk('public')->put('exercise-photos', $request->file('photo'));

        $exercise->update(['image_url' => $path]);

        return response()->json([
            'data' => ['image_url' => PublicStoragePath::urlForApi($path)],
        ]);
    }
}
