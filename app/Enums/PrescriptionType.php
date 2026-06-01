<?php

namespace App\Enums;

enum PrescriptionType: string
{
    case Reps = 'reps';
    case Time = 'time';
    case Distance = 'distance';
    case Calories = 'calories';
    case Rounds = 'rounds';
    case Custom = 'custom';
}
