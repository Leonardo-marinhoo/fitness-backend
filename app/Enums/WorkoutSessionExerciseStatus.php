<?php

namespace App\Enums;

enum WorkoutSessionExerciseStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Skipped = 'skipped';
    case Substituted = 'substituted';
    case Failed = 'failed';
}
