<?php

namespace App\Enums;

enum ArmedStatus: string
{
    case Armed = 'armed';
    case Unarmed = 'unarmed';
    case Unknown = 'unknown';

    public function label(): string
    {
        return match ($this) {
            self::Armed => 'Armed',
            self::Unarmed => 'Unarmed',
            self::Unknown => 'Not sure',
        };
    }
}