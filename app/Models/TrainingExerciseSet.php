<?php

namespace App\Models;

use App\Enums\SetType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'training_exercise_id', 'set_number', 'set_type',
    'target_reps', 'target_reps_min', 'target_reps_max', 'target_weight',
    'duration_seconds', 'distance_meters', 'rest_seconds', 'rir', 'rpe', 'notes',
])]
class TrainingExerciseSet extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'set_type' => SetType::class,
        ];
    }

    public function trainingExercise(): BelongsTo
    {
        return $this->belongsTo(TrainingExercise::class);
    }
}
