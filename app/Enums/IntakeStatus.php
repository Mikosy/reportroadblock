<?php

namespace App\Enums;

enum IntakeStatus: string
{
    case New = 'new';
    case Converted = 'converted';
    case Dismissed = 'dismissed';

    public function publicLabel(): string
    {
        return match ($this) {
            self::New => 'Received. Waiting for review.',
            self::Converted => 'Under investigation.',
            self::Dismissed => 'Reviewed. No further action.',
        };
    }
}