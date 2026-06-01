<?php

namespace App\Models;

use Database\Factories\ExerciseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name', 'description', 'muscle_group_id', 'category', 'equipment',
    'video_url', 'image_url', 'instructions', 'is_global', 'created_by_trainer_id',
])]
class Exercise extends Model
{
    /** @use HasFactory<ExerciseFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_global' => 'boolean',
        ];
    }

    public function muscleGroup(): BelongsTo
    {
        return $this->belongsTo(MuscleGroup::class);
    }

    public function createdByTrainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class, 'created_by_trainer_id');
    }

    public function trainingExercises(): HasMany
    {
        return $this->hasMany(TrainingExercise::class);
    }

    public function scopeAvailableForTrainer(Builder $query, int $trainerId): Builder
    {
        return $query->where(function (Builder $q) use ($trainerId): void {
            $q->where('is_global', true)
                ->orWhere('created_by_trainer_id', $trainerId);
        });
    }
}
