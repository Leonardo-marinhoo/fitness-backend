<?php

namespace App\Models;

use App\Enums\WorkoutSessionExerciseStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'workout_session_id', 'training_exercise_id', 'exercise_id',
    'status', 'performed_sets', 'performed_reps', 'performed_weight',
    'difficulty', 'pain_level', 'student_feedback',
])]
class WorkoutSessionExercise extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => WorkoutSessionExerciseStatus::class,
        ];
    }

    public function workoutSession(): BelongsTo
    {
        return $this->belongsTo(WorkoutSession::class);
    }

    public function trainingExercise(): BelongsTo
    {
        return $this->belongsTo(TrainingExercise::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    public function sets(): HasMany
    {
        return $this->hasMany(WorkoutSessionExerciseSet::class)->orderBy('set_number');
    }
}
