<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'workout_session_exercise_id', 'training_exercise_set_id', 'set_number',
    'performed_reps', 'performed_weight', 'duration_seconds', 'distance_meters',
    'difficulty', 'pain_level', 'completed', 'student_feedback',
])]
class WorkoutSessionExerciseSet extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
        ];
    }

    public function workoutSessionExercise(): BelongsTo
    {
        return $this->belongsTo(WorkoutSessionExercise::class);
    }

    public function trainingExerciseSet(): BelongsTo
    {
        return $this->belongsTo(TrainingExerciseSet::class);
    }
}
