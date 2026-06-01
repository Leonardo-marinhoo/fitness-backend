<?php

namespace App\Enums;

enum ExerciseCategory: string
{
    case Compound = 'compound';
    case Isolation = 'isolation';
    case Cardio = 'cardio';
    case Mobility = 'mobility';
    case Accessory = 'accessory';

    public function label(): string
    {
        return match ($this) {
            self::Compound => 'Composto',
            self::Isolation => 'Isolado',
            self::Cardio => 'Cardio',
            self::Mobility => 'Mobilidade',
            self::Accessory => 'Acessório',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
