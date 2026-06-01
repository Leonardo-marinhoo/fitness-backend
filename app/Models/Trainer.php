<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name', 'cref', 'bio', 'instagram', 'phone', 'photo_url'])]
class Trainer extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class, 'created_by_trainer_id');
    }

    public function trainingSheets(): HasMany
    {
        return $this->hasMany(TrainingSheet::class);
    }

    public function physicalAssessments(): HasMany
    {
        return $this->hasMany(PhysicalAssessment::class);
    }
}
