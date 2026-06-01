<?php

namespace App\Models;

use App\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'training_sheet_id', 'name', 'description', 'muscle_group_id',
    'day_of_week', 'order', 'notes',
])]
class TrainingDay extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'day_of_week' => DayOfWeek::class,
        ];
    }

    public function trainingSheet(): BelongsTo
    {
        return $this->belongsTo(TrainingSheet::class);
    }

    public function muscleGroup(): BelongsTo
    {
        return $this->belongsTo(MuscleGroup::class);
    }

    public function trainingExercises(): HasMany
    {
        return $this->hasMany(TrainingExercise::class)->orderBy('order');
    }
}
