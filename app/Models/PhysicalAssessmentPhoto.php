<?php

namespace App\Models;

use App\Enums\PhotoType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['physical_assessment_id', 'type', 'image_url'])]
class PhysicalAssessmentPhoto extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => PhotoType::class,
        ];
    }

    public function physicalAssessment(): BelongsTo
    {
        return $this->belongsTo(PhysicalAssessment::class);
    }
}
