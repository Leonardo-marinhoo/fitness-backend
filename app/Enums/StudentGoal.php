<?php

namespace App\Enums;

enum StudentGoal: string
{
    case Weightloss = 'weightloss';
    case Hypertrophy = 'hypertrophy';
    case Strength = 'strength';
    case Conditioning = 'conditioning';
    case Rehabilitation = 'rehabilitation';
    case Maintenance = 'maintenance';
    case SportsPerformance = 'sports_performance';
}
