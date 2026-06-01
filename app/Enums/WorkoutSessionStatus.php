<?php

namespace App\Enums;

enum WorkoutSessionStatus: string
{
    case Started = 'started';
    case Completed = 'completed';
    case Skipped = 'skipped';
    case Cancelled = 'cancelled';
}
