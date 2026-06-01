<?php

namespace App\Models;

use App\Enums\AssessmentInputMode;
use App\Enums\AssessmentType;
use Database\Factories\PhysicalAssessmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'student_id', 'trainer_id', 'type', 'title', 'description',
    'assessment_date', 'input_mode', 'manual_method_name', 'formula_used',
    'weight_kg', 'height_cm', 'bmr_kcal', 'bmi',
    'body_fat_percentage', 'lean_mass_percentage', 'fat_mass_kg', 'lean_mass_kg',
    'waist_hip_ratio', 'calculation_metadata', 'notes',
])]
class PhysicalAssessment extends Model
{
    /** @use HasFactory<PhysicalAssessmentFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => AssessmentType::class,
            'input_mode' => AssessmentInputMode::class,
            'assessment_date' => 'date',
            'calculation_metadata' => 'array',
            'weight_kg' => 'float',
            'height_cm' => 'float',
            'bmr_kcal' => 'float',
            'bmi' => 'float',
            'body_fat_percentage' => 'float',
            'lean_mass_percentage' => 'float',
            'fat_mass_kg' => 'float',
            'lean_mass_kg' => 'float',
            'waist_hip_ratio' => 'float',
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

    public function circumference(): HasOne
    {
        return $this->hasOne(PhysicalAssessmentCircumference::class);
    }

    public function skinfold(): HasOne
    {
        return $this->hasOne(PhysicalAssessmentSkinfold::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PhysicalAssessmentPhoto::class);
    }
}
