<?php

namespace App\Enums;

enum AssessmentInputMode: string
{
    case Manual = 'manual';
    case Automatic = 'automatic';
    case Approximation = 'approximation';
}
