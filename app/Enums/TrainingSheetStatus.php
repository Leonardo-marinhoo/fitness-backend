<?php

namespace App\Enums;

enum TrainingSheetStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Paused = 'paused';
    case Finished = 'finished';
    case Replaced = 'replaced';
    case Archived = 'archived';
}
