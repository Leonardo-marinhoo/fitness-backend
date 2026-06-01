<?php

namespace App\Models;

use App\Enums\WorkoutSessionStatus;
use Database\Factories\WorkoutSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'student_id', 'trainer_id', 'training_sheet_id', 'training_day_id',
    'started_at', 'finished_at', 'status', 'student_notes', 'trainer_feedback',
])]
class WorkoutSession extends Model
{
    /** @use HasFactory<WorkoutSessionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => WorkoutSessionStatus::class,
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function trainingSheet(): BelongsTo
    {
        return $this->belongsTo(TrainingSheet::class);
    }

    public function trainingDay(): BelongsTo
    {
        return $this->belongsTo(TrainingDay::class);
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(WorkoutSessionExercise::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === WorkoutSessionStatus::Completed;
    }

    public function durationInMinutes(): ?int
    {
        if ($this->started_at === null || $this->finished_at === null) {
            return null;
        }

        return (int) $this->started_at->diffInMinutes($this->finished_at);
    }
}
