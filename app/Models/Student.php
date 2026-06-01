<?php

namespace App\Models;

use App\Enums\TrainingLevel;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'trainer_id', 'name', 'birth_date', 'gender',
    'height', 'weight', 'goal', 'training_level', 'physical_limitations',
    'injuries', 'photo_url', 'weekly_availability', 'gym_name', 'available_equipment',
    'anamnesis_completed_at', 'anamnesis_viewed_by_trainer_at',
])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'training_level' => TrainingLevel::class,
            'weekly_availability' => 'array',
            'anamnesis_completed_at' => 'datetime',
            'anamnesis_viewed_by_trainer_at' => 'datetime',
            'birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function anamnesisPhotos(): HasMany
    {
        return $this->hasMany(StudentAnamnesisPhoto::class);
    }

    public function trainingSheets(): HasMany
    {
        return $this->hasMany(TrainingSheet::class);
    }

    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }

    public function physicalAssessments(): HasMany
    {
        return $this->hasMany(PhysicalAssessment::class);
    }

    public function hasCompletedAnamnesis(): bool
    {
        return $this->anamnesis_completed_at !== null;
    }
}
