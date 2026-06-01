<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'physical_assessment_id',
    'waist_cm', 'abdomen_cm', 'hip_cm',
    'right_arm_relaxed_cm', 'right_arm_flexed_cm',
    'right_calf_cm', 'right_thigh_cm',
])]
class PhysicalAssessmentCircumference extends Model
{
    use HasFactory;

    public function physicalAssessment(): BelongsTo
    {
        return $this->belongsTo(PhysicalAssessment::class);
    }
}
