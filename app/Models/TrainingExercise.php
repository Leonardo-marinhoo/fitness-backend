<?php

namespace App\Models;

use App\Enums\PrescriptionType;
use App\Enums\SeriesMode;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'training_day_id', 'exercise_id', 'order', 'series_mode', 'prescription_type',
    'sets', 'reps_min', 'reps_max', 'reps_text', 'duration_seconds',
    'distance_meters', 'target_weight', 'rest_seconds', 'cadence',
    'rir', 'rpe', 'notes',
])]
class TrainingExercise extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'series_mode' => SeriesMode::class,
            'prescription_type' => PrescriptionType::class,
        ];
    }

    public function trainingDay(): BelongsTo
    {
        return $this->belongsTo(TrainingDay::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    /** Per-set prescription rows (advanced mode). Not the simple-mode `sets` column. */
    public function setDetails(): HasMany
    {
        return $this->hasMany(TrainingExerciseSet::class)->orderBy('set_number');
    }

    public function isAdvancedMode(): bool
    {
        return $this->series_mode === SeriesMode::Advanced;
    }
}
