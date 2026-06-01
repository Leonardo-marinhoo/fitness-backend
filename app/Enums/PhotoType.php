<?php

namespace App\Enums;

enum PhotoType: string
{
    case Front = 'front';
    case LeftSide = 'left_side';
    case RightSide = 'right_side';
    case Back = 'back';
}
