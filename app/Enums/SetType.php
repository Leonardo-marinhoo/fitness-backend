<?php

namespace App\Enums;

enum SetType: string
{
    case Normal = 'normal';
    case Warmup = 'warmup';
    case Drop = 'drop';
    case Failure = 'failure';
    case Backoff = 'backoff';
    case RestPause = 'rest_pause';
    case Custom = 'custom';
}
