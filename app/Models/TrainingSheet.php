<?php

namespace App\Models;

use App\Enums\TrainingSheetStatus;
use Database\Factories\TrainingSheetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'student_id', 'trainer_id', 'name', 'goal', 'division_type',
    'start_date', 'end_date', 'status', 'general_notes',
])]
class TrainingSheet extends Model
{
    /** @use HasFactory<TrainingSheetFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => TrainingSheetStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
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

    public function trainingDays(): HasMany
    {
        return $this->hasMany(TrainingDay::class)->orderBy('order');
    }

    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', TrainingSheetStatus::Active->value);
    }

    public function scopeForStudent(Builder $query, int $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }
}
