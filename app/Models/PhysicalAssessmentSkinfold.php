<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'physical_assessment_id',
    'abdominal_mm', 'triceps_mm', 'suprailiac_mm',
    'midaxillary_mm', 'subscapular_mm', 'chest_mm', 'thigh_mm',
])]
class PhysicalAssessmentSkinfold extends Model
{
    use HasFactory;

    public function physicalAssessment(): BelongsTo
    {
        return $this->belongsTo(PhysicalAssessment::class);
    }
}
